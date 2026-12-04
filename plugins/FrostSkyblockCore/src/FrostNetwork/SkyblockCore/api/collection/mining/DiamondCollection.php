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
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class DiamondCollection extends Collection
{
    public static function getItem(): Item
    {
        return VanillaItems::DIAMOND();
    }

    public static function getCollectionItems(): array
    {
        return [
            VanillaItems::DIAMOND(),
        ];
    }

    public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void {}

    public static function getUnlockRecipes(): array
    {
        $getPerfectTier = function (int $tier): array {
            $roman = Utils::roman($tier);
            $helmetId = constant(CustomItemIds::class."::PERFECT_{$tier}_HELMET");
            $chestId = constant(CustomItemIds::class."::PERFECT_{$tier}_CHESTPLATE");
            $legsId = constant(CustomItemIds::class."::PERFECT_{$tier}_LEGGINGS");
            $bootsId = constant(CustomItemIds::class."::PERFECT_{$tier}_BOOTS");

            return [
                API::getItem($helmetId)->setCustomName("§r§aPerfect Helmet - Tier {$roman}"),
                API::getItem($chestId)->setCustomName("§r§aPerfect Chestplate - Tier {$roman}"),
                API::getItem($legsId)->setCustomName("§r§aPerfect Leggings - Tier {$roman}"),
                API::getItem($bootsId)->setCustomName("§r§aPerfect Boots - Tier {$roman}"),
            ];
        };

        return [
            1 => [
                API::getItem(CustomItemIds::DIAMOND_1)->setCustomName('§rDiamond Minion I'),
                API::getItem(CustomItemIds::DIAMOND_2)->setCustomName('§rDiamond Minion II'),
                API::getItem(CustomItemIds::DIAMOND_3)->setCustomName('§rDiamond Minion III'),
                API::getItem(CustomItemIds::DIAMOND_4)->setCustomName('§rDiamond Minion IV'),
                API::getItem(CustomItemIds::DIAMOND_5)->setCustomName('§rDiamond Minion V'),
                API::getItem(CustomItemIds::DIAMOND_6)->setCustomName('§rDiamond Minion VI'),
                API::getItem(CustomItemIds::DIAMOND_7)->setCustomName('§rDiamond Minion VII'),
                API::getItem(CustomItemIds::DIAMOND_8)->setCustomName('§rDiamond Minion VIII'),
                API::getItem(CustomItemIds::DIAMOND_9)->setCustomName('§rDiamond Minion IX'),
                API::getItem(CustomItemIds::DIAMOND_10)->setCustomName('§rDiamond Minion X'),
                API::getItem(CustomItemIds::DIAMOND_11)->setCustomName('§rDiamond Minion XI'),
            ],
            2 => ['§9Execute §7Exp Discount §a(-25)'],
            3 => ['Portal To The Deep Caverns'],
            4 => EnchantedItem::get(VanillaItems::DIAMOND()),
            5 => ['§9Critical §7Exp Discount §a(-25)'],
            6 => API::getItem(CustomItemIds::DIAMONDSPREADING)->setCustomName('§r§aDiamond Spreading'),
            7 => [
                API::getItem(CustomItemIds::HARDENED_DIAMOND_HELMET)->setCustomName('§r§9Hardened Diamond Helmet'),
                API::getItem(CustomItemIds::HARDENED_DIAMOND_CHESTPLATE)->setCustomName('§r§9Hardened Diamond Chestplate'),
                API::getItem(CustomItemIds::HARDENED_DIAMOND_LEGGINGS)->setCustomName('§r§9Hardened Diamond Leggings'),
                API::getItem(CustomItemIds::HARDENED_DIAMOND_BOOTS)->setCustomName('§r§9Hardened Diamond Boots'),
            ],
            8 => EnchantedItem::get(VanillaBlocks::DIAMOND()->asItem()),
            9 => $getPerfectTier(1),
        ];
    }

    public static function getName(): string
    {
        return 'Diamond';
    }
}
