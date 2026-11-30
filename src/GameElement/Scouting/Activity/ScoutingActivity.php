<?php

namespace App\GameElement\Scouting\Activity;

use App\GameElement\Activity\AbstractActivity;
use PennyPHP\Core\GameObjectInterface;

/**
 * The subject scouts the place of the map where it is. When the activity completes, each spawn of the map is rolled
 * against its spawnRate: the objects found (zero, one or more) are spawned there, bound to the subject by a
 * ScoutedByComponent.
 * Only scalar values are stored: the activity is serialized in the ActivityTimeout message.
 */
class ScoutingActivity extends AbstractActivity
{
    protected string $mapId;
    protected string $place;

    public function __construct(
        GameObjectInterface $subject,
        string              $mapId,
        string              $place,
    )
    {
        parent::__construct($subject);
        $this->mapId = $mapId;
        $this->place = $place;
    }

    public function getMapId(): string
    {
        return $this->mapId;
    }

    public function getPlace(): string
    {
        return $this->place;
    }
}
