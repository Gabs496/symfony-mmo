<?php

namespace App\GameElement\Equipment\Component;

use App\GameElement\Equipment\Repository\EquippedRepository;
use Attribute;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Index;
use PennyPHP\Core\Entity\GameComponent;
use PennyPHP\Core\GameObjectInterface;

/** Attached to an equipment item while it is equipped: who equipped it (the equipment set owner) and where */
#[Attribute(Attribute::TARGET_CLASS)]
#[Entity(repositoryClass: EquippedRepository::class)]
#[Index(fields: ['equipmentSetId', 'slot'])]
class EquippedComponent extends GameComponent
{
    #[Column]
    private string $equipmentSetId;

    public function __construct(
        GameObjectInterface $equipmentSet,
        #[Column]
        private string $slot,
    )
    {
        parent::__construct();
        $this->equipmentSetId = $equipmentSet->getId();
    }

    public function getEquipmentSetId(): string
    {
        return $this->equipmentSetId;
    }

    public function setEquipmentSetId(string $equipmentSetId): void
    {
        $this->equipmentSetId = $equipmentSetId;
    }

    public function getSlot(): string
    {
        return $this->slot;
    }

    public function setSlot(string $slot): void
    {
        $this->slot = $slot;
    }
}
