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
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class FishingSkill extends Skill
{
    public static function onLevelUp(FrostPlayer $player, int $new): void
    {
        $player->getSession()->setHealth($player->getSession()->getHealth() + 2);

        EconomyAPI::addMoney($player, self::getMoneyGain($new), 'Skill Gain');

        $player->getSession()->setMaxHealth($player->getSession()->getMaxHealth() + 2);

        $player->sendMessage(implode("\n", [
            '§r',
            '§r§l§6         » FISHING SKILL LEVEL UP! « ',
            "§r§e            You are now level {$new} at Fishing!",
            '§r',
        ]));
    }

    public static function id(): string
    {
        return 'Fishing';
    }

    public static function getMenuItemEvery5Levels(): Item
    {
        return VanillaBlocks::PRISMARINE()->asItem();
    }

    public static function getMenuLore(FrostPlayer $player, int $level): array
    {
        $previousTreasure = ($level - 1) * 0.4;
        $currentTreasure = $level * 0.4;

        return [
            '§r§7Rewards:',
            '§r§e Treasure Hunter '.Utils::roman($level),
            "§r§f  §a§8{$previousTreasure} §7-> §a{$currentTreasure}% §fTreasure Chance",
            '§r§f  §8+§a2 §cHealth',
            '§r§f  §8+§g'.number_format(self::getMoneyGain($level)).' Money',
        ];
    }

    public static function getBaseItem(FrostPlayer $player): Item
    {
        $item = VanillaItems::FISHING_ROD();
        $level = $player->getSession()->getSkillLevel(self::id());
        $xp = $player->getSession()->getSkillXp(self::id());

        $progress = 100 / self::getXpForLevel($level + 1) * $xp;

        $item->setCustomName('§r§aFishing Skill');

        $lore = [
            '§r§7Visit your local pond to fish',
            '§r§7and earn Fishing XP!',
            '§r',
        ];

        if ($level < 50) {
            $lore[] = '§r§7Progress to level '.Utils::roman($level + 1).': §e'.number_format($progress, 2).'%';
            $lore[] = '§r§e'.number_format($xp).'§6/§e'.number_format(self::getXpForLevel($level + 1));
            $lore[] = '§r';
        }

        $lore[] = '§r§eTreasure Hunter '.Utils::roman($level);
        $lore[] = '§r§f §a'.number_format(0.4 * $level, 1).'% §fTreasure Loot Chance';

        $item->setLore($lore);

        return $item;
    }
}
