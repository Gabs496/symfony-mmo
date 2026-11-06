<?php

namespace App\GameElement\Gathering\Interaction;

use App\GameElement\Gathering\Engine\GatheringEngine;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class GatherInteractionHandler
{
    public function __construct(
        private GameObjectEngine $gameObjectEngine,
        private GatheringEngine  $gatheringEngine,
    )
    {
    }

    public function __invoke(GatherInteraction $interaction): void
    {
        $this->gatheringEngine->startGathering(
            $this->gameObjectEngine->get($interaction->getViewerId()),
            $this->gameObjectEngine->get($interaction->getObjectId()),
        );
    }
}
