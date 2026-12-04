<?php

namespace App\GameElement\Interaction;

use PennyPHP\Core\GameObjectInterface;

/**
 * Where an object is shown to the viewer: the same object may offer different interactions in each place.
 * Each GameElement owning a "place" defines its own context (e.g. Map\Interaction\MapFieldInteractionContext),
 * so this element does not need to know the others. Providers check the context with instanceof.
 *
 * Contexts are services (tag interaction.context) identified by getName(): the name travels with the interaction
 * so that the context can be resolved again when the player executes it. Get them from the container (or
 * InteractionEngine::getContext()), not with `new`: they may have dependencies.
 */
interface InteractionContextInterface
{
    public static function getName(): string;

    /**
     * Whether $viewer can see $object in this place: when it cannot, no interaction is offered (nor can be executed),
     * whatever the providers say.
     */
    public function allows(GameObjectInterface $object, GameObjectInterface $viewer): bool;
}
