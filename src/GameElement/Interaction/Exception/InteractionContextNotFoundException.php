<?php

namespace App\GameElement\Interaction\Exception;

use InvalidArgumentException;

class InteractionContextNotFoundException extends InvalidArgumentException
{
    public function __construct(string $name)
    {
        parent::__construct(sprintf('Interaction context "%s" not found', $name));
    }
}
