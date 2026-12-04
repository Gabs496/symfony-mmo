<?php

namespace App\GameElement\Map\Visibility;

use PennyPHP\Core\GameObjectInterface;

/**
 * Restricts who can see an object in a map (tag map.object_visibility): implemented by the element that owns the
 * reason of the restriction (e.g. Scouting: an object found by scouting is seen only by its scout).
 */
interface MapObjectVisibilityProviderInterface
{
    /**
     * @return string[]|null ids of the game objects (viewers) allowed to see $object; null when this provider does not
     *                       restrict it
     */
    public function getViewerIds(GameObjectInterface $object): ?array;
}
