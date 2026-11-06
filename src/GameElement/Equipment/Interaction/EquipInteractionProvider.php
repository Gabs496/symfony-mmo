<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Interaction\Action;
use App\GameElement\Interaction\InteractionContext;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Item\Component\ItemInBagSlotComponent;
use PennyPHP\Core\GameObjectInterface;

readonly class EquipInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContext $context): iterable
    {
        if ($context !== InteractionContext::ITEM_BAG
            || !$object->hasComponent(EquipmentComponent::class)
            || $object->getComponent(ItemInBagSlotComponent::class)?->getBagId() !== $viewer->getId()
        ) {
            return;
        }

        yield new EquipInteraction(new Action('app_item_equip', ['id' => $object->getId()]));
    }
}
