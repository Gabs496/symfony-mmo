<?php

namespace App\GameElement\Scouting\Interaction;

use App\GameElement\Scouting\Engine\ScoutingEngine;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class ScoutInteractionHandler
{
    public function __construct(
        private GameObjectEngine $gameObjectEngine,
        private ScoutingEngine   $scoutingEngine,
    )
    {
    }

    public function __invoke(ScoutInteraction $interaction): void
    {
        // The scouted map is the one where the viewer is: the context already checked it is the object of the interaction
        $this->scoutingEngine->startScouting($this->gameObjectEngine->get($interaction->getViewerId()));
    }
}
