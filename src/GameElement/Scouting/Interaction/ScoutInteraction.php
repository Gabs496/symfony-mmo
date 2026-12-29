<?php

namespace App\GameElement\Scouting\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

/** Scout the map where the viewer is (the object of the interaction is the map) */
class ScoutInteraction extends AbstractInteraction
{
    public const string ID = 'scouting.scout';

    public function __construct(?int $defaultPriority = self::PRIORITY_HIGH)
    {
        parent::__construct('Scout', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
