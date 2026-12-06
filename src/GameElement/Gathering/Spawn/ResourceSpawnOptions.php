<?php

namespace App\GameElement\Gathering\Spawn;

use App\GameElement\Map\Component\Spawn\ObjectSpawnOptionsInterface;

/** Spawn options of a resource: its quantity is rolled between min and max spot availability (see SpawnListener) */
readonly class ResourceSpawnOptions implements ObjectSpawnOptionsInterface
{
    public function __construct(
        private int $minSpotAvailability,
        private int $maxSpotAvailability,
    )
    {
    }

    public function getMinSpotAvailability(): int
    {
        return $this->minSpotAvailability;
    }

    public function getMaxSpotAvailability(): int
    {
        return $this->maxSpotAvailability;
    }
}
