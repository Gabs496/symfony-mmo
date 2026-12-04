<?php

namespace App\GameElement\Map\EventListener;

use App\GameElement\Map\Component\InMapComponent;
use App\GameElement\Map\Visibility\MapVisibilityEngine;
use App\Stream\MapObjectStream;
use App\Stream\PublicMapObjectStream;
use App\Stream\Streamer;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use PennyPHP\Core\Entity\GameComponent;
use PennyPHP\Core\Event\GameObjectUpdateEvent;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Sends to the players looking at a map field a Turbo Stream with the new rendering of each game object that
 * changed in it: a public one when everyone can see the object, otherwise a private one to each player allowed to
 * see it (MapVisibilityEngine, e.g. only the scout of an object found by scouting). Changes are collected during the Doctrine flush and published once on postFlush, so an object
 * whose components change several times in the same flush is rendered and sent only once.
 *
 * - InMapComponent persisted / moved into a field   -> append
 * - InMapComponent removed / moved out of a field   -> remove
 * - any other component change of an object in a field -> update
 * - a component added to / removed from an object in a field -> update + each player reloads its interactions
 *   (interactions depend on which components the object has; a plain value change, like health, does not reload them)
 */
#[AsEntityListener(event: Events::postPersist, method: 'onInMapPersist', entity: InMapComponent::class)]
#[AsEntityListener(event: Events::preUpdate, method: 'onInMapUpdate', entity: InMapComponent::class)]
#[AsEntityListener(event: Events::postRemove, method: 'onInMapRemove', entity: InMapComponent::class)]
#[AsEntityListener(event: Events::postPersist, method: 'onComponentAddedOrRemoved', entity: GameComponent::class)]
#[AsEntityListener(event: Events::postRemove, method: 'onComponentAddedOrRemoved', entity: GameComponent::class)]
#[AsDoctrineListener(event: Events::postFlush)]
class GameObjectListener
{
    private const string FIELD_PLACE = 'field';

    /** @var array<string, array{mapId: string, gameObject: GameObjectInterface, action: string, reloadInteractions: bool}> */
    private array $pending = [];

    public function __construct(
        private readonly Streamer            $streamer,
        private readonly MapVisibilityEngine $mapVisibilityEngine,
    )
    {
    }

    public function onInMapPersist(InMapComponent $inMap): void
    {
        if ($inMap->getPlace() === self::FIELD_PLACE) {
            $this->queue($inMap->getMapId(), $inMap->getGameObject(), MapObjectStream::APPEND);
        }
    }

    public function onInMapUpdate(InMapComponent $inMap, PreUpdateEventArgs $args): void
    {
        if (!$args->hasChangedField('mapId') && !$args->hasChangedField('place')) {
            return;
        }

        $oldMapId = $args->hasChangedField('mapId') ? $args->getOldValue('mapId') : $inMap->getMapId();
        $oldPlace = $args->hasChangedField('place') ? $args->getOldValue('place') : $inMap->getPlace();

        if ($oldPlace === self::FIELD_PLACE) {
            $this->queue($oldMapId, $inMap->getGameObject(), MapObjectStream::REMOVE);
        }
        if ($inMap->getPlace() === self::FIELD_PLACE) {
            $this->queue($inMap->getMapId(), $inMap->getGameObject(), MapObjectStream::APPEND);
        }
    }

    public function onInMapRemove(InMapComponent $inMap): void
    {
        if ($inMap->getPlace() === self::FIELD_PLACE) {
            $this->queue($inMap->getMapId(), $inMap->getGameObject(), MapObjectStream::REMOVE);
        }
    }

    public function onComponentAddedOrRemoved(GameComponent $component): void
    {
        $inMap = $component->getGameObject()->getComponent(InMapComponent::class);
        if ($inMap instanceof InMapComponent && $inMap->getPlace() === self::FIELD_PLACE) {
            $this->queue($inMap->getMapId(), $component->getGameObject(), MapObjectStream::UPDATE, true);
        }
    }

    #[AsEventListener(GameObjectUpdateEvent::class)]
    public function onGameObjectUpdate(GameObjectUpdateEvent $event): void
    {
        $inMap = $event->getGameObject()->getComponent(InMapComponent::class);
        if ($inMap instanceof InMapComponent && $inMap->getPlace() === self::FIELD_PLACE) {
            $this->queue($inMap->getMapId(), $event->getGameObject(), MapObjectStream::UPDATE);
        }
    }

    public function postFlush(): void
    {
        $pending = $this->pending;
        $this->pending = [];

        foreach ($pending as $item) {
            $viewerIds = $this->mapVisibilityEngine->getViewerIds($item['gameObject']);
            if ($viewerIds === null) {
                $this->streamer->send(new PublicMapObjectStream($item['mapId'], $item['gameObject'], $item['action'], $item['reloadInteractions']));
                continue;
            }
            foreach ($viewerIds as $viewerId) {
                $this->streamer->send(new MapObjectStream($item['mapId'], $item['gameObject'], $item['action'], $item['reloadInteractions'], $viewerId));
            }
        }
    }

    private function queue(string $mapId, GameObjectInterface $gameObject, string $action, bool $reloadInteractions = false): void
    {
        $key = $mapId . '|' . $gameObject->getId();

        // "update" never overrides an append/remove already queued in the same flush:
        // an append already renders the latest state (interactions included), and an object being removed must not
        // be re-rendered. Two updates are merged, keeping the reload of the interactions if any of them asked for it.
        if ($action === MapObjectStream::UPDATE && isset($this->pending[$key])) {
            if ($this->pending[$key]['action'] === MapObjectStream::UPDATE) {
                $this->pending[$key]['reloadInteractions'] = $this->pending[$key]['reloadInteractions'] || $reloadInteractions;
            }
            return;
        }

        $this->pending[$key] = ['mapId' => $mapId, 'gameObject' => $gameObject, 'action' => $action, 'reloadInteractions' => $reloadInteractions];
    }
}
