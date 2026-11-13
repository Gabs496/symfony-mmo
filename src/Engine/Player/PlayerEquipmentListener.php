<?php

namespace App\Engine\Player;

use App\Entity\Data\Player;
use App\GameElement\Equipment\Event\EquipEvent;
use App\GameElement\Equipment\Event\UnequipEvent;
use App\Stream\PlayerStatsStream;
use App\Stream\Streamer;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/** Equipment changes the combat stats: refresh the stats panel of the player */
readonly class PlayerEquipmentListener
{
    public function __construct(
        private Streamer $streamer,
    )
    {
    }

    #[AsEventListener(EquipEvent::class)]
    public function onEquip(EquipEvent $event): void
    {
        $this->sendStats($event->getTo()->getComponent(Player::class));
    }

    #[AsEventListener(UnequipEvent::class)]
    public function onUnequip(UnequipEvent $event): void
    {
        $this->sendStats($event->getFrom()->getComponent(Player::class));
    }

    private function sendStats(?Player $player): void
    {
        if ($player) {
            $this->streamer->send(new PlayerStatsStream($player));
        }
    }
}
