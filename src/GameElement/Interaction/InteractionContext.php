<?php

namespace App\GameElement\Interaction;

/** Where the object is shown to the viewer: the same object may offer different interactions in each place. */
enum InteractionContext: string
{
    case MAP = 'map';
    case ITEM_BAG = 'item_bag';
}
