<?php

namespace App\Twig\Components\Render;

use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\Engine\InteractionEngine;
use App\GameElement\Item\Component\ItemInBagSlotComponent;
use App\GameElement\Item\Interaction\ItemBagInteractionContext;
use App\GameElement\Render\Component\RenderComponent;
use PennyPHP\Core\Engine\GameObjectEngine;
use PennyPHP\Core\Entity\GameObject;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/** Render of an item in a bag. The only viewer of a bag is its owner, so interactions are computed for it. */
#[AsTwigComponent(name: "Render:ItemBagSlotRenderTemplate", template: 'components/Render/ItemBagSlotRenderTemplate.html.twig')]
final class ItemBagSlotRenderTemplate
{
    public GameObject $item;
    public RenderComponent $render;
    public ItemInBagSlotComponent $slotComponent;

    public function __construct(
        private readonly InteractionEngine $interactionEngine,
        private readonly GameObjectEngine  $gameObjectEngine,
    )
    {
    }

    public function mount(GameObject $item): void
    {
        $this->item = $item;
        $this->render = $item->getComponent(RenderComponent::class);
        $this->slotComponent = $item->getComponent(ItemInBagSlotComponent::class);
    }

    /** @return AbstractInteraction[] */
    public function getInteractions(): array
    {
        $owner = $this->gameObjectEngine->get($this->slotComponent->getBagId());
        return $this->interactionEngine->getInteractions($this->item, $owner, new ItemBagInteractionContext());
    }
}
