<?php

namespace App\Controller;

use App\Engine\Player\PlayerItemEngine;
use App\Entity\Data\Player;
use App\GameElement\Crafting\CraftingIngredient;
use App\GameElement\Crafting\Engine\CraftingEngine;
use App\GameElement\Crafting\Engine\RecipeBook;
use App\GameElement\Crafting\Exception\IngredientNotAvailableException;
use App\GameElement\Interaction\Engine\InteractionEngine;
use App\GameElement\Item\Exception\ItemQuantityNotAvailableException;
use App\GameElement\Map\Interaction\MapFieldInteractionContext;
use App\GameElement\Map\Interaction\MapInteractionContext;
use App\GameElement\Notification\Exception\UserNotificationException;
use PennyPHP\Core\Engine\GameObjectEngine;
use PennyPHP\Core\Entity\GameObject;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Turbo\TurboBundle;

#[Route('/map')]
class MapController extends AbstractController
{
    public function __construct(
        private readonly CraftingEngine  $craftingEngine,
        private readonly PlayerItemEngine $playerItemEngine,
        private readonly RecipeBook $recipeBook,
        private readonly InteractionEngine $interactionEngine,
        private readonly MapFieldInteractionContext $mapFieldContext,
        private readonly MapInteractionContext $mapContext,
        private readonly GameObjectEngine $gameObjectEngine,
    )
    {

    }

    /** Interactions of a map object for the logged player (loaded lazily by objects rendered in broadcast streams) */
    #[Route('/object/{id}/interactions', name: 'app_map_object_interactions')]
    #[IsGranted('ROLE_USER')]
    public function objectInteractions(GameObject $object): Response
    {
        /** @var Player $player */
        $player = $this->getUser();

        return $this->render('parts/map_object_interactions.html.twig', [
            'id' => $object->getId(),
            'interactions' => $this->interactionEngine->getInteractions($object, $player->getGameObject(), $this->mapFieldContext),
        ]);
    }

    #[Route('/', name: 'app_map')]
    #[IsGranted('ROLE_USER')]
    public function home(): Response
    {
        /** @var Player $user */
        $user = $this->getUser();

        return $this->render('map/home.html.twig', [
            'player' => $user,
            'recipes' => $this->recipeBook->getRecipes(),
            // actions on the whole map (e.g. scouting it)
            'mapInteractions' => $user->getMap() === null ? [] : $this->interactionEngine->getInteractions(
                $this->gameObjectEngine->get($user->getMap()),
                $user->getGameObject(),
                $this->mapContext,
            ),
        ]);
    }

    #[Route('/craft/{id}', name: 'app_map_craft')]
    #[IsGranted('ROLE_USER')]
    public function startCraftingRecipe(string $id, Request $request): Response
    {
        /** @var Player $user */
        $user = $this->getUser();
        $recipe = $this->recipeBook->getRecipe($id);

        /** @var array<CraftingIngredient> $ingredients */
        $ingredients = [];
        try {
            foreach ($recipe->getIngredients() as $ingredient) {
                $itemTakeEvents = $this->playerItemEngine->takeFromBackpack($user->getGameObject(), $ingredient->getPrototype()::getType(), $ingredient->getQuantity());
                foreach ($itemTakeEvents as $itemTake) {
                    $ingredients[] = new CraftingIngredient($itemTake->getItem(), $itemTake->getQuantity());
                }
            }
        } catch (ItemQuantityNotAvailableException $event) {
            throw new UserNotificationException($user->getId(), 'Recipe ingredients not availables', previous: $event);
        }

        try {
            $this->craftingEngine->startCrafting($user->getGameObject(), $id, $ingredients);
        } catch (IngredientNotAvailableException $event) {
            throw new UserNotificationException($user->getId(), $event->getMessage());
        }

        if ($request->headers->get('Turbo-Frame')) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
            return new Response();
        }
        return $this->redirectToRoute('app_map');
    }
}
