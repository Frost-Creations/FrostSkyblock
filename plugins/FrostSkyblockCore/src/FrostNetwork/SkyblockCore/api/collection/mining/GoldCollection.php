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

class GoldCollection extends Collection
{
    public static function getItem(): Item
    {
        return VanillaItems::GOLD_INGOT();
    }

    public static function getCollectionItems(): array
    {
        return [
            VanillaItems::GOLD_INGOT(),
            VanillaItems::RAW_GOLD(),
        ];
    }

    public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void {}

    public static function getUnlockRecipes(): array
    {
        return [
            1 => [API::getItem(CustomItemIds::GOLD_1)->setCustomName('§rGold Minion I'), API::getItem(CustomItemIds::GOLD_2)->setCustomName('§rGold Minion II'), API::getItem(CustomItemIds::GOLD_3)->setCustomName('§rGold Minion III'), API::getItem(CustomItemIds::GOLD_4)->setCustomName('§rGold Minion IV'), API::getItem(CustomItemIds::GOLD_5)->setCustomName('§rGold Minion V'), API::getItem(CustomItemIds::GOLD_6)->setCustomName('§rGold Minion VII'), API::getItem(CustomItemIds::GOLD_7)->setCustomName('§rGold Minion VII'), API::getItem(CustomItemIds::GOLD_8)->setCustomName('§rGold Minion VIII'), API::getItem(CustomItemIds::GOLD_9)->setCustomName('§rGold Minion IX'), API::getItem(CustomItemIds::GOLD_10)->setCustomName('§rGold Minion X'), API::getItem(CustomItemIds::GOLD_11)->setCustomName('§rGold Minion XI')],
            2 => API::getItem(CustomItemIds::CLEAVER),
            3 => ['§9Looting §7Exp Discount §a(-25)'],
            4 => API::getItem(CustomItemIds::GOLD_PORTAL),
            5 => EnchantedItem::get(VanillaItems::GOLD_INGOT()),
            6 => ['+4,000 Mining XP'],
            7 => ['§9Scavenger §7Exp Discount §a(-25)'],
            8 => EnchantedItem::get(VanillaBlocks::GOLD()->asItem()),
            9 => ['§9Fortune §7Exp Discount §a(-25)'],
            10 => ['+8,000 Mining XP'],
        ];
    }

    public static function getName(): string
    {
        return 'Gold Ingot';
    }
}
