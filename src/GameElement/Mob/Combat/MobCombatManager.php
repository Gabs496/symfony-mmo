<?php

namespace App\GameElement\Mob\Combat;

use App\GameElement\Character\Component\CharacterComponent;
use App\GameElement\Character\Engine\HealthEngine;
use App\GameElement\Combat\Engine\CombatEngine;
use App\GameElement\Combat\Engine\CombatStatEngine;
use App\GameElement\Combat\Engine\DamageCalculatorInterface;
use App\GameElement\Combat\Engine\DefaultCombatManager;
use App\GameElement\Combat\Phase\Attack;
use App\GameElement\Combat\Phase\AttackResult;
use App\GameElement\Combat\Phase\Defense;
use App\GameElement\Mob\Event\MobDefeatEvent;
use PennyPHP\Core\Repository\GameObjectRepository;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

/** Default rules + a defeated mob is removed from the world, otherwise it counterattacks */
readonly class MobCombatManager extends DefaultCombatManager
{
    public const string ID = 'mob_combat_manager';

    public function __construct(
        CombatStatEngine          $combatStatEngine,
        DamageCalculatorInterface $combatSystem,
        HealthEngine              $healthEngine,
        GameObjectRepository      $gameObjectRepository,
        EventDispatcherInterface  $eventDispatcher,
        private CombatEngine      $combatEngine,
    )
    {
        parent::__construct($combatStatEngine, $combatSystem, $healthEngine, $gameObjectRepository, $eventDispatcher);
    }

    public static function getId(): string
    {
        return self::ID;
    }

    public function defend(Attack $attack, Defense $defense): AttackResult
    {
        $attackResult = parent::defend($attack, $defense);

        if ($attackResult->isDefeated()) {
            $this->gameObjectRepository->remove($defense->getDefender());
        }

        return $attackResult;
    }

    public function afterDefense(AttackResult $defenseResult): void
    {
        parent::afterDefense($defenseResult);

        $defender = $defenseResult->getDefense()->getDefender();
        $attacker = $defenseResult->getAttack()->getAttacker();

        if ($defenseResult->isDefeated()) {
            $this->eventDispatcher->dispatch(new MobDefeatEvent($attacker, $defender));
            return;
        }

        if ($defender->getComponent(CharacterComponent::class)?->isAlive()) {
            $this->combatEngine->attack($defender, $attacker);
        }
    }
}
