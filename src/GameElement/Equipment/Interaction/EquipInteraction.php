<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class EquipInteraction extends AbstractInteraction
{
    public const string ID = 'equipment.equip';

    public function __construct()
    {
        parent::__construct('Equip');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
