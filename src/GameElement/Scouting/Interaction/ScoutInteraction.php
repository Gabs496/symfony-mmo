<?php

namespace App\GameElement\Scouting\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

/** Scout the map where the viewer is (the object of the interaction is the map) */
class ScoutInteraction extends AbstractInteraction
{
    public const string ID = 'scouting.scout';

    public function __construct()
    {
        parent::__construct('Scout');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
