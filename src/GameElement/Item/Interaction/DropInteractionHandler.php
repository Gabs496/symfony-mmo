<?php

namespace App\GameElement\Item\Interaction;

use Doctrine\ORM\EntityManagerInterface;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class DropInteractionHandler
{
    public function __construct(
        private GameObjectEngine       $gameObjectEngine,
        private EntityManagerInterface $entityManager,
    )
    {
    }

    public function __invoke(DropInteraction $interaction): void
    {
        $this->entityManager->remove($this->gameObjectEngine->get($interaction->getObjectId()));
        $this->entityManager->flush();
    }
}
