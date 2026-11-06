<?php

namespace App\GameElement\Interaction;

/**
 * Where an object is shown to the viewer: the same object may offer different interactions in each place.
 * Each GameElement owning a "place" defines its own context (e.g. Map\Interaction\MapFieldInteractionContext),
 * so this element does not need to know the others. Providers check the context with instanceof; a context may
 * carry data about the place.
 */
interface InteractionContextInterface
{
}
