<?php

namespace App\Engine\Player;

use App\Entity\Data\Player;
use App\GameElement\Interaction\Event\ViewerInteractionsChangedEvent;
use App\Stream\PlayerClientEventStream;
use App\Stream\Streamer;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use PennyPHP\Core\Entity\GameComponent;

/**
 * Tells a player that the interactions offered to them may have changed, so its views showing other objects
 * (MapField, ItemBag) re-render themselves with the new interactions (ViewerInteractionsChangedEvent, private).
 *
 * Triggered automatically when a component is added to / removed from the player's character (interaction
 * providers usually depend on which components the viewer has). For anything else the providers depend on
 * (e.g. a mastery level reached: masteries are a value of the Player component, changed at every experience gain)
 * call notify() explicitly, only when it really matters.
 */
#[AsEntityListener(event: Events::postPersist, method: 'onComponentAddedOrRemoved', entity: GameComponent::class)]
#[AsEntityListener(event: Events::postRemove, method: 'onComponentAddedOrRemoved', entity: GameComponent::class)]
#[AsDoctrineListener(event: Events::postFlush)]
class PlayerInteractionsNotifier
{
    /** @var array<string, Player> players whose character changed in the current flush, by id */
    private array $pending = [];

    public function __construct(
        private readonly Streamer $streamer,
    )
    {
    }

    public function notify(Player|string $player): void
    {
        $this->streamer->send(new PlayerClientEventStream($player, new ViewerInteractionsChangedEvent()));
    }

    public function onComponentAddedOrRemoved(GameComponent $component): void
    {
        $player = $component->getGameObject()->getComponent(Player::class);
        if ($player instanceof Player) {
            $this->pending[$player->getId()] = $player;
        }
    }

    public function postFlush(): void
    {
        $pending = $this->pending;
        $this->pending = [];

        foreach ($pending as $player) {
            $this->notify($player);
        }
    }
}
