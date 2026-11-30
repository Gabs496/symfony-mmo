<?php

namespace App\GameElement\Scouting\Repository;

use App\GameElement\Scouting\Component\ScoutedByComponent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use PennyPHP\Core\GameObjectInterface;

class ScoutedByRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ScoutedByComponent::class);
    }

    /** @return ScoutedByComponent[] the objects found by $scout that still exist */
    public function findAllScoutedBy(GameObjectInterface $scout): array
    {
        return $this->findBy(['scoutId' => $scout->getId()]);
    }
}
