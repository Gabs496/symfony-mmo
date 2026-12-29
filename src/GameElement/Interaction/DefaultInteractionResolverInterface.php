<?php

namespace App\GameElement\Interaction;

use PennyPHP\Core\GameObjectInterface;

/**
 * Chooses the default interaction of $viewer on $object, executed without opening the interactions menu
 * (route app_interaction_default). It can only choose among the interactions currently offered by the providers
 * ($interactions, never empty), so the default is always an allowed action.
 *
 * Default implementation: Engine\PriorityDefaultInteractionResolver (AbstractInteraction::getDefaultPriority()).
 * To change the game rules decorate it (#[AsDecorator(DefaultInteractionResolverInterface::class)], handle the
 * special cases and delegate the others to the inner resolver), or replace it by aliasing this interface to another
 * service in config/services.yaml.
 */
interface DefaultInteractionResolverInterface
{
    /**
     * @param non-empty-list<AbstractInteraction> $interactions offered to $viewer on $object in $context
     * @return AbstractInteraction|null one of $interactions, or null when none must be executed by default
     */
    public function resolve(array $interactions, GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): ?AbstractInteraction;
}
