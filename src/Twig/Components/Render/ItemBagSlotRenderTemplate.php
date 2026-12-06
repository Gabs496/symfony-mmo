<?php

namespace App\Twig\Components\Render;

use App\GameElement\Item\Component\ItemInBagSlotComponent;
use App\GameElement\Item\Interaction\ItemBagInteractionContext;
use App\GameElement\Render\Component\RenderComponent;
use PennyPHP\Core\Entity\GameObject;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Render of an item in a bag. Its interactions are not computed here: the dropdown loads them from
 * app_interaction_list each time it is opened.
 */
#[AsTwigComponent(name: "Render:ItemBagSlotRenderTemplate", template: 'components/Render/ItemBagSlotRenderTemplate.html.twig')]
final class ItemBagSlotRenderTemplate
{
    public GameObject $item;
    public RenderComponent $render;
    public ItemInBagSlotComponent $slotComponent;

    public function mount(GameObject $item): void
    {
        $this->item = $item;
        $this->render = $item->getComponent(RenderComponent::class);
        $this->slotComponent = $item->getComponent(ItemInBagSlotComponent::class);
    }

    public function getContextName(): string
    {
        return ItemBagInteractionContext::getName();
    }
}
