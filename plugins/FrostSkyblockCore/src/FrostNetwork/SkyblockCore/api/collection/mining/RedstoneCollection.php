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

class RedstoneCollection extends Collection
{
    public static function getItem(): Item
    {
        return VanillaItems::REDSTONE_DUST();
    }

    public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void
    {
        if (2 == $newLevel) {
            $player->getSession()->setAccessoriesSlots(3);

            return;
        }

        if (6 == $newLevel) {
            $player->getSession()->setAccessoriesSlots(9);

            return;
        }

        if (9 == $newLevel) {
            $player->getSession()->setAccessoriesSlots(15);

            return;
        }

        if (10 == $newLevel) {
            $player->getSession()->setAccessoriesSlots(21);

            return;
        }

        if (11 == $newLevel) {
            $player->getSession()->setAccessoriesSlots(27);

            return;
        }

        if (12 == $newLevel) {
            $player->getSession()->setAccessoriesSlots(33);
        }
    }

    public static function getUnlockRecipes(): array
    {
        return [
            1 => [API::getItem(CustomItemIds::REDSTONE_1)->setCustomName('§rRedstone Minion I'), API::getItem(CustomItemIds::REDSTONE_2)->setCustomName('§rRedstone Minion II'), API::getItem(CustomItemIds::REDSTONE_3)->setCustomName('§rRedstone Minion III'), API::getItem(CustomItemIds::REDSTONE_4)->setCustomName('§rRedstone Minion IV'), API::getItem(CustomItemIds::REDSTONE_5)->setCustomName('§rRedstone Minion V'), API::getItem(CustomItemIds::REDSTONE_6)->setCustomName('§rRedstone Minion VI'), API::getItem(CustomItemIds::REDSTONE_7)->setCustomName('§rRedstone Minion VII'), API::getItem(CustomItemIds::REDSTONE_8)->setCustomName('§rRedstone Minion VIII'), API::getItem(CustomItemIds::REDSTONE_9)->setCustomName('§rRedstone Minion IX'), API::getItem(CustomItemIds::REDSTONE_10)->setCustomName('§rRedstone Minion X'), API::getItem(CustomItemIds::REDSTONE_11)->setCustomName('§rRedstone Minion XI')],
            2 => ['Small Accessory Bag'],
            3 => ['§9Efficiency §7Exp Discount §a(-25)'],
            4 => EnchantedItem::get(VanillaItems::REDSTONE_DUST()),
            5 => API::getItem(CustomItemIds::WEATHER),
            6 => ['Medium Accessory Bag'],
            7 => ['+ 1,000 Mining XP'],
            8 => EnchantedItem::get(VanillaBlocks::REDSTONE()->asItem()),
            9 => ['Large Accessory Bag'],
            10 => ['Greater Accessory Bag'],
            11 => ['Giant Accessory Bag'],
            12 => ['Massive Accessory Bag'],
        ];
    }

    public static function getName(): string
    {
        return 'Redstone Dust';
    }
}
