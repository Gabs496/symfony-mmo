<?php

namespace App\GameElement\Gathering\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class GatherInteraction extends AbstractInteraction
{
    public const string ID = 'gathering.gather';

    public function __construct()
    {
        parent::__construct('Gather');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
