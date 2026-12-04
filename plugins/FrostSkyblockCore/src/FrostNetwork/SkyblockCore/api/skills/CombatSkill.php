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
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class CombatSkill extends Skill
{
    public static function onLevelUp(FrostPlayer $player, int $new): void
    {
        $player->getSession()->setCritChance($player->getSession()->getCritChance() + 0.5);
        $player->getSession()->increaseSkillDamage(4);

        EconomyAPI::addMoney($player, self::getMoneyGain($new), 'Skill Gain');

        $player->sendMessage(implode("\n", [
            '§r',
            '§r§l§6         » COMBAT SKILL LEVEL UP! « ',
            "§r§e           You are now level {$new} at Combat!",
            '§r',
        ]));

        if (6 === $new) {
            $player->getSession()->setAutoInv(true);
        }
    }

    public static function id(): string
    {
        return 'Combat';
    }

    public static function getMenuItemEvery5Levels(): Item
    {
        return VanillaItems::DIAMOND_HELMET();
    }

    public static function getMenuLore(FrostPlayer $player, int $level): array
    {
        $previousExtraDamage = ($level - 1) * 4 .'%';
        $current = $level * 4 .'%';

        $lore = [
            '§r§7Rewards:',
            '§r§e Warrior '.Utils::roman($level),
            "§r§f  Deal §8{$previousExtraDamage} -> §a{$current} more",
            '§r§f  damage to mobs.',
            '§r§f  §8+§a0.5 §9Crit Chance',
            '§r§f  §8+§g'.number_format(self::getMoneyGain($level)).' Money',
        ];

        if (6 === $level) {
            $lore[] = '§r§f  §8+§aAuto-pickup mob and block drops';
        }

        return $lore;
    }

    public static function getBaseItem(FrostPlayer $player): Item
    {
        $item = VanillaItems::STONE_SWORD();
        $level = $player->getSession()->getSkillLevel(self::id());
        $xp = $player->getSession()->getSkillXp(self::id());

        $progress = 100 / self::getXpForLevel($level + 1) * $xp;

        $item->setCustomName('§r§aCombat Skill');

        $lore = [
            '§r§7Fight mobs and special bosses to',
            '§r§7earn Combat XP!',
            '§r',
        ];

        if ($level < 50) {
            $lore[] = '§r§7Progress to level '.Utils::roman($level + 1).': §e'.number_format($progress, 2).'%';
            $lore[] = '§r§e'.number_format($xp).'§6/§e'.number_format(self::getXpForLevel($level + 1));
            $lore[] = '§r';
        }

        $skillStat = number_format($player->getSession()->getSkillDamage());

        $lore[] = '§r§eWarrior '.Utils::roman($level);
        $lore[] = "§r§f Deal §a{$skillStat}%§f more damage to mobs";

        $item->setLore($lore);

        return $item;
    }
}
