<?php

namespace App\GameElement\Equipment\Repository;

use App\GameElement\Equipment\Component\EquippedComponent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use PennyPHP\Core\GameObjectInterface;

class EquippedRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EquippedComponent::class);
    }


    /** The item equipped by $equipmentSet (the owner, e.g. the player character) in $slot */
    public function findEquipped(GameObjectInterface $equipmentSet, string $slot): ?EquippedComponent
    {
        return $this->findOneBy([
            'equipmentSetId' => $equipmentSet->getId(),
            'slot' => $slot,
        ]);
    }
}