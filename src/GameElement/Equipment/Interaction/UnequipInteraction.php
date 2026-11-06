<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class UnequipInteraction extends AbstractInteraction
{
    public const string ID = 'equipment.unequip';

    public function __construct()
    {
        parent::__construct('Unequip');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
