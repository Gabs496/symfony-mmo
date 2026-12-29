<?php

namespace App\GameElement\Interaction\Engine;

use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\DefaultInteractionResolverInterface;
use App\GameElement\Interaction\Exception\InteractionContextNotFoundException;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use PennyPHP\Core\GameObjectInterface;
use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;

readonly class InteractionEngine
{
    /** @param iterable<InteractionProviderInterface> $providers */
    public function __construct(
        #[AutowireIterator('interaction.provider')]
        private iterable           $providers,
        #[AutowireLocator('interaction.context', defaultIndexMethod: 'getName')]
        private ContainerInterface $contexts,
        private DefaultInteractionResolverInterface $defaultResolver,
        private MessageBusInterface $messageBus,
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

    /**
     * The interaction to execute when $viewer activates $object without choosing one (see
     * DefaultInteractionResolverInterface): null if nothing is offered or nothing must be executed by default.
     */
    public function findDefault(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): ?AbstractInteraction
    {
        $interactions = $this->getInteractions($object, $viewer, $context);
        if ($interactions === []) {
            return null;
        }

        $default = $this->defaultResolver->resolve($interactions, $object, $viewer, $context);

        // a resolver can only choose among the offered interactions
        return in_array($default, $interactions, true) ? $default : null;
    }

    /**
     * Executes an interaction: the AbstractInteraction instance is dispatched as a Messenger message, handled by the
     * #[AsMessageHandler] of its class (sync today; routing the class to a transport in messenger.yaml makes it async).
     * Pass only interactions obtained from find(), findDefault() or getInteractions(): they are bound to
     * object/viewer/context and they are the ones currently offered, so allowed, to the viewer.
     *
     * @throws \Throwable the exception of the handler as it was thrown (e.g. a UserNotificationException), not
     *                    wrapped in Messenger's HandlerFailedException
     */
    public function execute(AbstractInteraction $interaction): void
    {
        try {
            $this->messageBus->dispatch($interaction);
        } catch (HandlerFailedException $e) {
            $wrapped = $e->getWrappedExceptions();
            throw $wrapped[array_key_first($wrapped)] ?? $e;
        }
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
