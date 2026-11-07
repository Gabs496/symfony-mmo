<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Equipment\Component\EquippedComponent;
use App\GameElement\Equipment\EquipmentEngine;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class UnequipInteractionHandler
{
    public function __construct(
        private GameObjectEngine $gameObjectEngine,
        private EquipmentEngine  $equipmentEngine,
    )
    {
    }

    public function __invoke(UnequipInteraction $interaction): void
    {
        $equipped = $this->gameObjectEngine->get($interaction->getObjectId())->getComponent(EquippedComponent::class);
        if (!$equipped instanceof EquippedComponent) {
            return; // already unequipped
        }

        $this->equipmentEngine->unequip($this->gameObjectEngine->get($interaction->getViewerId()), $equipped->getSlot());
    }
}
