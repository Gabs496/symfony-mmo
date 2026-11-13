<?php

namespace App\GameElement\Combat;

use App\GameElement\Combat\Component\AbstractStat;
use PennyPHP\Core\GameObjectInterface;

/**
 * Adds stats to a fighter on top of the base ones of its CombatComponent (tag: combat.stat_provider),
 * e.g. equipment, buffs... Implemented by the element owning the source of the stats, so Combat does not
 * need to know it. Aggregated by Engine\CombatStatEngine.
 */
interface CombatStatProviderInterface
{
    /** @return iterable<AbstractStat> */
    public function getStats(GameObjectInterface $fighter): iterable;
}
