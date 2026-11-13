<?php

namespace App\Engine\Player;

use App\Engine\Math;
use App\Entity\Data\Player;
use App\GameElement\Character\Component\CharacterComponent;
use App\GameElement\Character\Engine\HealthEngine;
use App\GameElement\Combat\Engine\CombatManagerInterface;
use App\GameElement\Combat\Engine\CombatStatEngine;
use App\GameElement\Combat\Engine\CombatSystemInterface;
use App\GameElement\Combat\Phase\Attack;
use App\GameElement\Combat\Phase\AttackResult;
use App\GameElement\Combat\Phase\Defense;
use App\GameElement\Combat\StatCollection;
use App\GameElement\Notification\Engine\NotificationEngine;
use App\GameElement\Render\Component\RenderComponent;
use App\Repository\Data\PlayerCharacterRepository;
use PennyPHP\Core\Entity\GameObject;
use PennyPHP\Core\GameObjectInterface;
use PennyPHP\Core\Repository\GameObjectRepository;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

readonly class PlayerCombatManager implements CombatManagerInterface
{
    public const string ID = 'player_combat_manager';

    public function __construct(
        private PlayerCharacterRepository $playerCharacterRepository,
        private NotificationEngine        $notificationEngine,
        private HealthEngine              $healthEngine,
        private CombatSystemInterface     $combatSystem,
        private GameObjectRepository      $gameObjectRepository,
        private CombatStatEngine          $combatStatEngine,
    )
    {
    }

    public static function getId(): string
    {
        return self::ID;
    }

    public function generateAttack(GameObjectInterface $attacker, GameObjectInterface $defender): Attack
    {
        $statCollection = $this->getAttackStats($attacker);
        return new Attack($attacker, $statCollection);
    }

    public function generateDefense(Attack $attack, GameObjectInterface $defender): Defense
    {
        // base + equipment (and any other CombatStatProviderInterface)
        return new Defense($defender, $this->combatStatEngine->getDefensiveStats($defender));
    }

    public function defend(Attack $attack, Defense $defense): AttackResult
    {
        $damage = $this->combatSystem->calculateDamage($attack, $defense);

        /** @var GameObject $defender */
        $defender = $defense->getDefender();
        $this->healthEngine->decreaseCurrentHealth($defender, $damage->getValue());
        $this->gameObjectRepository->save($defender);

        $player = $this->playerCharacterRepository->findOneBy(['gameObject' => $defense->getDefender()]);
        $this->notificationEngine->danger($player->getId(), '<span class="fas fa-shield"></span> You have received ' . Math::getStatViewValue($damage->getValue()) . ' damage');

        return new AttackResult($attack, $defense, $damage, !$defender->getComponent(CharacterComponent::class)->isAlive());
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function afterAttack(AttackResult $attackResult): void
    {
        /** @var Player $player */
        $player = $this->playerCharacterRepository->findOneBy(['gameObject' => $attackResult->getAttack()->getAttacker()]);
        $this->notificationEngine->success($player->getId(), '<span class="fas fa-sword"></span> You have inflicted ' . Math::getStatViewValue($attackResult->getDamage()->getValue()) . ' damage');

        $defender = $attackResult->getDefense()->getDefender();

        if ($attackResult->isDefeated()) {
            if ($render = $defender->getComponent(RenderComponent::class)) {
                $this->notificationEngine->success($player->getId(), '<span class="fas fa-swords"></span> You have defeated ' . $render->getName());
            }
        }
    }

    public function afterDefense(AttackResult $defenseResult): void
    {
    }

    private function getAttackStats(GameObjectInterface $gameObject): StatCollection
    {
        // base + equipment (and any other CombatStatProviderInterface), then the random bonus
        $statCollection = $this->combatStatEngine->getOffensiveStats($gameObject);
        $this->calculateBonusAttack($statCollection);
        return $statCollection;
    }

    private function calculateBonusAttack(StatCollection $statCollection): void
    {
        foreach ($statCollection->getStats() as $stat) {
            $statCollection->increase($stat::class, $this->combatSystem::getBonusAttack($stat->getValue()));

        }
    }
}
