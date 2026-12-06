<?php

namespace App\GameElement\Map\Component;

use App\GameElement\Map\Component\Spawn\ObjectSpawn;
use App\GameElement\Render\Component\RenderComponent;
use Attribute;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use PennyPHP\Core\Entity\GameComponent;

#[Attribute(Attribute::TARGET_CLASS)]
#[ORM\Entity]
class MapComponent extends GameComponent
{
    /**
     * Not persisted: maps are in-memory objects declaring their spawns in the attribute
     * @var Collection<int, ObjectSpawn>
     */
    protected Collection $spawns;

    public function __construct(
        #[ORM\Column]
        protected float $coordinateX,
        #[ORM\Column]
        protected float $coordinateY,
        /** @var array<ObjectSpawn> $spawns */
        array $spawns =[],
    )
    {
        $this->spawns = new ArrayCollection($spawns);
        parent::__construct();
    }

    public function getCoordinateX(): float
    {
        return $this->coordinateX;
    }

    public function getCoordinateY(): float
    {
        return $this->coordinateY;
    }

    /** @return Collection<int, ObjectSpawn> */
    public function getSpawns(): Collection
    {
        // a MapComponent loaded by Doctrine is built without the constructor
        return $this->spawns ?? $this->spawns = new ArrayCollection();
    }

    public function getName(): string
    {
        return $this->gameObject->getComponent(RenderComponent::class)->getName();
    }
}