<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class UnequipInteraction extends AbstractInteraction
{
    public const string ID = 'equipment.unequip';

    public function __construct(?int $defaultPriority = self::PRIORITY_NORMAL)
    {
        parent::__construct('Unequip', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
