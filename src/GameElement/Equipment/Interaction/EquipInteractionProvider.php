<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Interaction\Action;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Item\Component\ItemInBagSlotComponent;
use App\GameElement\Item\Interaction\ItemBagInteractionContext;
use PennyPHP\Core\GameObjectInterface;

readonly class EquipInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): iterable
    {
        if (!$context instanceof ItemBagInteractionContext
            || !$object->hasComponent(EquipmentComponent::class)
            || $object->getComponent(ItemInBagSlotComponent::class)?->getBagId() !== $viewer->getId()
        ) {
            return;
        }

        yield new EquipInteraction(new Action('app_item_equip', ['id' => $object->getId()]));
    }
}
