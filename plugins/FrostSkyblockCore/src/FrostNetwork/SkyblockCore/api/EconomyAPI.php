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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\scheduler\ClosureTask;

class EconomyAPI extends BaseAPI
{
    /** @var array<string, TaskHandler> */
    private static array $scoreTasks = [];

    public static function getMoney(FrostPlayer|string $player): float
    {
        if (is_string($player)) {
            $player = self::getServer()->getPlayerExact($player);
        }

        if (!$player instanceof FrostPlayer) {
            return 0;
        }

        return $player->getSession()->getEconomy('money') ?? 0;
    }

    public static function setMoney(FrostPlayer $player, float $amount): void
    {
        $player->getSession()->setEconomy('money', $amount);
    }

    public static function addMoney(FrostPlayer|string $player, float $amount, string $source = 'unknown'): void
    {
        if (is_string($player)) {
            $player = self::getServer()->getPlayerExact($player);
        }

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $player->getSession()->setEconomy('money', $player->getSession()->getEconomy('money') + $amount);
        EconomyLogAPI::logTransaction($player, 'money', $amount, 'add', $source);
        $player->getSession()->setScoreEconomy('money', ''.(int) self::getMoney($player).' §e+'.(int) $amount);
        self::scoreEconomyTask($player);
        Utils::playSound($player, 'Orb', 2, 2);
    }

    public static function removeMoney(FrostPlayer|string $player, float $amount, string $source = 'unknown'): void
    {
        if (is_string($player)) {
            $player = self::getServer()->getPlayerExact($player);
        }

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $player->getSession()->setEconomy('money', $player->getSession()->getEconomy('money') - $amount);
        EconomyLogAPI::logTransaction($player, 'money', $amount, 'remove', $source);
        $player->getSession()->setScoreEconomy('money', ''.(int) self::getMoney($player).' §c-'.(int) $amount);
        self::scoreEconomyTask($player);
        Utils::playSound($player, 'Orb', 2, 2);
    }

    public static function getGems(FrostPlayer $player): float
    {
        return $player->getSession()->getEconomy('gems') ?? 0;
    }

    public static function setGems(FrostPlayer $player, float $amount): void
    {
        $player->getSession()->setEconomy('gems', $amount);
    }

    public static function addGems(FrostPlayer $player, float $amount, string $source = 'unknown'): void
    {
        $player->getSession()->setEconomy('gems', $player->getSession()->getEconomy('gems') + $amount);
        EconomyLogAPI::logTransaction($player, 'gems', $amount, 'add', $source);
    }

    public static function removeGems(FrostPlayer $player, float $amount, string $source = 'unknown'): void
    {
        $player->getSession()->setEconomy('gems', $player->getSession()->getEconomy('gems') - $amount);
        EconomyLogAPI::logTransaction($player, 'gems', $amount, 'remove', $source);
    }

    public static function addOfflineMoney(string $profileID, string $uuid, float $amount): void
    {
        $database = json_decode(self::getDatabase()->get("{$profileID}.{$uuid}.economy"), true);
        $database['money'] += $amount;
        self::getDatabase()->set("{$profileID}.{$uuid}.economy", json_encode($database));
    }

    public static function getScoreBoard(FrostPlayer $player): string
    {
        $money = $player->getSession()->getScoreEconomy('money') ?? self::getMoney($player);

        if (is_numeric($money)) {
            if (strlen((string) $money) > 6) {
                return Utils::intToPrefix($money);
            }

            return number_format($money);
        }

        return $money;
    }

    public static function scoreEconomyTask(FrostPlayer $player): void
    {
        $uuid = $player->getUniqueId()->toString();

        if (isset(self::$scoreTasks[$uuid])) {
            self::$scoreTasks[$uuid]->cancel();
            unset(self::$scoreTasks[$uuid]);
        }

        self::$scoreTasks[$uuid] = self::getSource()->getScheduler()->scheduleDelayedTask(
            new ClosureTask(function () use ($player, $uuid): void {
                unset(self::$scoreTasks[$uuid]);

                if (!$player->isOnline()) {
                    return;
                }

                $player->getSession()->setScoreEconomy(
                    'money',
                    self::getMoney($player)
                );
            }),
            45
        );
    }
}
