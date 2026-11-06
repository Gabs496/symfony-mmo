<?php

namespace App\GameElement\Combat\Interaction;

use App\GameElement\Combat\Engine\CombatEngine;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class FightInteractionHandler
{
    public function __construct(
        private GameObjectEngine $gameObjectEngine,
        private CombatEngine     $combatEngine,
    )
    {
    }

    public function __invoke(FightInteraction $interaction): void
    {
        $this->combatEngine->startAttack(
            $this->gameObjectEngine->get($interaction->getViewerId()),
            $this->gameObjectEngine->get($interaction->getObjectId()),
        );
    }
}
