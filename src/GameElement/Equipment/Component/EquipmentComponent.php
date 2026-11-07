<?php

namespace App\GameElement\Equipment\Component;

use App\GameElement\Combat\Component\AbstractStat;
use Attribute;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use PennyPHP\Core\Entity\GameComponent;

#[Attribute(Attribute::TARGET_CLASS)]
#[Entity]
class EquipmentComponent extends GameComponent
{
    public function __construct(
        #[Column]
        private readonly string $targetSlot,
        /** @var array<AbstractStat> json_document keeps the stat classes (plain json would load empty arrays) */
        #[Column(type: 'json_document', nullable: false)]
        private array           $stats = [],
    )
    {
        parent::__construct();
    }

    public function getTargetSlot(): string
    {
        return $this->targetSlot;
    }

    public function getStats(): array
    {
        return $this->stats;
    }

    public function setStats(array $stats): void
    {
        $this->stats = $stats;
    }
}