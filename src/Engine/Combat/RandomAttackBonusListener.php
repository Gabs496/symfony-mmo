<?php

namespace App\Engine\Combat;

use App\Engine\Math;
use App\GameElement\Combat\Event\AttackEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Game rule: every attack gets a random bonus of 1-10% on each of its stats
 * (base + equipment and any other CombatStatProviderInterface, already in the Attack).
 */
#[AsEventListener(AttackEvent::class)]
readonly class RandomAttackBonusListener
{
    private const float MAXIMUM_BONUS_ATTACK_PERCENTAGE = 0.1;

    public function __invoke(AttackEvent $event): void
    {
        $stats = $event->getAttack()->getStatCollection();
        foreach ($stats->getStats() as $stat) {
            $stats->increase($stat::class, $this->rollBonus($stat->getValue()));
        }
    }

    private function rollBonus(float $value): float
    {
        $maximumBonus = Math::mul($value, self::MAXIMUM_BONUS_ATTACK_PERCENTAGE);
        $randomPercentage = bcmul(rand(1, 100), 0.01, 2);
        return Math::mul($maximumBonus, $randomPercentage);
    }
}
