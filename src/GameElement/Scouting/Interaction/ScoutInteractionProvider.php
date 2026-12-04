<?php

namespace App\GameElement\Scouting\Interaction;

use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Map\Component\MapComponent;
use App\GameElement\Map\Interaction\MapInteractionContext;
use PennyPHP\Core\GameObjectInterface;

/** Offers to scout the map where the viewer is (MapInteractionContext checks that the viewer is in it) */
readonly class ScoutInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): iterable
    {
        if (!$context instanceof MapInteractionContext) {
            return;
        }

        $map = $object->getComponent(MapComponent::class);
        if (!$map instanceof MapComponent || $map->getSpawns()->isEmpty()) {
            return;
        }

        yield new ScoutInteraction();
    }
}
