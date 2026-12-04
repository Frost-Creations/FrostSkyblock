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

namespace FrostNetwork\SkyblockCore\api\collection;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\minionItems\ItemMinions;
use pocketmine\world\sound\XpLevelUpSound;

class MinionCollection extends BaseAPI
{
    private static array $minionCount = [5, 15, 30, 50, 75, 100, 125, 150, 175, 200, 225, 250, 275, 300, 350, 400, 450, 500, 550, 600, 650];

    public static function addMinionCollection(FrostPlayer $player, ItemMinions $item): void
    {
        $name = $item->getVanillaName();

        if (in_array($name, $player->getSession()->getMinionsCraft(), true)) {
            return;
        }

        $player->getSession()->increaseMinionCraft($name, 1);

        $count = $player->getSession()->getTotalMinionCrafts();

        if (in_array($count, self::$minionCount)) {
            $player->getSession()->increaseMinionLimit();
            $player->sendMessage('§r§eYour minion limit increase to : §6'.$player->getSession()->getMinionLimit());
            $player->getWorld()->addSound($player->getPosition(), new XpLevelUpSound(30), [$player]);
        }
    }

    public static function neededForNextCap(int $current): int
    {
        foreach (self::$minionCount as $cap) {
            if ($current < $cap) {
                return $cap - $current;
            }
        }

        return 0;
    }

    public static function isUnlocked(string $name, FrostPlayer $player): bool
    {
        return in_array($name, $player->getSession()->getMinionsCraft(), true);
    }

    public static function getMinions(): array
    {
        return [
            API::getItem(CustomItemIds::COBBLESTONE_1)->setCustomName('§r§6Cobblestone Minion'),
            API::getItem(CustomItemIds::CLAY_1)->setCustomName('§r§6Clay Minion'),
            API::getItem(CustomItemIds::GRAVEL_1)->setCustomName('§r§6Gravel Minion'),
            API::getItem(CustomItemIds::COAL_1)->setCustomName('§r§6Coal Minion'),
            API::getItem(CustomItemIds::IRON_1)->setCustomName('§r§6Iron Minion'),
            API::getItem(CustomItemIds::GOLD_1)->setCustomName('§r§6Gold Minion'),
            API::getItem(CustomItemIds::LAPIS_1)->setCustomName('§r§6Lapis Minion'),
            API::getItem(CustomItemIds::REDSTONE_1)->setCustomName('§r§6Redstone Minion'),
            API::getItem(CustomItemIds::DIAMOND_1)->setCustomName('§r§6Diamond Minion'),
            API::getItem(CustomItemIds::EMERALD_1)->setCustomName('§r§6Emerald Minion'),
            API::getItem(CustomItemIds::OBSIDIAN_1)->setCustomName('§r§6Obsidian Minion'),

            API::getItem(CustomItemIds::WHEAT_1)->setCustomName('§r§6Wheat Minion'),
            API::getItem(CustomItemIds::CARROT_1)->setCustomName('§r§6Carrot Minion'),
            API::getItem(CustomItemIds::POTATO_1)->setCustomName('§r§6Potato Minion'),
            API::getItem(CustomItemIds::SUGAR_CANE_1)->setCustomName('§r§6Sugar Cane Minion'),
            API::getItem(CustomItemIds::PUMPKIN_1)->setCustomName('§r§6Pumpkin Minion'),
            API::getItem(CustomItemIds::MELON_1)->setCustomName('§r§6Melon Minion'),

            API::getItem(CustomItemIds::OAK_1)->setCustomName('§r§6Oak Minion'),
            API::getItem(CustomItemIds::BIRCH_1)->setCustomName('§r§6Birch Minion'),
            API::getItem(CustomItemIds::ACACIA_1)->setCustomName('§r§6Acacia Minion'),
            API::getItem(CustomItemIds::DARK_OAK_1)->setCustomName('§r§6Dark Oak Minion'),
            API::getItem(CustomItemIds::JUNGLE_1)->setCustomName('§r§6Jungle Minion'),
            API::getItem(CustomItemIds::SPRUCE_1)->setCustomName('§r§6Spruce Minion'),

            API::getItem(CustomItemIds::FISHING_1)->setCustomName('§r§6Fishing Minion'),

            API::getItem(CustomItemIds::ZOMBIE_1)->setCustomName('§r§6Zombie Minion'),
            API::getItem(CustomItemIds::SKELETON_1)->setCustomName('§r§6Skeleton Minion'),
            API::getItem(CustomItemIds::SHEEP_1)->setCustomName('§r§6Sheep Minion'),
            API::getItem(CustomItemIds::COW_1)->setCustomName('§r§6Cow Minion'),
            API::getItem(CustomItemIds::PIG_1)->setCustomName('§r§6Pig Minion'),
            API::getItem(CustomItemIds::CHICKEN_1)->setCustomName('§r§6Chicken Minion'),
            API::getItem(CustomItemIds::SPIDER_1)->setCustomName('§r§6Spider Minion'),
            API::getItem(CustomItemIds::CREEPER_1)->setCustomName('§r§6Creeper Minion'),
            API::getItem(CustomItemIds::CAVE_SPIDER_1)->setCustomName('§r§6Cave Spider Minion'),
            API::getItem(CustomItemIds::SLIME_1)->setCustomName('§r§6Slime Minion'),
        ];
    }
}
