<?php

namespace App\GameElement\Interaction\Event;

use PennyPhp\ServerToClientEvent\Event\ClientEventInterface;

/**
 * Client event: what the player can do on other objects may have changed (new ability, mastery, equipment...).
 * It is sent only to that player (private topic), so its name does not need to contain the player id.
 */
readonly class ViewerInteractionsChangedEvent implements ClientEventInterface
{
    public function getClientEventName(): string
    {
        return 'viewer_interactions_changed';
    }
}
