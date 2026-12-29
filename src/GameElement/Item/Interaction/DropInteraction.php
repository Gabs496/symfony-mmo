<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Interaction\AbstractInteraction;

class DropInteraction extends AbstractInteraction
{
    public const string ID = 'item.drop';

    /** never executed as default: it destroys the item */
    public function __construct(?int $defaultPriority = null)
    {
        parent::__construct('Drop', $defaultPriority);
    }

    public function getId(): string
    {
        return self::ID;
    }
}
