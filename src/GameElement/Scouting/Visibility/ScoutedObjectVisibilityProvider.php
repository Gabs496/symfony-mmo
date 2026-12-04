<?php

namespace App\GameElement\Scouting\Visibility;

use App\GameElement\Map\Visibility\MapObjectVisibilityProviderInterface;
use App\GameElement\Scouting\Component\ScoutedByComponent;
use PennyPHP\Core\GameObjectInterface;

/**
 * Game rule: a player sees in a map only the objects it found by scouting. An object found by scouting is seen only
 * by its scout; any other object (other players, objects not spawned by scouting) is seen by nobody.
 */
readonly class ScoutedObjectVisibilityProvider implements MapObjectVisibilityProviderInterface
{
    public function getViewerIds(GameObjectInterface $object): ?array
    {
        $scoutedBy = $object->getComponent(ScoutedByComponent::class);
        return $scoutedBy instanceof ScoutedByComponent ? [$scoutedBy->getScoutId()] : [];
    }
}
