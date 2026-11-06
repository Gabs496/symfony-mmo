<?php

namespace App\GameElement\Combat\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class FightInteraction extends AbstractInteraction
{
    public const string ID = 'combat.fight';

    public function __construct()
    {
        parent::__construct('Fight!');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
