<?php

namespace App\GameElement\Equipment\Interaction;

use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Equipment\Component\EquipmentSetComponent;
use App\GameElement\Equipment\EquipmentEngine;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class EquipInteractionHandler
{
    public function __construct(
        private GameObjectEngine $gameObjectEngine,
        private EquipmentEngine  $equipmentEngine,
    )
    {
    }

    public function __invoke(EquipInteraction $interaction): void
    {
        $equipment = $this->gameObjectEngine->get($interaction->getObjectId())->getComponent(EquipmentComponent::class);
        $equipmentSet = $this->gameObjectEngine->get($interaction->getViewerId())->getComponent(EquipmentSetComponent::class);

        $this->equipmentEngine->equip($equipment, $equipmentSet, $equipment->getTargetSlot());
    }
}
