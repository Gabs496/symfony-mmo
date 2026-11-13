<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

//TODO: move out of src/GameElement/Interactions
class EatInteraction extends AbstractInteraction
{
    public const string ID = 'item.eat';

    public function __construct()
    {
        parent::__construct('Eat');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
