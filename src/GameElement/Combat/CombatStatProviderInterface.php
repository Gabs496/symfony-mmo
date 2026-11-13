<?php

namespace App\GameElement\Combat;

use App\GameElement\Combat\Component\AbstractStat;
use PennyPHP\Core\GameObjectInterface;

/**
 * Adds stats to a fighter on top of the base ones of its CombatComponent (tag: combat.stat_provider),
 * e.g. equipment, buffs... Implemented by the element owning the source of the stats, so Combat does not
 * need to know it. Aggregated by Engine\CombatStatEngine.
 * Stats must be deterministic (they are also shown in the stats panel): per-attack modifiers belong
 * to an AttackEvent/DefendEvent listener instead.
 */
interface CombatStatProviderInterface
{
    /** @return iterable<AbstractStat> */
    public function getStats(GameObjectInterface $fighter): iterable;
}
