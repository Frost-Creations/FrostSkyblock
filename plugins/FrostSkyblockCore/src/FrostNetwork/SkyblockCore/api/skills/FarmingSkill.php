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

namespace FrostNetwork\SkyblockCore\api\skills;

use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class FarmingSkill extends Skill
{
    public static function onLevelUp(FrostPlayer $player, int $new): void
    {
        $player->getSession()->setFarmingFortune($player->getSession()->getFarmingFortune() + 4);
        $player->getSession()->setHealth($player->getSession()->getHealth() + 2);

        EconomyAPI::addMoney($player, self::getMoneyGain($new), 'Skill Gain');

        $player->getSession()->setMaxHealth($player->getSession()->getMaxHealth() + 2);

        $player->sendMessage(implode("\n", [
            '§r',
            '§r§l§6         » FARMING SKILL LEVEL UP! « ',
            "§r§e              You are now level {$new} at Farming!",
            '§r',
        ]));
    }

    public static function id(): string
    {
        return 'Farming';
    }

    public static function getMenuItemEvery5Levels(): Item
    {
        return VanillaBlocks::HAY_BALE()->asItem();
    }

    public static function getMenuLore(FrostPlayer $player, int $level): array
    {
        $previousExtraDamage = ($level - 1) * 4;
        $current = $level * 4;

        return [
            '§r§7Rewards:',
            '§r§e Farmhand '.Utils::roman($level),
            "§r§f  Grants §a+§8{$previousExtraDamage} §7-> §a{$current} §6Farming",
            '§r§f  §6Fortune§f, which increases your chance for',
            '§r§f  multiple crops',
            '§r§f  §8+§a2 §cHealth',
            '§r§f  §8+§g'.number_format(self::getMoneyGain($level)).' Money',
        ];
    }

    public static function getBaseItem(FrostPlayer $player): Item
    {
        $item = VanillaItems::DIAMOND_HOE();
        $level = $player->getSession()->getSkillLevel(self::id());
        $xp = $player->getSession()->getSkillXp(self::id());

        $progress = 100 / self::getXpForLevel($level + 1) * $xp;

        $item->setCustomName('§r§aFarming Skill');

        $lore = [
            '§r§7Harvest crops and shear sheep to',
            '§r§7earn Farming XP',
            '§r',
        ];

        if ($level < 50) {
            $lore[] = '§r§7Progress to level '.Utils::roman($level + 1).': §e'.number_format($progress, 2).'%';
            $lore[] = '§r§e'.number_format($xp).'§6/§e'.number_format(self::getXpForLevel($level + 1));
            $lore[] = '§r';
        }

        $skillStat = number_format(4 * $level);

        $lore[] = '§r§eFarmhand '.Utils::roman($level);
        $lore[] = "§r§f Grants §a+{$skillStat} §6Farming Fortune§f,";
        $lore[] = '§r§f which increases your chance for';
        $lore[] = '§r§f multiple crops.';

        $item->setLore($lore);

        return $item;
    }

    public static function getXpByCrop(int $id): int
    {
        return match ($id) {
            BlockTypeIds::PUMPKIN => 10,
            BlockTypeIds::MELON => 10,
            BlockTypeIds::WHEAT => 5,
            BlockTypeIds::CARROTS => 6,
            BlockTypeIds::POTATOES => 7,
            BlockTypeIds::SUGARCANE => 8,
            default => 0
        };
    }
}
