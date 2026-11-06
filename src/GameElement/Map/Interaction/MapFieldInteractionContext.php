<?php

namespace App\GameElement\Map\Interaction;

use App\GameElement\Interaction\InteractionContextInterface;

/** The object is shown in the field of a map */
final readonly class MapFieldInteractionContext implements InteractionContextInterface
{
    public static function getName(): string
    {
        return 'map_field';
    }
}
