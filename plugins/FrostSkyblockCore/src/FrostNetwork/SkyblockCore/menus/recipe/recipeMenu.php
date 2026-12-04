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

namespace FrostNetwork\SkyblockCore\menus\recipe;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BrewingAPI;
use FrostNetwork\SkyblockCore\api\CraftingAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\menus\crafting\ViewBrewRecipe;
use FrostNetwork\SkyblockCore\menus\crafting\ViewRecipe;
use FrostNetwork\SkyblockCore\menus\items\SkyblockMenu;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class recipeMenu
{
    public static function viewRecipeMenu(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::miningRecipeMenu($player);

                    break;

                case 1:
                    // TODO: Farming
                    break;

                case 2:
                    // TODO: Foraging
                    break;

                case 3:
                    // TODO: Combat
                    break;

                case 4:
                    // TODO: Fishing
                    break;

                case 5:
                    SkyblockMenu::send($player);

                    break;
            }
        });
        $form->setTitle('§l§o§n§g§rRecipes');
        $form->setContent('§7Select the type of recipes:');
        $form->addButton('Mining', 'textures/items/iron_pickaxe');
        $form->addButton('Farming', 'textures/items/iron_hoe');
        $form->addButton('Foraging', 'textures/items/iron_axe');
        $form->addButton('Combat', 'textures/items/iron_sword');
        $form->addButton('Fishing', 'textures/items/fishing_rod_cast');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function miningRecipeMenu(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::cobblestoneRecipeMenu($player);

                    break;

                case 1:
                    self::redstoneRecipeMenu($player);

                    break;

                case 2:
                    self::coalRecipeMenu($player);

                    break;

                case 3:
                    self::goldRecipeMenu($player);

                    break;

                case 4:
                    self::ironRecipeMenu($player);

                    break;

                case 5:
                    self::diamondRecipeMenu($player);

                    break;

                case 6:
                    self::viewRecipeMenu($player);

                    break;
            }
        });
        $form->setTitle('§l§o§n§g§rMining Recipes');
        $form->setContent('§7Select the collection type which recipes you want:');
        $form->addButton('Cobblestone', 'textures/blocks/cobblestone');
        $form->addButton('Redstone', 'textures/items/redstone_dust');
        $form->addButton('Coal', 'textures/items/coal');
        $form->addButton('Gold Ingot', 'textures/items/gold_ingot');
        $form->addButton('Iron Ingot', 'textures/items/iron_ingot');
        $form->addButton('Diamond', 'textures/items/diamond');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function diamondRecipeMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::minionRecipeMenu($player, VanillaBlocks::DIAMOND_ORE()->getName(), $unlock, 'diamond');

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName('hardened_diamond_helmet');
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName('hardened_diamond_chestplate');
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName('hardened_diamond_leggings');
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    $recipe = CraftingAPI::getCustomRecipeByName('hardened_diamond_boots');
                    new ViewRecipe($player, $recipe);

                    break;

                case 5:
                    self::perfectArmorCategoryMenu($player);

                    break;

                case 6:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_diamond');
                    new ViewRecipe($player, $recipe);

                    break;

                case 7:
                    $recipe = CraftingAPI::getCustomRecipeByName('diamond_spreading');
                    new ViewRecipe($player, $recipe);

                    break;

                case 8:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_diamond_block');
                    new ViewRecipe($player, $recipe);

                    break;

                case 9:
                    self::miningRecipeMenu($player);

                    break;
            }
        });

        $isUnlocked = fn(?Item $item, string $name) => in_array($name, $unlock, true) || (null !== $item && in_array($item->getVanillaName(), $unlock, true));

        $tagHardenedHelmet = $isUnlocked(API::getItem(CustomItemIds::HARDENED_DIAMOND_HELMET), 'hardened_diamond_helmet') ? '§aUnlocked' : '§clocked';
        $tagHardenedChest = $isUnlocked(API::getItem(CustomItemIds::HARDENED_DIAMOND_CHESTPLATE), 'hardened_diamond_chestplate') ? '§aUnlocked' : '§clocked';
        $tagHardenedLegs = $isUnlocked(API::getItem(CustomItemIds::HARDENED_DIAMOND_LEGGINGS), 'hardened_diamond_leggings') ? '§aUnlocked' : '§clocked';
        $tagHardenedBoots = $isUnlocked(API::getItem(CustomItemIds::HARDENED_DIAMOND_BOOTS), 'hardened_diamond_boots') ? '§aUnlocked' : '§clocked';
        $tagDiamond = $isUnlocked(EnchantedItem::get(VanillaItems::DIAMOND()), 'ench_diamond') ? '§aUnlocked' : '§clocked';
        $tagSpreading = $isUnlocked(API::getItem(CustomItemIds::DIAMONDSPREADING), 'diamond_spreading') ? '§aUnlocked' : '§clocked';
        $tagDiamondBlock = $isUnlocked(EnchantedItem::get(VanillaBlocks::DIAMOND()->asItem()), 'ench_diamond_block') ? '§aUnlocked' : '§clocked';

        $form->setTitle('§l§o§n§g§rDiamond Recipes');
        $form->addButton('Diamond Minion', 'textures/items/minion/diamond/diamond_1');
        $form->addButton("Hardened Diamond Helmet\n{$tagHardenedHelmet}", 'textures/items/diamond_helmet');
        $form->addButton("Hardened Diamond Chestplate\n{$tagHardenedChest}", 'textures/items/diamond_chestplate');
        $form->addButton("Hardened Diamond Leggings\n{$tagHardenedLegs}", 'textures/items/diamond_leggings');
        $form->addButton("Hardened Diamond Boots\n{$tagHardenedBoots}", 'textures/items/diamond_boots');
        $form->addButton('Perfect Armor', 'textures/items/diamond_chestplate');
        $form->addButton("Enchanted Diamond\n{$tagDiamond}", 'textures/items/diamond');
        $form->addButton("Diamond Spreading\n{$tagSpreading}", 'textures/items/items/diamond_spreading');
        $form->addButton("Enchanted Diamond Block\n{$tagDiamondBlock}", 'textures/blocks/diamond_block');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function perfectArmorCategoryMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            if ($data === 13) {
                self::diamondRecipeMenu($player);

                return;
            }

            $tier = $data + 1;
            self::perfectArmorPiecesMenu($player, $tier, $unlock);
        });

        $form->setTitle('§l§o§n§g§rPerfect Armor Tiers');
        for ($tier = 1; $tier <= 13; ++$tier) {
            $roman = Utils::roman($tier);
            $form->addButton("Tier {$roman}", 'textures/items/diamond_chestplate');
        }
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function perfectArmorPiecesMenu(FrostPlayer $player, int $tier, array $unlock): void
    {
        $roman = Utils::roman($tier);
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($tier): void {
            if (null === $data) {
                return;
            }

            if ($data === 4) {
                self::perfectArmorCategoryMenu($player);

                return;
            }

            $pieces = ['helmet', 'chestplate', 'leggings', 'boots'];
            $pieceType = $pieces[$data] ?? 'helmet';
            $recipe = CraftingAPI::getCustomRecipeByName("perfect_{$tier}_{$pieceType}");
            new ViewRecipe($player, $recipe);
        });

        $isUnlocked = fn(?Item $item, string $name) => in_array($name, $unlock, true) || (null !== $item && in_array($item->getVanillaName(), $unlock, true));

        $piecesData = [
            ['type' => 'helmet', 'name' => 'Perfect Helmet', 'const' => "PERFECT_{$tier}_HELMET", 'texture' => 'textures/items/diamond_helmet'],
            ['type' => 'chestplate', 'name' => 'Perfect Chestplate', 'const' => "PERFECT_{$tier}_CHESTPLATE", 'texture' => 'textures/items/diamond_chestplate'],
            ['type' => 'leggings', 'name' => 'Perfect Leggings', 'const' => "PERFECT_{$tier}_LEGGINGS", 'texture' => 'textures/items/diamond_leggings'],
            ['type' => 'boots', 'name' => 'Perfect Boots', 'const' => "PERFECT_{$tier}_BOOTS", 'texture' => 'textures/items/diamond_boots'],
        ];

        $form->setTitle("§l§o§n§g§rPerfect Armor - Tier {$roman}");
        foreach ($piecesData as $p) {
            $constantName = $p['const'];
            $customItemId = defined(CustomItemIds::class . '::' . $constantName) ? constant(CustomItemIds::class . '::' . $constantName) : null;
            $item = $customItemId !== null ? API::getItem($customItemId) : null;
            $tag = $isUnlocked($item, "perfect_{$tier}_{$p['type']}") ? '§aUnlocked' : '§clocked';

            $form->addButton("{$p['name']} - Tier {$roman}\n{$tag}", $p['texture']);
        }
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function ironRecipeMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::minionRecipeMenu($player, VanillaBlocks::IRON_ORE()->getName(), $unlock, 'iron');

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName('golem_hat');
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName('prospecting_helmet');
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName('prospecting_chestplate');
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    $recipe = CraftingAPI::getCustomRecipeByName('prospecting_leggings');
                    new ViewRecipe($player, $recipe);

                    break;

                case 5:
                    $recipe = CraftingAPI::getCustomRecipeByName('prospecting_boots');
                    new ViewRecipe($player, $recipe);

                    break;

                case 6:
                    $recipe = CraftingAPI::getCustomRecipeByName('golem_helmet');
                    new ViewRecipe($player, $recipe);

                    break;

                case 7:
                    $recipe = CraftingAPI::getCustomRecipeByName('golem_chestplate');
                    new ViewRecipe($player, $recipe);

                    break;

                case 8:
                    $recipe = CraftingAPI::getCustomRecipeByName('golem_leggings');
                    new ViewRecipe($player, $recipe);

                    break;

                case 9:
                    $recipe = CraftingAPI::getCustomRecipeByName('golem_boots');
                    new ViewRecipe($player, $recipe);

                    break;

                case 10:
                    $recipe = CraftingAPI::getCustomRecipeByName('golem_sword');
                    new ViewRecipe($player, $recipe);

                    break;

                case 11:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_iron_ingot');
                    new ViewRecipe($player, $recipe);

                    break;

                case 12:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_iron_block');
                    new ViewRecipe($player, $recipe);

                    break;

                case 13:
                    self::miningRecipeMenu($player);

                    break;
            }
        });

        $isUnlocked = fn(?Item $item, string $name) => in_array($name, $unlock, true) || (null !== $item && in_array($item->getVanillaName(), $unlock, true));

        $tagGolemHat = $isUnlocked(API::getItem(CustomItemIds::GOLEM_HAT), 'golem_hat') ? '§aUnlocked' : '§clocked';
        $tagProspectingHelmet = $isUnlocked(API::getItem(CustomItemIds::PROSPECTING_HELMET), 'prospecting_helmet') ? '§aUnlocked' : '§clocked';
        $tagProspectingChestplate = $isUnlocked(API::getItem(CustomItemIds::PROSPECTING_CHESTPLATE), 'prospecting_chestplate') ? '§aUnlocked' : '§clocked';
        $tagProspectingLeggings = $isUnlocked(API::getItem(CustomItemIds::PROSPECTING_LEGGINGS), 'prospecting_leggings') ? '§aUnlocked' : '§clocked';
        $tagProspectingBoots = $isUnlocked(API::getItem(CustomItemIds::PROSPECTING_BOOTS), 'prospecting_boots') ? '§aUnlocked' : '§clocked';
        $tagGolemHelmet = $isUnlocked(API::getItem(CustomItemIds::GOLEM_HELMET), 'golem_helmet') ? '§aUnlocked' : '§clocked';
        $tagGolemChestplate = $isUnlocked(API::getItem(CustomItemIds::GOLEM_CHESTPLATE), 'golem_chestplate') ? '§aUnlocked' : '§clocked';
        $tagGolemLeggings = $isUnlocked(API::getItem(CustomItemIds::GOLEM_LEGGINGS), 'golem_leggings') ? '§aUnlocked' : '§clocked';
        $tagGolemBoots = $isUnlocked(API::getItem(CustomItemIds::GOLEM_BOOTS), 'golem_boots') ? '§aUnlocked' : '§clocked';
        $tagGolemSword = $isUnlocked(API::getItem(CustomItemIds::GOLEM_SWORD), 'golem_sword') ? '§aUnlocked' : '§clocked';
        $tagIron = $isUnlocked(EnchantedItem::get(VanillaItems::IRON_INGOT()), 'ench_iron_ingot') ? '§aUnlocked' : '§clocked';
        $tagIronBlock = $isUnlocked(EnchantedItem::get(VanillaBlocks::IRON()->asItem()), 'ench_iron_block') ? '§aUnlocked' : '§clocked';

        $form->setTitle('§l§o§n§g§rIron Ingot Recipes');
        $form->addButton('Iron Minion', 'textures/items/minion/iron/iron_1');
        $form->addButton("Golem Hat\n{$tagGolemHat}", 'textures/items/armors/golem/golem_hat');
        $form->addButton("Prospecting Helmet\n{$tagProspectingHelmet}", 'textures/items/armors/prospecting_armor/prospecting_armor_helmet');
        $form->addButton("Prospecting Chestplate\n{$tagProspectingChestplate}", 'textures/items/armors/prospecting_armor/prospecting_armor_chestplate');
        $form->addButton("Prospecting Leggings\n{$tagProspectingLeggings}", 'textures/items/armors/prospecting_armor/prospecting_armor_leggings');
        $form->addButton("Prospecting Boots\n{$tagProspectingBoots}", 'textures/items/armors/prospecting_armor/prospecting_armor_boots');
        $form->addButton("Golem Helmet\n{$tagGolemHelmet}", 'textures/items/armors/golem/golem_helmet');
        $form->addButton("Golem Chestplate\n{$tagGolemChestplate}", 'textures/items/armors/golem/golem_chestplate');
        $form->addButton("Golem Leggings\n{$tagGolemLeggings}", 'textures/items/armors/golem/golem_leggings');
        $form->addButton("Golem Boots\n{$tagGolemBoots}", 'textures/items/armors/golem/golem_boots');
        $form->addButton("Golem Sword\n{$tagGolemSword}", 'textures/items/swords/golem_sword');
        $form->addButton("Enchanted Iron Ingot\n{$tagIron}", 'textures/items/iron_ingot');
        $form->addButton("Enchanted Iron Block\n{$tagIronBlock}", 'textures/blocks/iron_block');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function goldRecipeMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::minionRecipeMenu($player, VanillaBlocks::GOLD_ORE()->getName(), $unlock, 'gold');

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName('cleaver');
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName('gold_portal');
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_gold_ingot');
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_gold_block');
                    new ViewRecipe($player, $recipe);

                    break;

                case 5:
                    self::miningRecipeMenu($player);

                    break;
            }
        });

        $tagCleaver = in_array(API::getItem(CustomItemIds::CLEAVER)->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagGoldMine = in_array(API::getItem(CustomItemIds::GOLD_PORTAL)->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagGold = in_array(EnchantedItem::get(VanillaItems::GOLD_INGOT())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagGoldBlock = in_array(EnchantedItem::get(VanillaBlocks::GOld()->asItem())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';

        $form->setTitle('§l§o§n§g§rGold Ingot Recipes');
        $form->addButton('Gold Minion', 'textures/items/minion/gold/gold_1');
        $form->addButton("Cleaver\n{$tagCleaver}", 'textures/items/swords/cleaver_sword');
        $form->addButton("Portal To The Gold Mine\n{$tagGoldMine}", 'textures/items/items/portal');
        $form->addButton("Enchanted Gold Ingot\n{$tagGold}", 'textures/items/gold_ingot');
        $form->addButton("Enchanted Gold Block\n{$tagGoldBlock}", 'textures/blocks/gold_block');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function coalRecipeMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::minionRecipeMenu($player, VanillaBlocks::COAL_ORE()->getName(), $unlock, 'coal');

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_coal');
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_charcoal');
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName('begginer_sack');
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    $recipe = CraftingAPI::getCustomRecipeByName('small_sack');
                    new ViewRecipe($player, $recipe);

                    break;

                case 5:
                    $recipe = CraftingAPI::getCustomRecipeByName('medium_sack');
                    new ViewRecipe($player, $recipe);

                    break;

                case 6:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_coal_block');
                    new ViewRecipe($player, $recipe);

                    break;

                case 7:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_lava');
                    new ViewRecipe($player, $recipe);

                    break;

                case 8:
                    $recipe = CraftingAPI::getCustomRecipeByName('large_sack');
                    new ViewRecipe($player, $recipe);

                    break;

                case 9:
                    $recipe = CraftingAPI::getCustomRecipeByName('large_ench_sack');
                    new ViewRecipe($player, $recipe);

                    break;

                case 10:
                    $recipe = BrewingAPI::getBrewingRecipeByName('haste_1');
                    if ($recipe !== null) {
                        new ViewBrewRecipe($player, $recipe);
                    }

                    break;

                case 11:
                    $recipe = BrewingAPI::getBrewingRecipeByName('haste_2');
                    if ($recipe !== null) {
                        new ViewBrewRecipe($player, $recipe);
                    }

                    break;

                case 12:
                    $recipe = BrewingAPI::getBrewingRecipeByName('haste_3');
                    if ($recipe !== null) {
                        new ViewBrewRecipe($player, $recipe);
                    }

                    break;

                case 13:
                    $recipe = BrewingAPI::getBrewingRecipeByName('haste_4');
                    if ($recipe !== null) {
                        new ViewBrewRecipe($player, $recipe);
                    }

                    break;

                case 14:
                    self::miningRecipeMenu($player);

                    break;
            }
        });
        $tagCoal = in_array(EnchantedItem::get(VanillaBlocks::COAL()->asItem())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagCharcoal = in_array(EnchantedItem::get(VanillaItems::CHARCOAL())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagBeginnerSack = in_array('Beginner Sack', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagSmallSack = in_array('Small Sack', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagMediumSack = in_array('Medium Sack', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagLargeSack = in_array('Large Sack', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagEnchantedCoalBlock = in_array(EnchantedItem::get(VanillaBlocks::COAL()->asItem())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagLargeEnchantedSack = in_array('Large Enchanted Sack', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagEnchLava = in_array('Enchanted Lava', $unlock, true) ? '§aUnlocked' : '§clocked';

        $tagHaste1 = (in_array('haste_1', $unlock, true) || in_array('haste_potion', $unlock, true)) ? '§aUnlocked' : '§clocked';
        $tagHaste2 = (in_array('haste_2', $unlock, true) || in_array('haste_potion', $unlock, true)) ? '§aUnlocked' : '§clocked';
        $tagHaste3 = (in_array('haste_3', $unlock, true) || in_array('haste_potion', $unlock, true)) ? '§aUnlocked' : '§clocked';
        $tagHaste4 = (in_array('haste_4', $unlock, true) || in_array('haste_potion', $unlock, true)) ? '§aUnlocked' : '§clocked';

        $form->setTitle('§l§o§n§g§rCoal Recipes');
        $form->addButton('Coal Minion', 'textures/items/minion/coal/coal_1');
        $form->addButton("Enchanted Coal\n{$tagCoal}", 'textures/items/coal');
        $form->addButton("Enchanted CharCoal\n{$tagCharcoal}", 'textures/items/charcoal');
        $form->addButton("Beginner Sack\n{$tagBeginnerSack}", 'textures/items/items/mining_sack');
        $form->addButton("Small Sack\n{$tagSmallSack}", 'textures/items/items/mining_sack');
        $form->addButton("Medium Sack\n{$tagMediumSack}", 'textures/items/items/mining_sack');
        $form->addButton("Enchanted Coal BLock\n{$tagEnchantedCoalBlock}", 'textures/blocks/coal_block');
        $form->addButton("Enchanted Lava\n{$tagEnchLava}", 'textures/items/items/enchanted_lava_bucket');
        $form->addButton("Large Sack\n{$tagLargeSack}", 'textures/items/items/mining_sack');
        $form->addButton("Large Enchnated Sack\n{$tagLargeEnchantedSack}", 'textures/items/items/ench_mining_sack');
        $form->addButton("Haste I Potion\n{$tagHaste1}", 'textures/items/haste_potion');
        $form->addButton("Haste II Potion\n{$tagHaste2}", 'textures/items/haste_potion');
        $form->addButton("Haste III Potion\n{$tagHaste3}", 'textures/items/haste_potion');
        $form->addButton("Haste IV Potion\n{$tagHaste4}", 'textures/items/haste_potion');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function redstoneRecipeMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::minionRecipeMenu($player, VanillaBlocks::REDSTONE_ORE()->getName(), $unlock, 'redstone');

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_redstone_dust');
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName('weather');
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_redstone_block');
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    self::miningRecipeMenu($player);

                    break;
            }
        });
        $tagDust = in_array(EnchantedItem::get(VanillaBlocks::REDSTONE()->asItem())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagWeather = in_array('Weather', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagBlock = in_array(EnchantedItem::get(VanillaItems::REDSTONE_DUST())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';

        $form->setTitle('§l§o§n§g§rRedstone Recipes');
        $form->addButton('Redstone Minion', 'textures/items/minion/redstone/redstone_1');
        $form->addButton("Enchanted Redstone Dust\n{$tagDust}", 'textures/items/redstone_dust');
        $form->addButton("Weather Stick\n{$tagWeather}", 'textures/items/items/weather_stick');
        $form->addButton("Enchanted Redstone Block\n{$tagBlock}", 'textures/blocks/redstone_block');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function cobblestoneRecipeMenu(FrostPlayer $player): void
    {
        $unlock = $player->getSession()->getAllUnlockedRecipesIdentifiers();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($unlock): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::minionRecipeMenu($player, VanillaBlocks::COBBLESTONE()->getName(), $unlock, 'cobblestone');

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName('stone_platform');
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName('auto_smelter');
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName('ench_cobblestone');
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    $recipe = CraftingAPI::getCustomRecipeByName('compactor');
                    new ViewRecipe($player, $recipe);

                    break;

                case 5:
                    $recipe = CraftingAPI::getCustomRecipeByName('haste_ring');
                    new ViewRecipe($player, $recipe);

                    break;

                case 6:
                    $recipe = CraftingAPI::getCustomRecipeByName('hyper_furnace');
                    new ViewRecipe($player, $recipe);

                    break;

                case 7:
                    $recipe = CraftingAPI::getCustomRecipeByName('haste_artifact');
                    new ViewRecipe($player, $recipe);

                    break;

                case 8:
                    $recipe = CraftingAPI::getCustomRecipeByName('super_compactor');
                    new ViewRecipe($player, $recipe);

                    break;

                case 9:
                    self::miningRecipeMenu($player);

                    break;
            }
        });
        $tagPlatform = in_array('Stone Platform', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagSmelter = in_array('Auto Smelter', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagCobblestone = in_array(EnchantedItem::get(VanillaBlocks::COBBLESTONE()->asItem())->getVanillaName(), $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagCompactor = in_array('Compactor', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagRing = in_array('Haste Ring', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagFurnace = in_array('Hyper Furnace', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagArtifact = in_array('Haste Artifact', $unlock, true) ? '§aUnlocked' : '§clocked';
        $tagSuper = in_array('Super-Compactorr', $unlock, true) ? '§aUnlocked' : '§clocked';

        $form->setTitle('§l§o§n§g§rCobblestone Recipes');
        $form->addButton('Cobblestone Minion', 'textures/items/minion/cobblestone/cobblestone_1');
        $form->addButton("Stone Platform\n{$tagPlatform}", 'textures/items/items/stone_platform');
        $form->addButton("AutoSmelter\n{$tagSmelter}", 'textures/items/minion/items/auto_smelter');
        $form->addButton("Enchanted Cobblestone\n{$tagCobblestone}", 'textures/blocks/cobblestone');
        $form->addButton("Compactor\n{$tagCompactor}", 'textures/items/minion/items/compactor');
        $form->addButton("Haste Ring\n{$tagRing}", 'textures/items/items/haste_ring');
        $form->addButton("Hyper Furnace\n{$tagFurnace}", 'textures/blocks/blast_furnace_front_off');
        $form->addButton("Haste Artifact\n{$tagArtifact}", 'textures/items/items/haste_artifact');
        $form->addButton("Super Compactor 3000\n{$tagSuper}", 'textures/items/minion/items/super_compactor');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function minionRecipeMenu(FrostPlayer $player, string $name, array $unlock, string $texture): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($name): void {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 1");
                    new ViewRecipe($player, $recipe);

                    break;

                case 1:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 2");
                    new ViewRecipe($player, $recipe);

                    break;

                case 2:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 3");
                    new ViewRecipe($player, $recipe);

                    break;

                case 3:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 4");
                    new ViewRecipe($player, $recipe);

                    break;

                case 4:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 5");
                    new ViewRecipe($player, $recipe);

                    break;

                case 5:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 6");
                    new ViewRecipe($player, $recipe);

                    break;

                case 6:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 7");
                    new ViewRecipe($player, $recipe);

                    break;

                case 7:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 8");
                    new ViewRecipe($player, $recipe);

                    break;

                case 8:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 9");
                    new ViewRecipe($player, $recipe);

                    break;

                case 9:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 10");
                    new ViewRecipe($player, $recipe);

                    break;

                case 10:
                    $recipe = CraftingAPI::getCustomRecipeByName("{$name} . 11");
                    new ViewRecipe($player, $recipe);

                    break;

                case 11:
                    self::miningRecipeMenu($player);

                    break;
            }
        });
        $lowerName = strtolower($texture);
        $tags = [];
        for ($i = 1; $i <= 11; ++$i) {
            $lower = $name.'_'.$i;
            $tags[$i] = in_array(strtolower($lower), $unlock, true) ? '§aUnlocked' : '§clocked';
        }

        $form->setTitle("§l§o§n§g§r{$name} Minion's Recipes");
        $form->addButton("{$name} Minion I\n{$tags[1]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_1');
        $form->addButton("{$name} Minion II\n{$tags[2]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_2');
        $form->addButton("{$name} Minion III\n{$tags[3]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_3');
        $form->addButton("{$name} Minion IV\n{$tags[4]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_4');
        $form->addButton("{$name} Minion V\n{$tags[5]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_5');
        $form->addButton("{$name} Minion VI\n{$tags[6]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_6');
        $form->addButton("{$name} Minion VII\n{$tags[7]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_7');
        $form->addButton("{$name} Minion VIII\n{$tags[8]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_8');
        $form->addButton("{$name} Minion IX\n{$tags[9]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_9');
        $form->addButton("{$name} Minion X\n{$tags[10]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_10');
        $form->addButton("{$name} Minion XI\n{$tags[11]}", 'textures/items/minion/'.$lowerName.'/'.$lowerName.'_11');
        $form->addButton('Back', 'textures/ui/redX1');
        $player->sendForm($form);
    }
}
