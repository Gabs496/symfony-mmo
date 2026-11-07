<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Equipment\Component\EquipmentSetComponent;
use App\GameElement\Equipment\Component\EquippedComponent;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Item\Component\ItemInBagSlotComponent;
use App\GameElement\Item\Interaction\ItemBagInteractionContext;
use PennyPHP\Core\GameObjectInterface;

/** Equip / Unequip an equipment item of the viewer's own bag (an equipped item stays in the bag) */
readonly class EquipInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): iterable
    {
        if (!$context instanceof ItemBagInteractionContext
            || !$object->hasComponent(EquipmentComponent::class)
            || !$viewer->hasComponent(EquipmentSetComponent::class)
            || $object->getComponent(ItemInBagSlotComponent::class)?->getBagId() !== $viewer->getId()
        ) {
            return;
        }

        $equipped = $object->getComponent(EquippedComponent::class);
        if ($equipped instanceof EquippedComponent && $equipped->getEquipmentSetId() === $viewer->getId()) {
            yield new UnequipInteraction();
        } elseif (!$equipped) {
            yield new EquipInteraction();
        }
    }
}
