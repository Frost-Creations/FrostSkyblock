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

namespace FrostNetwork\SkyblockCore\api\collection\mining;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\collection\Collection;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class IronCollection extends Collection
{
    public static function getItem(): Item
    {
        return VanillaItems::IRON_INGOT();
    }

    public static function getCollectionItems(): array
    {
        return [
            VanillaItems::IRON_INGOT(),
            VanillaItems::RAW_IRON(),
        ];
    }

    public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void {}

    public static function getUnlockRecipes(): array
    {
        return [
            1 => [
                API::getItem(CustomItemIds::IRON_1)->setCustomName('§rIron Minion I'),
                API::getItem(CustomItemIds::IRON_2)->setCustomName('§rIron Minion II'),
                API::getItem(CustomItemIds::IRON_3)->setCustomName('§rIron Minion III'),
                API::getItem(CustomItemIds::IRON_4)->setCustomName('§rIron Minion IV'),
                API::getItem(CustomItemIds::IRON_5)->setCustomName('§rIron Minion V'),
                API::getItem(CustomItemIds::IRON_6)->setCustomName('§rIron Minion VI'),
                API::getItem(CustomItemIds::IRON_7)->setCustomName('§rIron Minion VII'),
                API::getItem(CustomItemIds::IRON_8)->setCustomName('§rIron Minion VIII'),
                API::getItem(CustomItemIds::IRON_9)->setCustomName('§rIron Minion IX'),
                API::getItem(CustomItemIds::IRON_10)->setCustomName('§rIron Minion X'),
                API::getItem(CustomItemIds::IRON_11)->setCustomName('§rIron Minion XI'),
            ],
            2 => [
                API::getItem(CustomItemIds::GOLEM_HAT)->setCustomName('§r§fGolem Hat'),
                API::getItem(CustomItemIds::PROSPECTING_HELMET)->setCustomName('§r§aProspecting Helmet'),
                API::getItem(CustomItemIds::PROSPECTING_CHESTPLATE)->setCustomName('§r§aProspecting Chestplate'),
                API::getItem(CustomItemIds::PROSPECTING_LEGGINGS)->setCustomName('§r§aProspecting Leggings'),
                API::getItem(CustomItemIds::PROSPECTING_BOOTS)->setCustomName('§r§aProspecting Boots'),
            ],
            3 => ['§9Protection §7Exp Discount §a(-25)'],
            4 => EnchantedItem::get(VanillaItems::IRON_INGOT()),
            5 => ['+2,000 Mining XP'],
            6 => [
                API::getItem(CustomItemIds::GOLEM_HELMET)->setCustomName('§r§aGolem Helmet'),
                API::getItem(CustomItemIds::GOLEM_CHESTPLATE)->setCustomName('§r§aGolem Chestplate'),
                API::getItem(CustomItemIds::GOLEM_LEGGINGS)->setCustomName('§r§aGolem Leggings'),
                API::getItem(CustomItemIds::GOLEM_BOOTS)->setCustomName('§r§aGolem Boots'),
            ],
            7 => EnchantedItem::get(VanillaBlocks::IRON()->asItem()),
            8 => API::getItem(CustomItemIds::GOLEM_SWORD)->setCustomName('§r§9Golem Sword'),
            9 => ['+8,000 Mining XP'],
            10 => ['+15,000 Mining XP'],
        ];
    }

    public static function getNeededForLevel(int $lvl): int
    {
        return match ($lvl) {
            1 => 50,
            2 => 100,
            3 => 250,
            4 => 1000,
            5 => 2500,
            6 => 5000,
            7 => 10000,
            8 => 25000,
            9 => 50000,
            10 => 100000,
            default => parent::getNeededForLevel($lvl),
        };
    }

    public static function getName(): string
    {
        return 'Iron Ingot';
    }
}
