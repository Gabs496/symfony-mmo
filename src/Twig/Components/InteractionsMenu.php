<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * The single interactions menu of the page (rendered once, in base.html.twig, directly in <body>: outside every
 * stacking context and never touched by the Turbo Streams).
 * Any element with the attributes of interactive(object, context) opens it: the Stimulus interactions_menu places it
 * next to the element (Popper) and loads in its frame the interactions currently offered to the player
 * (app_interaction_list), so they are always up to date. For the elements with interactive(..., default=true) a click
 * submits instead its hidden form to app_interaction_default.
 */
#[AsTwigComponent]
final class InteractionsMenu
{
    /** Id of the turbo-frame: app_interaction_list answers with the frame requested in the Turbo-Frame header */
    public const string FRAME_ID = 'interactions_menu';

    public function getFrameId(): string
    {
        return self::FRAME_ID;
    }
}
