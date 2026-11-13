<?php

namespace App\GameElement\Combat\Engine;

use App\GameElement\Combat\CombatStatProviderInterface;
use App\GameElement\Combat\Component\CombatComponent;
use App\GameElement\Combat\Component\Stat\OffensiveStat;
use App\GameElement\Combat\StatCollection;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

/** Stats of a fighter: base stats (CombatComponent) + the ones added by the CombatStatProviderInterface services */
readonly class CombatStatEngine
{
    /** @param iterable<CombatStatProviderInterface> $providers */
    public function __construct(
        #[AutowireIterator('combat.stat_provider')]
        private iterable $providers,
    )
    {
    }

    public function getStats(GameObjectInterface $fighter): StatCollection
    {
        $stats = $this->getBonusStats($fighter);
        foreach ($fighter->getComponent(CombatComponent::class)?->getStats() ?? [] as $stat) {
            $stats->increase($stat::class, $stat->getValue());
        }

        return $stats;
    }

    /** Only the stats added by the providers (e.g. equipment) */
    public function getBonusStats(GameObjectInterface $fighter): StatCollection
    {
        $stats = new StatCollection();
        foreach ($this->providers as $provider) {
            foreach ($provider->getStats($fighter) as $stat) {
                $stats->increase($stat::class, $stat->getValue());
            }
        }

        return $stats;
    }

    public function getOffensiveStats(GameObjectInterface $fighter): StatCollection
    {
        return new StatCollection(array_filter($this->getStats($fighter)->getStats(), fn($stat) => $stat instanceof OffensiveStat));
    }

    public function getDefensiveStats(GameObjectInterface $fighter): StatCollection
    {
        return new StatCollection(array_filter($this->getStats($fighter)->getStats(), fn($stat) => !$stat instanceof OffensiveStat));
    }
}
