<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class DropInteraction extends AbstractInteraction
{
    public const string ID = 'item.drop';

    public function __construct()
    {
        parent::__construct('Drop');
    }

    public function getId(): string
    {
        return self::ID;
    }
}
