<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Item\Component\ItemInBagSlotComponent;
use PennyPHP\Core\GameObjectInterface;

/** The object is shown as an item in a bag: only the owner of the bag sees it */
final readonly class ItemBagInteractionContext implements InteractionContextInterface
{
    public static function getName(): string
    {
        return 'item_bag';
    }

    public function allows(GameObjectInterface $object, GameObjectInterface $viewer): bool
    {
        return $object->getComponent(ItemInBagSlotComponent::class)?->getBagId() === $viewer->getId();
    }
}
