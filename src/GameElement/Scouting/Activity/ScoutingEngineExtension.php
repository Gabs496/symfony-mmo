<?php

namespace App\GameElement\Scouting\Activity;

use App\GameElement\Activity\AbstractActivity;
use App\GameElement\Activity\Engine\ActivityEngineExtensionInterface;
use App\GameElement\Scouting\Engine\ScoutingEngine;

/** @extends ActivityEngineExtensionInterface<ScoutingActivity> */
readonly class ScoutingEngineExtension implements ActivityEngineExtensionInterface
{
    public function __construct(
        private ScoutingEngine $scoutingEngine,
    )
    {
    }

    public function supports(AbstractActivity $activity): bool
    {
        return $activity instanceof ScoutingActivity;
    }

    public function getDuration(AbstractActivity $activity): float
    {
        return $this->scoutingEngine->getScoutingDuration($activity);
    }

    public function beforeStart(AbstractActivity $activity): void
    {
    }

    public function onComplete(AbstractActivity $activity): void
    {
        $this->scoutingEngine->completeScouting($activity);
    }

    public function onFinish(AbstractActivity $activity): void
    {
    }

    public function cancel(AbstractActivity $activity): void
    {
    }
}
