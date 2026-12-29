<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

//TODO: move out of src/GameElement/Interactions
class EatInteraction extends AbstractInteraction
{
    public const string ID = 'item.eat';

    public function __construct(?int $defaultPriority = self::PRIORITY_NORMAL)
    {
        parent::__construct('Eat', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
