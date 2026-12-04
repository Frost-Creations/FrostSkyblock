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
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class MiningSkill extends Skill
{
    public static function onLevelUp(FrostPlayer $player, int $new): void
    {
        $player->getSession()->setMiningFortune($player->getSession()->getMiningFortune() + 4);
        $player->getSession()->setDefense($player->getSession()->getDefense() + 1);
        EconomyAPI::addMoney($player, self::getMoneyGain($new), 'Skill Gain');

        $player->sendMessage(implode("\n", [
            '§r',
            '§r§l§6         » MINING SKILL LEVEL UP! « ',
            "§r§e           You are now level {$new} at Mining!",
            '§r',
        ]));
    }

    public static function id(): string
    {
        return 'Mining';
    }

    public static function getMenuItemEvery5Levels(): Item
    {
        return VanillaItems::DIAMOND_HELMET();
    }

    public static function getMenuLore(FrostPlayer $player, int $level): array
    {
        $previousExtraDamage = ($level - 1) * 4;
        $current = $level * 4;

        return [
            '§r§7Rewards:',
            '§r§e Spelunker '.Utils::roman($level),
            "§r§f  Grants §a+§8{$previousExtraDamage} §7-> §a{$current} §6Mining",
            '§r§f  §6Fortune§f, which increases your chance for',
            '§r§f  multiple ore drops',
            '§r§f  §8+§a1 §aDefense',
            '§r§f  §8+§g'.number_format(self::getMoneyGain($level)).' Money',
        ];
    }

    public static function getBaseItem(FrostPlayer $player): Item
    {
        $item = VanillaItems::STONE_PICKAXE();
        $level = $player->getSession()->getSkillLevel(self::id());
        $xp = $player->getSession()->getSkillXp(self::id());

        $progress = 100 / self::getXpForLevel($level + 1) * $xp;

        $item->setCustomName('§r§aMining Skill');

        $lore = [
            '§r§7Dive into deep caves and find',
            '§r§7rare ores and valuable materials',
            '§r§7to earn Mining XP!',
            '§r',
        ];

        if ($level < 50) {
            $lore[] = '§r§7Progress to level '.Utils::roman($level + 1).': §e'.number_format($progress, 2).'%';
            $lore[] = '§r§e'.number_format($xp).'§6/§e'.number_format(self::getXpForLevel($level + 1));
            $lore[] = '§r';
        }

        $skillStat = $level * 4;

        $lore[] = '§r§eSpelunker '.Utils::roman($level);
        $lore[] = "§r§f Grants §a+{$skillStat} §6Mining Fortune§f,";
        $lore[] = '§r§f which increases your chance for';
        $lore[] = '§r§f multiple ore drops';

        $item->setLore($lore);

        return $item;
    }

    public static function getXpDropByBlock(Block $block): float
    {
        return match ($block->getTypeId()) {
            BlockTypeIds::EMERALD_ORE => 13.5,
            BlockTypeIds::DIAMOND_ORE => 15,
            BlockTypeIds::STONE => 1.5,
            BlockTypeIds::COBBLESTONE => 1.5,
            BlockTypeIds::GOLD_ORE => 9,
            BlockTypeIds::COAL_ORE => 6,
            BlockTypeIds::IRON_ORE => 7.5,
            BlockTypeIds::GRAVEL => 1,
            BlockTypeIds::LAPIS_LAZULI_ORE => 10,
            BlockTypeIds::REDSTONE_ORE => 10.5,
            default => 0
        };
    }
}
