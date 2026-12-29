<?php

namespace App\GameElement\Gathering\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class GatherInteraction extends AbstractInteraction
{
    public const string ID = 'gathering.gather';

    public function __construct(?int $defaultPriority = self::PRIORITY_HIGH)
    {
        parent::__construct('Gather', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
