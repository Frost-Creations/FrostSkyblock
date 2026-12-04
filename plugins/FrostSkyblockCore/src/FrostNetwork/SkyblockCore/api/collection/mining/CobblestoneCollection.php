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

class CobblestoneCollection extends Collection
{
    public static function getItem(): Item
    {
        return VanillaBlocks::COBBLESTONE()->asItem();
    }

    public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void {}

    public static function getUnlockRecipes(): array
    {
        return [
            1 => [API::getItem(CustomItemIds::COBBLESTONE_1)->setCustomName('§rCobblestone Minion I'), API::getItem(CustomItemIds::COBBLESTONE_2)->setCustomName('§rCobblestone Minion II'), API::getItem(CustomItemIds::COBBLESTONE_3)->setCustomName('§rCobblestone Minion III'), API::getItem(CustomItemIds::COBBLESTONE_4)->setCustomName('§rCobblestone Minion IV'), API::getItem(CustomItemIds::COBBLESTONE_5)->setCustomName('§rCobblestone Minion V'), API::getItem(CustomItemIds::COBBLESTONE_6)->setCustomName('§rCobblestone Minion VII'), API::getItem(CustomItemIds::COBBLESTONE_7)->setCustomName('§rCobblestone Minion VII'), API::getItem(CustomItemIds::COBBLESTONE_8)->setCustomName('§rCobblestone Minion VIII'), API::getItem(CustomItemIds::COBBLESTONE_9)->setCustomName('§rCobblestone Minion IX'), API::getItem(CustomItemIds::COBBLESTONE_10)->setCustomName('§rCobblestone Minion X'), API::getItem(CustomItemIds::COBBLESTONE_11)->setCustomName('§rCobblestone Minion XI')],
            2 => API::getItem(CustomItemIds::STONE_PALTFORM),
            3 => API::getItem(CustomItemIds::AUTOSMELTER),
            4 => EnchantedItem::get(VanillaBlocks::COBBLESTONE()->asItem()),
            5 => API::getItem(CustomItemIds::COMPACTOR),
            6 => ['+1,000 Mining XP'],
            7 => API::getItem(CustomItemIds::HASTE_RING),
            8 => API::getItem('frost:hyperfurnace')->setCustomName('§r§aHyper Furnace'),
            9 => API::getItem(CustomItemIds::HASTE_ARTIFACT),
            10 => API::getItem(CustomItemIds::SUPER_COMPACTOR),
        ];
    }

    public static function getName(): string
    {
        return 'Cobblestone';
    }
}
