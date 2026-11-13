<?php

namespace App\GameElement\Crafting\Activity;

use App\GameElement\Activity\AbstractActivity;
use PennyPHP\Core\GameObjectInterface;

/** Serialized into the activity queue: keeps only the recipe id (recipes are services), resolve it with RecipeBook */
class RecipeCraftingActivity extends AbstractActivity
{
    public function __construct(
        GameObjectInterface      $subject,
        private readonly string $recipeId,
    )
    {
        parent::__construct($subject);
    }

    public function getRecipeId(): string
    {
        return $this->recipeId;
    }
}
