<?php

namespace App\GameElement\Scouting\Visibility;

use App\GameElement\Map\Visibility\MapObjectVisibilityProviderInterface;
use App\GameElement\Scouting\Component\ScoutedByComponent;
use PennyPHP\Core\GameObjectInterface;

/** An object found by scouting is seen only by the player that found it */
readonly class ScoutedObjectVisibilityProvider implements MapObjectVisibilityProviderInterface
{
    public function getViewerIds(GameObjectInterface $object): ?array
    {
        $scoutedBy = $object->getComponent(ScoutedByComponent::class);
        return $scoutedBy instanceof ScoutedByComponent ? [$scoutedBy->getScoutId()] : [];
    }
}
