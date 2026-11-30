<?php

namespace App\GameElement\Scouting\Event;

use PennyPHP\Core\GameObjectInterface;

/** Dispatched after the objects found by a scouting have been spawned and flushed (it may have found nothing) */
readonly class ScoutingCompletedEvent
{
    public function __construct(
        private GameObjectInterface $scout,
        /** @var GameObjectInterface[] */
        private array               $foundObjects,
    )
    {
    }

    public function getScout(): GameObjectInterface
    {
        return $this->scout;
    }

    /** @return GameObjectInterface[] */
    public function getFoundObjects(): array
    {
        return $this->foundObjects;
    }

    public function hasFoundSomething(): bool
    {
        return !empty($this->foundObjects);
    }
}
