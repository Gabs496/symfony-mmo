<?php

namespace App\GameElement\Map\Interaction;

use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Map\Component\InMapComponent;
use App\GameElement\Map\Component\MapComponent;
use PennyPHP\Core\GameObjectInterface;

/** The object is the map itself, where the viewer is (actions on the whole map, e.g. scouting it) */
final readonly class MapInteractionContext implements InteractionContextInterface
{
    public static function getName(): string
    {
        return 'map';
    }

    public function allows(GameObjectInterface $object, GameObjectInterface $viewer): bool
    {
        return $object->hasComponent(MapComponent::class)
            && $viewer->getComponent(InMapComponent::class)?->getMapId() === $object->getId();
    }
}
