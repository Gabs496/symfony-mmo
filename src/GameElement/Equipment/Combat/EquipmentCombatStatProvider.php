<?php

namespace App\GameElement\Equipment\Combat;

use App\GameElement\Combat\CombatStatProviderInterface;
use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Equipment\Repository\EquippedRepository;
use PennyPHP\Core\GameObjectInterface;

/** Stats of the items equipped by the fighter */
readonly class EquipmentCombatStatProvider implements CombatStatProviderInterface
{
    public function __construct(
        private EquippedRepository $equippedRepository,
    )
    {
    }

    public function getStats(GameObjectInterface $fighter): iterable
    {
        foreach ($this->equippedRepository->findAllEquipped($fighter) as $equipped) {
            yield from $equipped->getGameObject()->getComponent(EquipmentComponent::class)?->getStats() ?? [];
        }
    }
}
