<?php

namespace App\GameElement\Gathering\Interaction;

use App\GameElement\Gathering\Component\ResourceComponent;
use App\GameElement\Interaction\Action;
use App\GameElement\Interaction\InteractionContext;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Map\Component\InMapComponent;
use PennyPHP\Core\GameObjectInterface;

readonly class GatherInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContext $context): iterable
    {
        if ($context !== InteractionContext::MAP || !$object->hasComponent(ResourceComponent::class)) {
            return;
        }

        if (!$object->getComponent(InMapComponent::class)?->isSamePlaceAs($viewer->getComponent(InMapComponent::class))) {
            return;
        }

        yield new GatherInteraction(new Action('app_map_resource_gather', ['id' => $object->getId()]));
    }
}
