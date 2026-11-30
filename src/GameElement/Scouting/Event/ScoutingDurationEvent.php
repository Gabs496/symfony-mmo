<?php

namespace App\GameElement\Scouting\Event;

use App\GameElement\Scouting\Activity\ScoutingActivity;
use PennyPHP\Core\GameObjectInterface;

/**
 * Dispatched when scouting starts, to compute its duration: listeners change it according to the scout
 * (stats, masteries, equipment, ...). Starts from ScoutingEngine::BASE_DURATION.
 */
class ScoutingDurationEvent
{
    public function __construct(
        private readonly ScoutingActivity $activity,
        private float                     $duration,
    )
    {
    }

    public function getActivity(): ScoutingActivity
    {
        return $this->activity;
    }

    public function getScout(): GameObjectInterface
    {
        return $this->activity->getSubject();
    }

    /** In seconds */
    public function getDuration(): float
    {
        return $this->duration;
    }

    public function setDuration(float $duration): void
    {
        $this->duration = $duration;
    }
}
