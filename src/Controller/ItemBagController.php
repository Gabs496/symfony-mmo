<?php

namespace App\Controller;

use App\Entity\Data\Player;
use App\GameElement\Equipment\EquipmentEngine;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Turbo\TurboBundle;

#[Route('/item-bag')]
class ItemBagController extends AbstractController
{
    public function __construct(
        private readonly EquipmentEngine         $equipmentEngine,
    )
    {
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
