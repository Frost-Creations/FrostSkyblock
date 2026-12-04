<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\items\enchanted;

use FrostNetwork\SkyblockCore\Main;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\utils\TextFormat;

class EnchantedItem
{
    public static array $itemsName = [
        'cobblestone' => '§bEnchanted Cobblestone',
        'obsidian' => '§1Enchanted Obsidian',
        'coal' => '§bEnchanted Coal',
        'gravel' => '§bEnchanted Gravel',
        'bone meal' => '§bEnchanted Bone Meal',

        'charcoal' => '§bEnchanted CharCoal',
        'emerald' => '§bEnchanted Emerald',
        'gold ingot' => '§bEnchanted Gold Ingot',
        'lapis lazuli' => '§bEnchanted Lapis',
        'iron ingot' => '§bEnchanted Iron Ingot',
        'diamond' => '§bEnchanted Diamond',
        'redstone' => '§bEnchanted Redstone',
        'glowstone dust' => '§bEnchanted Glowstone Dust',
        'glowstone' => '§aEnchanted Glowstone',

        'hay bale' => '§1Enchanted Hay Bale',
        'carrot' => '§bEnchanted Carrot',
        'potato' => '§bEnchanted Potato',
        'pumpkin' => '§bEnchanted Pumpkin',
        'melon slice' => '§bEnchanted Melon',
        'melon' => '§1Enchanted Melon Block',
        'sugar' => '§bEnchanted Sugar',
        'sugarcane' => '§bEnchanted Sugarcane',
        'gold block' => '§1Enchanted Gold Block',
        'emerald block' => '§1Enchanted Emerald Block',
        'diamond block' => '§1Enchanted Diamond Block',
        'iron block' => '§1Enchanted Iron Block',
        'coal block' => '§1Enchanted Coal Block',
        'lapis block' => '§1Enchanted Lapis Block',
        'golden carrot' => '§1Enchanted Golden Carrot',
        'redstone block' => '§1Enchanted Redstone Block',
        'clay' => '§bEnchanted Clay',
        'flint' => '§bEnchanted Flint',

        'oak log' => '§bEnchanted Oak Log',
        'birch log' => '§bEnchanted Birch Log',
        'acacia log' => '§bEnchanted Acacia Log',
        'jungle log' => '§bEnchanted Jungle Log',
        'spruce log' => '§bEnchanted Spruce Log',
        'dark oak log' => '§bEnchanted Dark Oak Log',

        'raw fish' => '§bEnchanted Raw Fish',
        'cooked fish' => '§1Enchanted Cooked Fish',

        'raw chicken' => '§bEnchanted Raw Chicken',
        'gunpowder' => '§bEnchanted Gunpowder',
        'raw beef' => '§bEnchanted Raw Beef',
        'leather' => '§bEnchanted Leather',
        'raw porkchop' => '§bEnchanted Raw Porkchop',
        'cooked porkchop' => '§1Enchanted Cooked Porkchop',
        'raw mutton' => '§bEnchanted Raw Mutton',
        'cooked mutton' => '§1Enchanted Coked Mutton',
        'bone' => '§bEnchanted Bone',
        'string' => '§bEnchanted String',
        'spider eye' => '§bEnchanted Spider Eye',
        'fermented spider eye' => '§1Enchanted Fermented Spider Eye',
        'rotten flesh' => '§bEnchanted Rotten Flesh',
        'slimeball' => '§bEnchanted Slimeball',
        'slime block' => '§1Enchanted Slime Block',
    ];

    public static array $Rareitems = [
        'slime block',
        'fermented spider eye',
        'cooked mutton',
        'cooked fish',
        'gold block',
        'emerald block',
        'diamond block',
        'iron block',
        'coal block',
        'lapis block',
        'redstone block',
        'hay bale',
        'golden carrot',
        'melon',
        'obsidian',
    ];

    public static function get(Item $itemget): Item
    {
        $rawName = TextFormat::clean($itemget->getName());
        $cleanKey = strtolower(trim($rawName));

        $name = self::$itemsName[$cleanKey] ?? 'Unknown Item';
        $item = clone $itemget;
        $item->setCustomName("§r{$name}");
        $item->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId(Main::FAKE_ENCH_ID)));
        $item->setLore([]);

        $description = [];
        if (in_array($cleanKey, self::$Rareitems, true)) {
            $description[] = "§rCollection Item\n";
        } else {
            switch ($cleanKey) {
                case 'coal':
                    $description[] = "§rCollection Item\n§r§7Increases the speed of\n§7your minion by §a10% §7for 24\n§7hours!\n\n§7";

                    break;

                case 'charcoal':
                    $description[] = "§rCollection Item\n§r§7Increases the speed of\n§7your minion by §a20% §7for 36\n§7hours!\n\n§7";

                    break;

                case 'bone meal':
                    $description[] = "§r§7Instantly grows crops and saplings.\n\n";

                    break;

                case 'glowstone dust':
                case 'glowstone_dust':
                case 'glowstone':
                    $description[] = "§rBrewing Ingredient\nCollection Item\n";

                    break;

                default:
                    $description[] = "§rCollection Item\n";

                    break;

            }
        }

        $item->setLore($description);
        $item->getNamedTag()->setString('enchanteditem', $item->getName());

        return $item;
    }
}
