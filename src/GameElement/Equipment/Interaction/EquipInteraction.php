<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class EquipInteraction extends AbstractInteraction
{
    public const string ID = 'equipment.equip';

    public function __construct(?int $defaultPriority = self::PRIORITY_NORMAL)
    {
        parent::__construct('Equip', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
