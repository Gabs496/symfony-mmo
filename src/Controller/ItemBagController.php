<?php

namespace App\Controller;

use App\Engine\Item\ItemActionEngine;
use App\Entity\Data\Player;
use App\GameElement\Equipment\Component\EquipmentComponent;
use App\GameElement\Equipment\EquipmentEngine;
use App\GameElement\Interaction\Engine\InteractionEngine;
use App\GameElement\Item\Interaction\ItemBagInteractionContext;
use Doctrine\ORM\EntityManagerInterface;
use LogicException;
use PennyPHP\Core\Entity\GameObject;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Turbo\TurboBundle;

#[Route('/item-bag')]
class ItemBagController extends AbstractController
{
    public function __construct(
        private readonly ItemActionEngine        $itemActionEngine,
        private readonly EquipmentEngine         $equipmentEngine,
        private readonly EntityManagerInterface  $entityManager,
        private readonly InteractionEngine       $interactionEngine,
    )
    {
    }

    /** The action can be executed only if it is offered to the player (e.g. the item is in their own bag) */
    private function denyAccessUnlessAvailable(GameObject $item, string $actionId): void
    {
        /** @var Player $player */
        $player = $this->getUser();
        if (!$this->interactionEngine->isAvailable($item, $player->getGameObject(), new ItemBagInteractionContext(), $actionId)) {
            throw $this->createAccessDeniedException(sprintf('Action "%s" not available on item "%s"', $actionId, $item->getId()));
        }
    }

    #[Route('/item/drop/{id}', name: 'app_item_drop')]
    public function drop(GameObject $item, Request $request): Response
    {
        $this->denyAccessUnlessAvailable($item, 'app_item_drop');

        //TODO: move to a service or a message handler
        $this->entityManager->remove($item);
        $this->entityManager->flush();

        if ($request->headers->get('Turbo-Frame')) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
            return new Response();
        }
        return $this->redirectToRoute('app_map');
    }

    #[Route('/item/eat/{id}', name: 'app_item_eat')]
    public function eat(GameObject $item, Request $request): Response
    {
        $this->denyAccessUnlessAvailable($item, 'app_item_eat');
        /** @var Player $player */
        $player = $this->getUser();
        $this->itemActionEngine->eat($player, $item);

        if ($request->headers->get('Turbo-Frame')) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
            return new Response();
        }
        return $this->redirectToRoute('app_map');
    }

    #[Route('/item/equip/{id}', name: 'app_item_equip')]
    public function equip(GameObject $item, Request $request): Response
    {
        $this->denyAccessUnlessAvailable($item, 'app_item_equip');
        /** @var Player $player */
        $player = $this->getUser();
        $equipmentComponent = $item->getComponent(EquipmentComponent::class);
        if (!$equipmentComponent) {
            throw new LogicException('Invalid item type for equip action');
        }
        $this->equipmentEngine->equip($item, $player->getGameObject(), $equipmentComponent->getTargetSlot());

        if ($request->headers->get('Turbo-Frame')) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
            return new Response();
        }
        return $this->redirectToRoute('app_map');
    }

    #[Route('/item/unequip/{slot}', name: 'app_item_unequip')]
    public function unequip(string $slot, Request $request): Response
    {
        // acts only on the equipment of the logged player itself
        /** @var Player $player */
        $player = $this->getUser();
        $this->equipmentEngine->unequip($player->getGameObject(), $slot);

        if ($request->headers->get('Turbo-Frame')) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
            return new Response();
        }
        return $this->redirectToRoute('app_map');
    }
}
