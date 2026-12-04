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

namespace FrostNetwork\SkyblockCore\sessions\PlayerSessions;

use pocketmine\player\Player;

trait CooldownSession
{
    private static array $cooldowns = [];

    private static array $namedCooldowns = [];

    public static function setCooldown(Player $player, float $seconds): void
    {
        self::$cooldowns[$player->getName()] = time() + $seconds;
    }

    public static function getCooldown(Player $player): float
    {
        $time = self::$cooldowns[$player->getName()] ?? microtime(true);

        return $time - microtime(true);
    }

    public static function isOnCooldown(Player $player): bool
    {
        return self::getCooldown($player) > 0;
    }

    public static function removeCooldown(Player $player): void
    {
        unset(self::$cooldowns[$player->getName()]);
    }

    public static function setCooldownByName(string $name, Player $player, float $seconds): void
    {
        if (!isset(self::$namedCooldowns[$name])) {
            self::$namedCooldowns[$name] = [];
        }

        self::$namedCooldowns[$name][$player->getName()] = microtime(true) + $seconds;
    }

    public static function getCooldownByName(string $name, Player $player): float
    {
        if (!isset(self::$namedCooldowns[$name])) {
            self::$namedCooldowns[$name] = [];
        }

        return (self::$namedCooldowns[$name][$player->getName()] ?? microtime(true)) - microtime(true);
    }

    public static function isOnCooldownByName(string $name, Player $player): bool
    {
        if (!isset(self::$namedCooldowns[$name])) {
            return false;
        }

        return self::getCooldownByName($name, $player) > 1;
    }

    public static function removeCooldownByName(string $name, Player $player): void
    {
        if (!isset(self::$namedCooldowns[$name])) {
            return;
        }

        unset(self::$namedCooldowns[$name][$player->getName()]);
    }
}
