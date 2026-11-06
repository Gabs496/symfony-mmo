<?php

namespace App\GameElement\Interaction;

use PennyPHP\Core\GameObjectInterface;

/**
 * Offers the interactions that $viewer can perform on $object (tag: interaction.provider).
 * Implement one per domain/ability: the result may depend on both the object and the viewer
 * (masteries, equipment, position...). The same rules are used to authorize the action when it is executed,
 * see InteractionEngine::find() and App\Controller\InteractionController.
 */
interface InteractionProviderInterface
{
    /** @return iterable<AbstractInteraction> */
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): iterable;
}
