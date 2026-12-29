<?php

namespace App\GameElement\Interaction\Engine;

use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\DefaultInteractionResolverInterface;
use App\GameElement\Interaction\InteractionContextInterface;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

/**
 * The interaction with the highest AbstractInteraction::getDefaultPriority() (on a tie the first offered one);
 * interactions with a null priority are never chosen.
 */
#[AsAlias(DefaultInteractionResolverInterface::class)]
readonly class PriorityDefaultInteractionResolver implements DefaultInteractionResolverInterface
{
    public function resolve(array $interactions, GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): ?AbstractInteraction
    {
        $default = null;
        foreach ($interactions as $interaction) {
            $priority = $interaction->getDefaultPriority();
            if ($priority !== null && ($default === null || $priority > $default->getDefaultPriority())) {
                $default = $interaction;
            }
        }

        return $default;
    }
}
