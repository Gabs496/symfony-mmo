<?php

namespace App\GameElement\Combat\Engine;

use App\GameElement\Character\Component\CharacterComponent;
use App\GameElement\Character\Engine\HealthEngine;
use App\GameElement\Combat\Event\DefeatEvent;
use App\GameElement\Combat\Phase\Attack;
use App\GameElement\Combat\Phase\AttackResult;
use App\GameElement\Combat\Phase\Defense;
use PennyPHP\Core\GameObjectInterface;
use PennyPHP\Core\Repository\GameObjectRepository;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

/**
 * Manager used by CombatEngine for fighters whose CombatComponent does not declare a managerId.
 * Plain rules: stats from CombatStatEngine (+ random attack bonus), damage applied to the health,
 * DefeatEvent when the defender reaches 0 health. No notifications, no counterattack, no removal:
 * fighters needing more behavior declare their own manager (or extend this one).
 */
readonly class DefaultCombatManager implements CombatManagerInterface
{
    public const string ID = 'default_combat_manager';

    public function __construct(
        protected CombatStatEngine         $combatStatEngine,
        protected CombatSystemInterface    $combatSystem,
        protected HealthEngine             $healthEngine,
        protected GameObjectRepository     $gameObjectRepository,
        protected EventDispatcherInterface $eventDispatcher,
    )
    {
    }

    public static function getId(): string
    {
        return self::ID;
    }

    public function generateAttack(GameObjectInterface $attacker, GameObjectInterface $defender): Attack
    {
        $stats = $this->combatStatEngine->getOffensiveStats($attacker);
        foreach ($stats->getStats() as $stat) {
            $stats->increase($stat::class, $this->combatSystem::getBonusAttack($stat->getValue()));
        }

        return new Attack($attacker, $stats);
    }

    public function generateDefense(Attack $attack, GameObjectInterface $defender): Defense
    {
        return new Defense($defender, $this->combatStatEngine->getDefensiveStats($defender));
    }

    public function defend(Attack $attack, Defense $defense): AttackResult
    {
        $damage = $this->combatSystem->calculateDamage($attack, $defense);
        $defender = $defense->getDefender();

        // A fighter without health (CharacterComponent) takes no damage and cannot be defeated
        if (!$character = $defender->getComponent(CharacterComponent::class)) {
            return new AttackResult($attack, $defense, $damage);
        }

        $this->healthEngine->decreaseCurrentHealth($defender, $damage->getValue());
        $this->gameObjectRepository->save($defender);

        return new AttackResult($attack, $defense, $damage, !$character->isAlive());
    }

    public function afterAttack(AttackResult $attackResult): void
    {
    }

    public function afterDefense(AttackResult $defenseResult): void
    {
        if ($defenseResult->isDefeated()) {
            $this->eventDispatcher->dispatch(new DefeatEvent($defenseResult->getAttack(), $defenseResult->getDefense()));
        }
    }
}
