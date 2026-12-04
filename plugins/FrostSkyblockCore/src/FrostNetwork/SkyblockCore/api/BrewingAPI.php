<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\PotionTypeRecipe;
use pocketmine\item\Item;
use pocketmine\nbt\tag\StringTag;
use pocketmine\utils\TextFormat;

class BrewingAPI extends BaseAPI
{
    private static array $customRecipes = [];

    public static function registerRecipes(): void
    {
        $file = self::getDataFolder() . 'brewing_recipes.json';

        if (!is_file($file)) {
            file_put_contents($file, json_encode([]));
        }

        $content = file_get_contents($file);
        self::$customRecipes = json_decode($content, true) ?: [];

        foreach (self::$customRecipes as $recipe) {
            self::registerRecipeToCraftingManager($recipe);
        }
    }

    public static function saveRecipes(): void
    {
        $file = self::getDataFolder() . 'brewing_recipes.json';
        file_put_contents($file, json_encode(array_values(self::$customRecipes), JSON_PRETTY_PRINT));
    }

    public static function addBrewingRecipe(array $recipe): void
    {
        self::$customRecipes[] = $recipe;
        self::saveRecipes();
        self::registerRecipeToCraftingManager($recipe);
    }

    private static function registerRecipeToCraftingManager(array $recipe): void
    {
        if (!isset($recipe['ingredient'], $recipe['input_potion'], $recipe['result_potion'])) {
            return;
        }

        $ingredient = Utils::decodeSingleItemFromB64($recipe['ingredient']);
        $inputPotion = Utils::decodeSingleItemFromB64($recipe['input_potion']);
        $resultPotion = Utils::decodeSingleItemFromB64($recipe['result_potion']);

        $potionTypeRecipe = new PotionTypeRecipe(
            new ExactRecipeIngredient($inputPotion),
            new ExactRecipeIngredient($ingredient),
            $resultPotion
        );

        self::getServer()->getCraftingManager()->registerPotionTypeRecipe($potionTypeRecipe);
    }

    public static function removeBrewingRecipeByName(string $recipeName): void
    {
        $filtered = [];
        foreach (self::$customRecipes as $recipe) {
            if (isset($recipe['name']) && $recipe['name'] === $recipeName) {
                continue;
            }
            $filtered[] = $recipe;
        }

        self::$customRecipes = $filtered;
        self::saveRecipes();
    }

    public static function getBrewingRecipeByName(string $recipeName): ?array
    {
        if (empty(self::$customRecipes)) {
            self::registerRecipes();
        }

        foreach (self::$customRecipes as $recipe) {
            if (isset($recipe['name']) && strcasecmp($recipe['name'], $recipeName) === 0) {
                $decoded = $recipe;
                if (isset($recipe['ingredient'])) {
                    $decoded['ingredient_item'] = Utils::decodeSingleItemFromB64($recipe['ingredient']);
                }
                if (isset($recipe['input_potion'])) {
                    $decoded['input_potion_item'] = Utils::decodeSingleItemFromB64($recipe['input_potion']);
                }
                if (isset($recipe['result_potion'])) {
                    $decoded['result_potion_item'] = Utils::decodeSingleItemFromB64($recipe['result_potion']);
                }
                return $decoded;
            }
        }

        return null;
    }

    public static function matchRecipe(Item $ingredient, Item $inputPotion): ?Item
    {
        if ($ingredient->isNull() || $inputPotion->isNull()) {
            return null;
        }

        foreach (self::$customRecipes as $recipe) {
            if (!isset($recipe['ingredient'], $recipe['input_potion'], $recipe['result_potion'])) {
                continue;
            }

            $reqIngredient = Utils::decodeSingleItemFromB64($recipe['ingredient']);
            $reqPotion = Utils::decodeSingleItemFromB64($recipe['input_potion']);

            if (self::isItemMatch($reqIngredient, $ingredient) && self::isItemMatch($reqPotion, $inputPotion)) {
                return Utils::decodeSingleItemFromB64($recipe['result_potion']);
            }
        }

        return null;
    }

    public static function matchRecipeDetails(Item $ingredient, Item $inputPotion): ?array
    {
        if ($ingredient->isNull() || $inputPotion->isNull()) {
            return null;
        }

        foreach (self::$customRecipes as $recipe) {
            if (!isset($recipe['ingredient'], $recipe['input_potion'], $recipe['result_potion'])) {
                continue;
            }

            $reqIngredient = Utils::decodeSingleItemFromB64($recipe['ingredient']);
            $reqPotion = Utils::decodeSingleItemFromB64($recipe['input_potion']);

            if (self::isItemMatch($reqIngredient, $ingredient) && self::isItemMatch($reqPotion, $inputPotion)) {
                return $recipe;
            }
        }

        return null;
    }

    public static function getAllRecipes(): array
    {
        return self::$customRecipes;
    }

    private static function isItemMatch(Item $required, Item $provided): bool
    {
        $reqVanilla = str_replace('_', ' ', strtolower(TextFormat::clean($required->getVanillaName())));
        $provVanilla = str_replace('_', ' ', strtolower(TextFormat::clean($provided->getVanillaName())));

        if ($reqVanilla !== $provVanilla && $required->getTypeId() !== $provided->getTypeId()) {
            return false;
        }

        $reqIsEnchanted = $required->getNamedTag()->getTag('enchanteditem') !== null || str_contains(strtolower(TextFormat::clean($required->getCustomName())), 'enchanted');
        $provIsEnchanted = $provided->getNamedTag()->getTag('enchanteditem') !== null || str_contains(strtolower(TextFormat::clean($provided->getCustomName())), 'enchanted');

        if ($reqIsEnchanted !== $provIsEnchanted) {
            return false;
        }

        if ($required->hasCustomName()) {
            $reqName = strtolower(TextFormat::clean($required->getCustomName()));
            $provName = strtolower(TextFormat::clean($provided->getCustomName()));
            if ($reqName !== $provName) {
                return false;
            }
        }

        $reqNbt = $required->getNamedTag();
        $provNbt = $provided->getNamedTag();

        if ($reqNbt->count() > 0) {
            foreach ($reqNbt as $key => $tag) {
                if (in_array($key, ['customies', 'display', 'ench', 'PMMFDataVersion'], true)) {
                    continue;
                }

                $provTag = $provNbt->getTag($key);
                if ($provTag === null) {
                    return false;
                }

                if ($tag instanceof StringTag && $provTag instanceof StringTag) {
                    if (strtolower(TextFormat::clean($tag->getValue())) !== strtolower(TextFormat::clean($provTag->getValue()))) {
                        return false;
                    }
                } elseif (!$provTag->equals($tag)) {
                    return false;
                }
            }
        }

        return true;
    }
}
