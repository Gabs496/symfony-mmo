<?php

namespace App\GameElement\Item\Interaction;

use App\GameElement\Interaction\InteractionContextInterface;
use PennyPHP\Core\GameObjectInterface;

/** The object is shown as an item in a bag */
final readonly class ItemBagInteractionContext implements InteractionContextInterface
{
    public static function getName(): string
    {
        return 'item_bag';
    }

    public function allows(GameObjectInterface $object, GameObjectInterface $viewer): bool
    {
        return true;
    }
}
