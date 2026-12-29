<?php

namespace App\Engine\Item;

use App\Engine\Math;
use App\Entity\Data\Player;
use App\GameElement\Healing\Component\HealingComponent;
use App\GameElement\Healing\Engine\HealingEngine;
use App\GameElement\Item\Exception\ItemQuantityNotAvailableException;
use App\GameElement\Item\Interaction\EatInteraction;
use App\GameElement\Item\ItemBagEngine;
use App\GameElement\Notification\Engine\NotificationEngine;
use App\GameElement\Notification\Exception\UserNotificationException;
use App\Repository\Data\PlayerCharacterRepository;
use PennyPHP\Core\Engine\GameObjectEngine;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * The player eats one unit of the item (in its bag): it is consumed first, so nothing happens if it is not available,
 * then its HealingComponent (if any) is applied to the player.
 * Lives in the app layer (not in GameElement\Item) because it works on the Player entity and combines several
 * elements (Item, Healing, Notification).
 */
#[AsMessageHandler]
readonly class EatInteractionHandler
{
    public function __construct(
        private GameObjectEngine          $gameObjectEngine,
        private ItemBagEngine             $itemBagEngine,
        private HealingEngine             $healingEngine,
        private NotificationEngine        $notificationEngine,
        private PlayerCharacterRepository $playerCharacterRepository,
    )
    {
    }

    public function __invoke(EatInteraction $interaction): void
    {
        /** @var Player $player */
        $player = $this->gameObjectEngine->get($interaction->getViewerId())->getComponent(Player::class);
        $item = $this->gameObjectEngine->get($interaction->getObjectId());

        // read before consuming: the item may be removed
        $healing = $item->getComponent(HealingComponent::class);
        try {
            $this->itemBagEngine->consume($item);
        } catch (ItemQuantityNotAvailableException $e) {
            throw new UserNotificationException($player->getId(), $e->getMessage(), $e);
        }

        if ($healing instanceof HealingComponent) {
            $this->healingEngine->heal($player->getGameObject(), $healing);
            if ($healing->getAmount() > 0.0) {
                $this->notificationEngine->success(
                    $player->getId(),
                    sprintf('+%s health restored.', Math::getStatViewValue($healing->getAmount()))
                );
            } else {
                $this->notificationEngine->danger(
                    $player->getId(),
                    sprintf('%s health lost.', Math::getStatViewValue(abs($healing->getAmount())))
                );
            }
        }
        $this->playerCharacterRepository->save($player);
    }
}
