<?php

namespace App\GameElement\Equipment;

use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Equipment\Component\EquipmentSetComponent;
use App\GameElement\Equipment\Component\EquippedComponent;
use App\GameElement\Equipment\Event\EquipEvent;
use App\GameElement\Equipment\Event\UnequipEvent;
use App\GameElement\Equipment\Exception\IncompatibleEquipmentTargetSlotException;
use App\GameElement\Equipment\Repository\EquippedRepository;
use Doctrine\ORM\EntityManagerInterface;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

/**
 * An item is equipped by attaching an EquippedComponent to it (it stays where it is, e.g. in the owner's bag).
 */
readonly class EquipmentEngine
{
    public function __construct(
        private EntityManagerInterface   $entityManager,
        private EventDispatcherInterface $eventDispatcher,
        private EquippedRepository       $equippedRepository,
    )
    {
    }

    /**
     * Equips $equipment in $slot of $equipmentSet, unequipping the item currently in that slot (if any).
     *
     * @throws IncompatibleEquipmentTargetSlotException
     */
    public function equip(EquipmentComponent $equipment, EquipmentSetComponent $equipmentSet, string $slot): void
    {
        if (!$equipmentSet->hasSlot($slot)) {
            throw new IncompatibleEquipmentTargetSlotException($slot, $equipmentSet->getSlots());
        }
        if ($equipment->getTargetSlot() !== $slot) {
            throw new IncompatibleEquipmentTargetSlotException($slot, [$equipment->getTargetSlot()]);
        }

        $this->unequip($equipmentSet->getGameObject(), $slot);

        $equipped = new EquippedComponent($equipmentSet->getGameObject(), $slot);
        $equipment->getGameObject()->setComponent($equipped);
        // explicit persist: components added to an already persisted GameObject are not cascaded
        $this->entityManager->persist($equipped);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new EquipEvent($equipment->getGameObject(), $equipmentSet->getGameObject(), $slot));
    }

    /** Unequips the item in $slot of $from, if any */
    public function unequip(GameObjectInterface $from, string $slot): void
    {
        $equipped = $this->equippedRepository->findEquipped($from, $slot);
        if (!$equipped) {
            return;
        }

        $equipment = $equipped->getGameObject();
        $equipment->removeComponent(EquippedComponent::class);
        $this->entityManager->remove($equipped);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new UnequipEvent($equipment, $from, $slot));
    }

    public function getEquipment(GameObjectInterface $gameObject, string $slot): ?GameObjectInterface
    {
        return $this->equippedRepository->findEquipped($gameObject, $slot)?->getGameObject();
    }
}
