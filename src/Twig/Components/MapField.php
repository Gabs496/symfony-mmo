<?php

namespace App\Twig\Components;

use App\Entity\Data\Player;
use App\GameElement\Map\Component\InMapComponent;
use App\GameElement\Map\Repository\InMapRepository;
use App\GameElement\Map\Visibility\MapVisibilityEngine;
use App\Repository\Data\PlayerCharacterRepository;
use App\GameElement\Interaction\Event\ViewerInteractionsChangedEvent;
use App\Stream\MapObjectStream;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class MapField
{
    use DefaultActionTrait;
    #[LiveProp]
    public ?string $playerId = null;

    private ?Player $player = null;

    public function __construct(
        private readonly InMapRepository           $inMapRepository,
        private readonly PlayerCharacterRepository $playerCharacterRepository,
        private readonly MapVisibilityEngine       $mapVisibilityEngine,
    )
    {
    }

    public function getPlayer(): Player
    {
        return $this->player ?: $this->player = $this->playerCharacterRepository->find($this->playerId);
    }

    public function getMapId(): string
    {
        return $this->getPlayer()->getMap();
    }

    /** Re-render (with the viewer's new interactions) when what the player can do changes */
    public function getViewerInteractionsChangedEvent(): ViewerInteractionsChangedEvent
    {
        return new ViewerInteractionsChangedEvent();
    }

    /** Objects visible to everyone */
    public function getStreamTopic(): string
    {
        return MapObjectStream::getTopic($this->getMapId());
    }

    /** Objects visible only to some players, including this one (e.g. found by its scouting) */
    public function getViewerStreamTopic(): string
    {
        return MapObjectStream::getTopic($this->getMapId(), $this->getPlayer()->getGameObject()->getId());
    }

    /** @return InMapComponent[] the objects of the field that the player can see (but itself) */
    public function getInMapComponents(): array
    {
        $viewer = $this->getPlayer()->getGameObject();
        return array_filter($this->inMapRepository->findInMap($this->getMapId(), 'field'), function (InMapComponent $inMapComponent) use ($viewer) {
            $object = $inMapComponent->getGameObject();
            return $object->getId() !== $viewer->getId() && $this->mapVisibilityEngine->isVisibleTo($object, $viewer);
        });
    }
}
