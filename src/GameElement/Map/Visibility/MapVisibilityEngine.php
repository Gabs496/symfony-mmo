<?php

namespace App\GameElement\Map\Visibility;

use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

/**
 * Who can see an object in a map: everyone, unless a MapObjectVisibilityProviderInterface restricts it.
 * With several restrictions, only the viewers allowed by all of them see it.
 */
readonly class MapVisibilityEngine
{
    /** @param iterable<MapObjectVisibilityProviderInterface> $providers */
    public function __construct(
        #[AutowireIterator('map.object_visibility')]
        private iterable $providers,
    )
    {
    }

    /** @return string[]|null ids of the viewers allowed to see $object; null when everyone can see it */
    public function getViewerIds(GameObjectInterface $object): ?array
    {
        $viewerIds = null;
        foreach ($this->providers as $provider) {
            $allowed = $provider->getViewerIds($object);
            if ($allowed === null) {
                continue;
            }
            $viewerIds = $viewerIds === null ? $allowed : array_values(array_intersect($viewerIds, $allowed));
        }

        return $viewerIds;
    }

    public function isVisibleTo(GameObjectInterface $object, GameObjectInterface $viewer): bool
    {
        $viewerIds = $this->getViewerIds($object);
        return $viewerIds === null || in_array($viewer->getId(), $viewerIds, true);
    }
}
