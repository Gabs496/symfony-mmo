<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Dropdown of the interactions of an object in a context, loaded from app_interaction_list each time it is opened
 * (Stimulus interactions_dropdown), so they always match the current situation. The content of the component is the
 * dropdown toggle, e.g.:
 *   <twig:InteractionsDropdown :object="item.id" context="item_bag">…icon…</twig:InteractionsDropdown>
 */
#[AsTwigComponent]
final class InteractionsDropdown
{
    /** Id of the game object */
    public string $object;

    /** Name of the InteractionContextInterface (e.g. "map_field", "item_bag") */
    public string $context;

    /** Classes of the toggle element */
    public string $toggleClass = 'dropdown-toggle';

    /** Id of the turbo-frame, the one rendered by templates/interaction/frame.html.twig */
    public function getFrameId(): string
    {
        return 'interactions_' . $this->context . '_' . $this->object;
    }
}
