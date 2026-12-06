<?php

namespace App\GameElement\Map\Component\Spawn;

/**
 * An object that can appear in a map, declared in MapComponent(spawns: [...]): found by scouting, or spawned by the
 * optional scheduler (ObjectSpawnScheduleProvider).
 * Plain value object: maps are in-memory objects, their spawns are never persisted.
 */
class ObjectSpawn
{
    public function __construct(
        protected string $prototypeId,
        /**
         * Scheduler only (ignored by scouting): max number of objects of this prototype in the map field; the scheduler
         * does not spawn it while the field already holds that many
         */
        protected int    $maxAvailability,
        /**
         * Probability (0-1) that a scouting of the map finds this object, e.g. 0.3 = found in 30% of the scoutings;
         * for the scheduler, probability of spawning it at each tick
         */
        protected float  $spawnRate,
    )
    {
    }

    public function getPrototypeId(): string
    {
        return $this->prototypeId;
    }

    public function getMaxAvailability(): int
    {
        return $this->maxAvailability;
    }

    public function getSpawnRate(): float
    {
        return $this->spawnRate;
    }
}
