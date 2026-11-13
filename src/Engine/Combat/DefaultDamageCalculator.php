<?php

namespace App\Engine\Combat;

use App\Engine\Math;
use App\GameElement\Combat\Component\Stat\PhysicalAttackStat;
use App\GameElement\Combat\Component\Stat\PhysicalDefenseStat;
use App\GameElement\Combat\Engine\DamageCalculatorInterface;
use App\GameElement\Combat\Phase\Attack;
use App\GameElement\Combat\Phase\Damage;
use App\GameElement\Combat\Phase\Defense;

class DefaultDamageCalculator implements DamageCalculatorInterface
{
    protected const float MINIMUM_DAMAGE = 0.01;

    public function calculateDamage(Attack $attack, Defense $defense): Damage
    {
        $offensiveStats = $attack->getStatCollection();
        $defensiveStats = $defense->getStatCollection();
        $damage = new Damage();

        foreach ($offensiveStats->getStats() as $offensiveStat) {

            if ($offensiveStat instanceof PhysicalAttackStat) {
                $defenseStat = $defensiveStats->getStat(PhysicalDefenseStat::class);
                $defenseValue = Math::mul($defenseStat->getValue(), 0.1);
                $physicalDamage = max(Math::sub($offensiveStat->getValue(), $defenseValue), 0.0);
                $damage->increaseValue($physicalDamage);
                break;
            }
        }

        if (Math::compare($damage->getValue(), 0.0) === 0) {
            $damage->increaseValue(self::MINIMUM_DAMAGE);
        }

        return $damage;
    }
}
