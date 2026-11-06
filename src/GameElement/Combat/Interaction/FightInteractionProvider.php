<?php

namespace App\GameElement\Combat\Interaction;

use App\GameElement\Combat\Component\CombatComponent;
use App\GameElement\Interaction\Action;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Map\Component\InMapComponent;
use App\GameElement\Map\Interaction\MapFieldInteractionContext;
use PennyPHP\Core\GameObjectInterface;

readonly class FightInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): iterable
    {
        if (!$context instanceof MapFieldInteractionContext
            || $object->getId() === $viewer->getId()
            || !$object->hasComponent(CombatComponent::class)
            || !$viewer->hasComponent(CombatComponent::class)
        ) {
            return;
        }

        if (!$object->getComponent(InMapComponent::class)?->isSamePlaceAs($viewer->getComponent(InMapComponent::class))) {
            return;
        }

        yield new FightInteraction(new Action('app_map_mob_fight', ['id' => $object->getId()]));
    }
}
