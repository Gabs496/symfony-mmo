<?php

namespace App\Twig\Components;

use App\GameElement\Combat\Engine\CombatStatEngine;
use PennyPHP\Core\GameObjectInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/** Stats used in combat: base + bonus (equipment...), see CombatStatEngine */
#[AsTwigComponent]
final class CombatStats
{
    public GameObjectInterface $gameObject;

    public function __construct(
        private readonly CombatStatEngine $combatStatEngine,
    )
    {
    }

    public function mount(GameObjectInterface $gameObject): void
    {
        $this->gameObject = $gameObject;
    }

    /** @return array<array{label: string, value: float, bonus: float}> */
    public function getRows(): array
    {
        $bonus = $this->combatStatEngine->getBonusStats($this->gameObject);

        $rows = [];
        foreach ($this->combatStatEngine->getStats($this->gameObject)->getStats() as $stat) {
            $rows[] = [
                'label' => $stat::getLabel(),
                'value' => $stat->getValue(),
                'bonus' => $bonus->getStat($stat::class)->getValue(),
            ];
        }

        return $rows;
    }
}
