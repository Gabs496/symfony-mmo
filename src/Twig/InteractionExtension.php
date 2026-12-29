<?php

namespace App\Twig;

use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * interactive(object, context, default = false): attributes that make any element interactive, handled by the page
 * interactions menu (Twig component InteractionsMenu, Stimulus interactions_menu):
 *   <div {{ interactive(item.id, 'item_bag') }}>…</div>
 *   {{ component('Render:ItemRenderTemplate', {item: item}|merge(interactive(item.id, 'item_bag'))) }}
 *   <div {{ attributes.defaults(interactive(object.id, 'map_field', default=true)) }}>…</div>
 *
 * - default false: click (or Enter/Space) opens the menu with the interactions of that object in that context;
 * - default true: click (or Enter/Space) executes the default interaction (app_interaction_default,
 *   DefaultInteractionResolverInterface), the menu is opened with right click / long press / context-menu key.
 */
final class InteractionExtension extends AbstractExtension
{
    public function __construct(private readonly UrlGeneratorInterface $urlGenerator)
    {
    }

    public function getFunctions(): array
    {
        return [
            // the attributes are escaped by HtmlAttributes itself
            new TwigFunction('interactive', [$this, 'interactive'], ['is_safe' => ['html']]),
        ];
    }

    public function interactive(string $object, string $context, bool $default = false): HtmlAttributes
    {
        // read by the interactions_menu controller (the only coupling between the element and the menu)
        $attributes = [
            'data-interactive-url' => $this->urlGenerator->generate('app_interaction_list', ['context' => $context, 'object' => $object, 'dropdown' => 1]),
            'data-interactive-object' => $object,
            'data-interactive-context' => $context,
        ];
        if ($default) {
            $attributes['data-interactive-default'] = 'true';
        }

        return new HtmlAttributes($attributes + [
            'role' => 'button',
            'tabindex' => '0',
            'aria-haspopup' => 'true',
            'aria-expanded' => 'false',
        ]);
    }
}
