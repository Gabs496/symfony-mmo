<?php

namespace App\Engine\Item;

use App\Entity\Data\Player;
use App\GameElement\Item\Interaction\EatInteraction;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Lives in the app layer (not in GameElement\Item) because eating is implemented by ItemActionEngine,
 * which works on the Player entity and sends notifications.
 */
#[AsMessageHandler]
readonly class EatInteractionHandler
{
    public function __construct(
        private GameObjectEngine $gameObjectEngine,
        private ItemActionEngine $itemActionEngine,
    )
    {
    }

    public function __invoke(EatInteraction $interaction): void
    {
        $player = $this->gameObjectEngine->get($interaction->getViewerId())->getComponent(Player::class);
        $this->itemActionEngine->eat($player, $this->gameObjectEngine->get($interaction->getObjectId()));
    }
}
