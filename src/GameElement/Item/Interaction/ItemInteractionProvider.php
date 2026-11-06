<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Healing\Component\HealingComponent;
use App\GameElement\Interaction\Action;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Interaction\InteractionProviderInterface;
use App\GameElement\Item\Component\ItemInBagSlotComponent;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

/** Basic actions on an item in the viewer's own bag. Low priority: "Drop" is listed last. */
#[AsTaggedItem(priority: -100)]
readonly class ItemInteractionProvider implements InteractionProviderInterface
{
    public function getInteractions(GameObjectInterface $object, GameObjectInterface $viewer, InteractionContextInterface $context): iterable
    {
        if (!$context instanceof ItemBagInteractionContext
            || $object->getComponent(ItemInBagSlotComponent::class)?->getBagId() !== $viewer->getId()
        ) {
            return;
        }

        if ($object->hasComponent(HealingComponent::class)) {
            yield new EatInteraction(new Action('app_item_eat', ['id' => $object->getId()]));
        }

        yield new DropInteraction(new Action('app_item_drop', ['id' => $object->getId()]));
    }
}
