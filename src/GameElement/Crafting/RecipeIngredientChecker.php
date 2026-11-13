<?php

namespace App\GameElement\Crafting;

class RecipeIngredientChecker
{
    /** @var array<string, int> quantity required per prototype type */
    private array $required = [];

    public function __construct(
        AbstractItemRecipe     $recipe,
        /** @var array<CraftingIngredient> */
        private readonly array $ingredients,
    )
    {
        foreach ($recipe->getIngredients() as $ingredient) {
            $type = $ingredient->getPrototype()::getType();
            $this->required[$type] = ($this->required[$type] ?? 0) + $ingredient->getQuantity();
        }
    }

    public function match(): bool
    {
        foreach ($this->required as $type => $quantity) {
            foreach ($this->ingredients as $ingredient) {
                if ($ingredient->getGameObject()->isInstanceOf($type)) {
                    $quantity -= $ingredient->getQuantity();
                }
            }

            if ($quantity > 0) {
                return false;
            }
        }

        return true;
    }
}
