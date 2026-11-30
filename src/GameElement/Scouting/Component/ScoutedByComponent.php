<?php

namespace App\GameElement\Scouting\Component;

use App\GameElement\Scouting\Repository\ScoutedByRepository;
use Attribute;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Index;
use Doctrine\ORM\Mapping\Table;
use PennyPHP\Core\Entity\GameComponent;
use PennyPHP\Core\GameObjectInterface;

/** Attached to an object found by scouting: who found it (the game object of the player character) */
#[Attribute(Attribute::TARGET_CLASS)]
#[Entity(repositoryClass: ScoutedByRepository::class)]
#[Table(name: 'scouting_scouted_by_component')]
#[Index(fields: ['scoutId'])]
class ScoutedByComponent extends GameComponent
{
    #[Column]
    private string $scoutId;

    #[Column]
    private float $scoutedAt;

    public function __construct(GameObjectInterface|string $scout)
    {
        parent::__construct();
        $this->scoutId = is_string($scout) ? $scout : $scout->getId();
        $this->scoutedAt = microtime(true);
    }

    public function getScoutId(): string
    {
        return $this->scoutId;
    }

    public function isScoutedBy(GameObjectInterface $scout): bool
    {
        return $this->scoutId === $scout->getId();
    }

    public function getScoutedAt(): float
    {
        return $this->scoutedAt;
    }
}
