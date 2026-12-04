<?php

namespace App\GameElement\Interaction\Engine;

use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\Exception\InteractionContextNotFoundException;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use PennyPHP\Core\GameObjectInterface;
use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;

readonly class InteractionEngine
{
    /** @param iterable<InteractionProviderInterface> $providers */
    public function __construct(
        #[AutowireIterator('interaction.provider')]
        private iterable           $providers,
        #[AutowireLocator('interaction.context', defaultIndexMethod: 'getName')]
        private ContainerInterface $contexts,
    )
    {
    }

    /** @return AbstractInteraction[] */
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): array
    {
        if (!$context->allows($object, $viewer)) {
            return [];
        }

        $interactions = [];
        foreach ($this->providers as $provider) {
            foreach ($provider->getInteractions($object, $viewer, $context) as $interaction) {
                $interactions[] = $interaction->bind($object->getId(), $viewer->getId(), $context::getName());
            }
        }

        return $interactions;
    }

    /**
     * The interaction $interactionId, if it is currently offered to $viewer on $object: an interaction can be
     * executed only if a provider offers it, so what is shown and what is allowed never diverge.
     */
    public function find(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context, string $interactionId): ?AbstractInteraction
    {
        foreach ($this->getInteractions($object, $viewer, $context) as $interaction) {
            if ($interaction->getId() === $interactionId) {
                return $interaction;
            }
        }

        return null;
    }

    /** @throws InteractionContextNotFoundException */
    public function getContext(string $name): InteractionContextInterface
    {
        if (!$this->contexts->has($name)) {
            throw new InteractionContextNotFoundException($name);
        }

        return $this->contexts->get($name);
    }
}
