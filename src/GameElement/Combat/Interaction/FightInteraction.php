<?php

namespace App\GameElement\Combat\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class FightInteraction extends AbstractInteraction
{
    public const string ID = 'combat.fight';

    public function __construct(?int $defaultPriority = self::PRIORITY_HIGH)
    {
        parent::__construct('Fight!', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
