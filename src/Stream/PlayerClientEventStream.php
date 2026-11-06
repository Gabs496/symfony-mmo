<?php

namespace App\Stream;

use App\Entity\Data\Player;
use PennyPhp\ServerToClientEvent\Event\ClientEventInterface;

/**
 * Emits a client event ("server.<clientEventName>" on document) in the browser of ONE player only,
 * through its private topic. Listen to it as to any server-to-client event, e.g. with live_render_on().
 */
readonly class PlayerClientEventStream extends AbstractPlayerGuiStream
{
    public function __construct(
        Player|string                $player,
        private ClientEventInterface $event,
    )
    {
        parent::__construct($player);
    }

    public function getTemplate(): string
    {
        return 'streams/player_client_event.stream.html.twig';
    }

    public function getOptions(): array
    {
        return ['eventName' => $this->event->getClientEventName()];
    }

    public function getAction(): ?string
    {
        return null;
    }
}
