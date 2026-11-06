<?php

namespace App\GameElement\Interaction\Engine;

use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

readonly class InteractionEngine
{
    /** @param iterable<InteractionProviderInterface> $providers */
    public function __construct(
        #[AutowireIterator('interaction.provider')]
        private iterable $providers,
    )
    {
    }

    /** @return AbstractInteraction[] */
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): array
    {
        $interactions = [];
        foreach ($this->providers as $provider) {
            foreach ($provider->getInteractions($object, $viewer, $context) as $interaction) {
                $interactions[] = $interaction;
            }
        }

        return $interactions;
    }

    /**
     * Whether $viewer is allowed to execute the action $actionId (route name) on $object:
     * an action can be executed only if a provider offers it, so what is shown and what is allowed never diverge.
     */
    public function isAvailable(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context, string $actionId): bool
    {
        foreach ($this->getInteractions($object, $viewer, $context) as $interaction) {
            if ($interaction->getAction()->getId() === $actionId) {
                return true;
            }
        }

        return false;
    }
}
