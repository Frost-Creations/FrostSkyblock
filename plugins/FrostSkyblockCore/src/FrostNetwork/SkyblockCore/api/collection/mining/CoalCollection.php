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

class CoalCollection extends Collection
{
    public static function getItem(): Item
    {
        return VanillaItems::COAL();
    }

    public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void {}

    public static function getUnlockRecipes(): array
    {
        return [
            1 => [API::getItem(CustomItemIds::COAL_1)->setCustomName('§rCoal Minion I'), API::getItem(CustomItemIds::COAL_2)->setCustomName('§rCoal Minion II'), API::getItem(CustomItemIds::COAL_3)->setCustomName('§rCoal Minion III'), API::getItem(CustomItemIds::COAL_4)->setCustomName('§rCoal Minion IV'), API::getItem(CustomItemIds::COAL_5)->setCustomName('§rCoal Minion V'), API::getItem(CustomItemIds::COAL_6)->setCustomName('§rCoal Minion VII'), API::getItem(CustomItemIds::COAL_7)->setCustomName('§rCoal Minion VII'), API::getItem(CustomItemIds::COAL_8)->setCustomName('§rCoal Minion VIII'), API::getItem(CustomItemIds::COAL_9)->setCustomName('§rCoal Minion IX'), API::getItem(CustomItemIds::COAL_10)->setCustomName('§rCoal Minion X'), API::getItem(CustomItemIds::COAL_11)->setCustomName('§rCoal Minion XI')],
            2 => [API::getItem(CustomItemIds::BEGINNER_SACK), '§r§9Smelting §rTouch Exp Discount §a(-25)'],
            3 => [EnchantedItem::get(VanillaItems::COAL()), \FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion::create(1, 180)->setCustomName('§r§eHaste Potion')],
            4 => ['Coming Soon'],
            5 => EnchantedItem::get(VanillaItems::CHARCOAL()),
            6 => API::getItem(CustomItemIds::SMALL_SACK),
            7 => [API::getItem(CustomItemIds::MEDIUM_SACK), EnchantedItem::get(VanillaBlocks::COAL()->asItem())],
            8 => API::getItem(CustomItemIds::ENCHENTED_LAVA),
            9 => API::getItem(CustomItemIds::LARGE_SACK),
            10 => API::getItem(CustomItemIds::LARGE_ENCHANTED_SACK),
        ];
    }

    public static function getName(): string
    {
        return 'Coal';
    }
}
