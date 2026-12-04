<?php

namespace App\GameElement\Map\Interaction;

use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Map\Visibility\MapVisibilityEngine;
use PennyPHP\Core\GameObjectInterface;

/** The object is shown in the field of a map */
final readonly class MapFieldInteractionContext implements InteractionContextInterface
{
    public function __construct(
        private MapVisibilityEngine $mapVisibilityEngine,
    )
    {
    }

    public static function getName(): string
    {
        return 'map_field';
    }

    public function allows(GameObjectInterface $object, GameObjectInterface $viewer): bool
    {
        return $this->mapVisibilityEngine->isVisibleTo($object, $viewer);
    }
}
