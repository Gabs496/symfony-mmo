<?php

namespace App\Engine\Player;

use App\Engine\Math;
use App\GameElement\Character\Engine\HealthEngine;
use App\GameElement\Combat\Engine\CombatStatEngine;
use App\GameElement\Combat\Engine\DamageCalculatorInterface;
use App\GameElement\Combat\Engine\DefaultCombatManager;
use App\GameElement\Combat\Phase\Attack;
use App\GameElement\Combat\Phase\AttackResult;
use App\GameElement\Combat\Phase\Defense;
use App\GameElement\Notification\Engine\NotificationEngine;
use App\GameElement\Render\Component\RenderComponent;
use App\Repository\Data\PlayerCharacterRepository;
use PennyPHP\Core\GameObjectInterface;
use PennyPHP\Core\Repository\GameObjectRepository;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

/** Default rules + notifications to the player about damage inflicted/received and defeated enemies */
readonly class PlayerCombatManager extends DefaultCombatManager
{
    public const string ID = 'player_combat_manager';

    public function __construct(
        CombatStatEngine                  $combatStatEngine,
        DamageCalculatorInterface         $combatSystem,
        HealthEngine                      $healthEngine,
        GameObjectRepository              $gameObjectRepository,
        EventDispatcherInterface          $eventDispatcher,
        private PlayerCharacterRepository $playerCharacterRepository,
        private NotificationEngine        $notificationEngine,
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

        if ($playerId = $this->getPlayerId($defense->getDefender())) {
            $this->notificationEngine->danger($playerId, '<span class="fas fa-shield"></span> You have received ' . Math::getStatViewValue($attackResult->getDamage()->getValue()) . ' damage');
        }

        return $attackResult;
    }

    public function afterAttack(AttackResult $attackResult): void
    {
        parent::afterAttack($attackResult);

        if (!$playerId = $this->getPlayerId($attackResult->getAttack()->getAttacker())) {
            return;
        }

        $this->notificationEngine->success($playerId, '<span class="fas fa-sword"></span> You have inflicted ' . Math::getStatViewValue($attackResult->getDamage()->getValue()) . ' damage');

        if ($attackResult->isDefeated() && $render = $attackResult->getDefense()->getDefender()->getComponent(RenderComponent::class)) {
            $this->notificationEngine->success($playerId, '<span class="fas fa-swords"></span> You have defeated ' . $render->getName());
        }
    }

    private function getPlayerId(GameObjectInterface $gameObject): ?string
    {
        return $this->playerCharacterRepository->findOneBy(['gameObject' => $gameObject])?->getId();
    }
}
