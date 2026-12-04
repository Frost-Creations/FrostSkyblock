<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
 *  Copyright (c) 2026-2027 FrostNetwork
 *  Created by FrostTeam.
 *
 *  This file is part of FrostCoreV2 and is protected by copyright law.
 *  Unauthorized reproduction, distribution, or modification of this file
 *  or any part of FrostNetwork software is strictly prohibited and may result
 *  in severe civil and criminal penalties.
 *
 *  By using this software, you agree to the terms and conditions outlined in the EULA.
 *  If you do not agree to these terms, you must not use this software.
 */

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Interface\Grid;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\MetaWildcardRecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\crafting\ShapelessRecipe;
use pocketmine\crafting\TagWildcardRecipeIngredient;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;

class CraftingAPI extends BaseAPI
{
    private static array $customRecipeArray = [];
    private static array $customRecipes = [];
    private static array $recipeArray = [];

    public static function registerRecipes(): void
    {
        // $recipe = Main::getInstance()->getDatabase()->get("recipes") ?? json_encode([]);
        // $recipes = json_decode($recipe, true);

        $recipeFile = self::getDataFolder().'recipe.json';

        if (!is_file($recipeFile)) {
            file_put_contents($recipeFile, json_encode([]));
        }

        $recipe = file_get_contents($recipeFile);
        $recipes = json_decode($recipe, true);

        $craftingManager = self::getServer()->getCraftingManager();

        foreach ($recipes as $key) {
            self::$customRecipeArray[] = $key;

            $array_a = [];
            $array_b = Utils::decodeContentsToB64($key['grid']);

            for ($i = 0; $i <= 8; ++$i) {
                if (!array_key_exists($i, $array_b)) {
                    continue;
                }

                $array_a[$i] = $array_b[$i];
            }

            self::$customRecipes[] = ['grid' => $array_a, 'output' => Utils::decodeSingleItemFromB64($key['result'])];
        }

        $recipes = array_merge($craftingManager->getShapelessRecipes(), $craftingManager->getShapedRecipes());

        foreach ($craftingManager->getShapedRecipes() as $group) {
            foreach ($group as $recipe) {
                self::$recipeArray[] = $recipe;
            }
        }

        foreach ($craftingManager->getShapelessRecipes() as $group) {
            foreach ($group as $recipe) {
                self::$recipeArray[] = $recipe;
            }
        }
    }

    public static function getCustomRecipeByName(string $recipeName): ?array
    {
        $array = [];
        foreach (self::$customRecipeArray as $recipe) {
            if ($recipe['name'] === $recipeName) {
                $array = Utils::decodeContentsToB64($recipe['grid']);
                $array['result'] = Utils::decodeSingleItemFromB64($recipe['result']);
            }
        }

        return $array;
    }

    public static function addMinionRecipe($recipeName, $middle, $around, $result): void
    {
        $array = [];
        for ($i = 0; $i <= 8; ++$i) {
            $array[] = $around;
        }

        $array[4] = $middle;

        $recipeArray = [];
        $recipeArray['name'] = $recipeName;
        $recipeArray['grid'] = Utils::encodeContentsToB64($array);
        $recipeArray['result'] = Utils::encodeSingleItemToB64($result);

        self::addCustomRecipe($recipeArray);
    }

    public static function removeCustomRecipeByName(string $recipeName): void
    {
        $array = [];
        foreach (self::$customRecipeArray as $recipe) {
            if ($recipe['name'] === $recipeName) {
                continue;
            }
            $array[] = $recipe;
        }

        self::$customRecipeArray = $array;
    }

    public static function addCustomRecipe(array $recipe): void
    {
        self::$customRecipeArray[] = $recipe;
    }

    public static function getCraftableRecipeIngredient(array $recipes, FrostPlayer $frostPlayer): array
    {
        $array = [];
        foreach ($recipes as $recipe) {
            if ($recipe instanceof ShapedRecipe || $recipe instanceof ShapelessRecipe) {
                $ingredients = $recipe->getIngredientList();
                foreach ($ingredients as $ingredient) {
                    $item = self::getRecipeIngredient($ingredient);

                    if (null === $item) {
                        $array = [];

                        break;
                    }

                    $array[] = $item;
                }
            } else {
                $array = $recipe['grid'];
            }

            if ([] !== $array && self::playerHasIngredients($frostPlayer->getInventory(), $array)) {
                break;
            }

            $array = [];
        }

        return $array;
    }

    public static function removeItemsFromCraftingGrid(array $recipes, Inventory $inv, array $craftingGrid): void
    {
        $recipe = $recipes[0];
        if ($recipe instanceof ShapedRecipe || $recipe instanceof ShapelessRecipe) {
            foreach ($craftingGrid as $i => $slot) {
                $item = $inv->getItem($slot);
                $item->setCount($item->getCount() - 1);
                $inv->setItem($slot, $item);
            }
        } else {
            $array = $recipe['grid'];
            foreach ($array as $i => $gridItem) {
                $item = $inv->getItem($craftingGrid[$i]);
                $item->setCount($item->getCount() - $gridItem->getCount());
                $inv->setItem($craftingGrid[$i], $item);
            }
        }
    }

    public static function getCraftableOutputs(FrostPlayer $frostPlayer): ?array
    {
        $array = [];
        foreach (self::$recipeArray as $recipe) {
            $ingredients = $recipe->getIngredientList();
            $canCraft = true;
            $ingredientsList = [];

            foreach ($ingredients as $ingredient) {
                $item = self::getRecipeIngredient($ingredient);

                if (is_null($item)) {
                    $canCraft = false;

                    break;
                }

                $ingredientsList[] = $item;
            }

            if ($canCraft && self::playerHasIngredients($frostPlayer->getInventory(), $ingredientsList)) {
                $output = $recipe->getResults()[0];
                $array['vanilla'][] = $output;
            }
        }

        foreach (self::$customRecipes as $recipe) {
            if (self::playerHasIngredients($frostPlayer->getInventory(), $recipe['grid'])) {
                $output = $recipe['output'];
                $array['custom'][] = $output;
            }
        }

        return $array;
    }

    public static function getRecipesByOutput(Item $output): ?array
    {
        $array = [];
        foreach (self::$recipeArray as $recipe) {
            if ($recipe->getResults()[0]->getStateId() === $output->getStateId()) {
                $array[] = $recipe;
            }
        }

        foreach (self::$customRecipes as $recipe) {
            if ($recipe['output']->getStateId() === $output->getStateId()) {
                $array[] = $recipe;

                break;
            }
        }

        return $array;
    }

    public static function getRecipeOutput(array $items): array
    {
        $grid = new Grid();
        for ($i = 0; $i < 9; ++$i) {
            $grid->setItem($i, $items[$i]);
        }

        $output['custom'] = VanillaBlocks::AIR()->asItem();
        $output['vanilla'] = VanillaBlocks::AIR()->asItem();

        foreach (self::$recipeArray as $recipe) {
            if ($recipe->matchesCraftingGrid($grid)) {
                $output['vanilla'] = $recipe->getResults()[0];

                break;
            }
        }

        if ($output['vanilla']->isNull()) {
            foreach (self::$customRecipes as $recipe) {
                if (self::matchCustomRecipe($recipe['grid'], $items)) {
                    $output['custom'] = $recipe['output'];

                    break;
                }
            }
        }

        return $output;
    }

    public static function playerHasIngredients(Inventory $inv, array $ingredients): bool
    {
        $required = [];

        foreach ($ingredients as $ingredient) {
            if (null === $ingredient) {
                continue;
            }

            $key = $ingredient->getTypeId();
            $required[$key] = ($required[$key] ?? 0) + $ingredient->getCount();
        }

        foreach ($required as $typeId => $countNeeded) {
            $total = 0;

            foreach ($inv->getContents() as $item) {
                if ($item->getTypeId() === $typeId) {
                    $total += $item->getCount();
                }
            }

            if ($total < $countNeeded) {
                return false;
            }
        }

        return true;
    }

    public static function matchCustomRecipe(array $gridItems, array $recipeItems): bool
    {
        for ($i = 0; $i < 9; ++$i) {
            if (array_key_exists($i, $gridItems)) {
                if ($gridItems[$i]->getStateId() != $recipeItems[$i]->getStateId() || $gridItems[$i]->getName() !== $recipeItems[$i]->getName() || $recipeItems[$i]->getCount() < $gridItems[$i]->getCount()) {
                    return false;
                }
            } else {
                if (VanillaBlocks::AIR()->asItem()->getStateId() != $recipeItems[$i]->getStateId()) {
                    return false;
                }
            }
        }

        return true;
    }

    public static function getRecipeIngredient($ingredient): ?Item
    {
        $item = null;

        if ($ingredient instanceof ExactRecipeIngredient) {
            $item = $ingredient->getItem();
        } elseif ($ingredient instanceof MetaWildcardRecipeIngredient) {
            $itemId = str_replace('minecraft:', '', $ingredient->getItemId());
            $item = StringToItemParser::getInstance()->parse($itemId);
        } elseif ($ingredient instanceof TagWildcardRecipeIngredient) {
            $itemId = str_replace('minecraft:', '', $ingredient->getTagName());
            $item = StringToItemParser::getInstance()->parse($ingredient->getTagName());
        }

        return $item;
    }

    public static function saveRecipesInDatabase(): void
    {
        // Main::getInstance()->getDatabase()->set("recipes", json_encode(self::$customRecipeArray));

        $recipeFile = self::getDataFolder().'recipe.json';
        file_put_contents($recipeFile, json_encode(self::$customRecipeArray));
    }
}
