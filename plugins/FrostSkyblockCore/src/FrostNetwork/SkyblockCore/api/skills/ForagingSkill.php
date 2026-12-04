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
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class ForagingSkill extends Skill
{
    public static function onLevelUp(FrostPlayer $player, int $new): void
    {
        $player->getSession()->setForagingFortune($player->getSession()->getForagingFortune() + 4);
        $player->getSession()->setStrength($player->getSession()->getStrength() + 1);

        EconomyAPI::addMoney($player, self::getMoneyGain($new), 'Skill Gain');

        $player->sendMessage(implode("\n", [
            '§r',
            '§r§l§6         » FORAGING SKILL LEVEL UP! « ',
            "§r§e           You are now level {$new} at Foraging!",
            '§r',
        ]));
    }

    public static function id(): string
    {
        return 'Foraging';
    }

    public static function getMenuItemEvery5Levels(): Item
    {
        return VanillaBlocks::OAK_LOG()->asItem();
    }

    public static function getMenuLore(FrostPlayer $player, int $level): array
    {
        $previousExtraDamage = ($level - 1) * 4;
        $current = $level * 4;

        return [
            '§r§7Rewards:',
            '§r§e Logger '.Utils::roman($level),
            "§r§f  Grants §a+§8{$previousExtraDamage} §7-> §a{$current} §6Foraging",
            '§r§f  §6Fortune§f, which increases your chance for',
            '§r§f  multiple log drops.',
            '§r§f  §8+1 Strength',
            '§r§f  §8+§g'.number_format(self::getMoneyGain($level)).' Money',
        ];
    }

    public static function getBaseItem(FrostPlayer $player): Item
    {
        $item = VanillaItems::IRON_AXE();
        $level = $player->getSession()->getSkillLevel(self::id());
        $xp = $player->getSession()->getSkillXp(self::id());

        $progress = 100 / self::getXpForLevel($level + 1) * $xp;

        $item->setCustomName('§r§aForaging Skill');

        $lore = [
            '§r§7Cut trees and forage for other',
            '§r§7plant to earn Foraging XP!',
            '§r',
        ];

        if ($level < 50) {
            $lore[] = '§r§7Progress to level '.Utils::roman($level + 1).': §e'.number_format($progress, 2).'%';
            $lore[] = '§r§e'.number_format($xp).'§6/§e'.number_format(self::getXpForLevel($level + 1));
            $lore[] = '§r';
        }

        $skillStat = number_format(4 * $level);

        $lore[] = '§r§eLogger '.Utils::roman($level);
        $lore[] = "§r§f Grants §a+{$skillStat} §6Foraging Fortune§f,";
        $lore[] = '§r§f which increases your chance for';
        $lore[] = '§r§f multiple log drops.';

        $item->setLore($lore);

        return $item;
    }

    public static function getXpDropByBlock(Block $block): int
    {
        return match ($block->getTypeId()) {
            BlockTypeIds::OAK_LOG => 6,
            BlockTypeIds::BIRCH_LOG => 8,
            BlockTypeIds::SPRUCE_LOG => 10,
            BlockTypeIds::DARK_OAK_LOG => 12,
            BlockTypeIds::ACACIA_LOG => 14,
            BlockTypeIds::JUNGLE_LOG => 16,
            BlockTypeIds::OAK_WOOD => 6,
            BlockTypeIds::BIRCH_WOOD => 8,
            BlockTypeIds::SPRUCE_WOOD => 10,
            BlockTypeIds::DARK_OAK_WOOD => 12,
            BlockTypeIds::ACACIA_WOOD => 14,
            BlockTypeIds::JUNGLE_WOOD => 16,
            default => 0
        };
    }
}
