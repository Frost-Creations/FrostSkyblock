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
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\scheduler\ClosureTask;

class BankAPI extends BaseAPI
{
    private const INTEREST_TIERS = [
      ['max' => 10000000,  'rate' => 0.02],  
      ['max' => 20000000,  'rate' => 0.01],  
      ['max' => 30000000,  'rate' => 0.005],  
      ['max' => 50000000,  'rate' => 0.002],   
      ['max' => 160000000, 'rate' => 0.001],  
      ['max' => 5000000000, 'rate' => 0.0001], 
      ['max' => 55000000000, 'rate' => 0.00001] 
    ];

    private const LEVEL_INTEREST_CAP = [
        1 => 250000,
        2 => 300000,
        3 => 350000,
        4 => 390000,
        5 => 500000,
        6 => 1000000,
        7 => 1500000,
    ];

    private static array $bank = [];

    private static array $levels = [];

    private static array $transaction = [];

    private static string $interestSeason = '';

    public static function init(): void
    {
        self::$bank = json_decode(Main::getInstance()->getDatabase()->get('profile-bank') ?? '[]', true);
        self::$transaction = json_decode(Main::getInstance()->getDatabase()->get('transaction') ?? '[]', true);
        $storedInterestSeason = Main::getInstance()->getDatabase()->get('interest-season');
        self::$interestSeason = null !== $storedInterestSeason ? json_decode($storedInterestSeason, true) : CalendarAPI::getCurrentSeason();

        self::$levels = [
            1 => ['limit' => 50000000, 'name' => '§rStarter', 'interest' => ["§r§eFirst §610 §emillion coins yields §b2 §einterest.", "§r§eFrom §610 §eto §615 §emillion coins yields §b1 §einterest."], 'cost' => 0],
            2 => ['limit' => 100000000, 'name' => '§eGold', 'interest' => ["§r§eFirst §610 §emillion coins yields §b2 §einterest.", "§r§eFrom §610 §eto §620 §emillion coins yields §b1 §einterest."], 'cost' => [5000000, EnchantedItem::get(VanillaBlocks::GOLD()->asItem())], 'collection' => 100000],
            3 => ['limit' => 250000000, 'name' => '§aDeluxe', 'interest' => ["§r§eFirst §610 §emillion coins yields §b2 §einterest.", "§r§eFrom §610 §eto §620 §emillion coins yields §b1 §einterest.", "§r§eFrom §620 §eto §630 §emillion coins yields §b0.5 §einterest."], 'cost' => [12500000, EnchantedItem::get(VanillaBlocks::GOLD()->asItem())->setCount(5)], 'collection' => 250000],
            4 => ['limit' => 500000000, 'name' => '§6Super Deluxe', 'interest' => ["§r§eFirst §610 §emillion coins yields §b2 §einterest.", "§r§eFrom §610 §eto §620 §emillion coins yields §b1 §einterest.", "§r§eFrom §620 §eto §630 §emillion coins yields §b0.5 §einterest.", "§r§eFrom §630 §eto §650 §emillion coins yields §b0.2 §einterest."], 'cost' => [25000000, EnchantedItem::get(VanillaBlocks::GOLD()->asItem())->setCount(20)], 'collection' => 500000],
            5 => ['limit' => 1000000000, 'name' => '§bPremier', 'interest' => ["§r§eFirst §610 §emillion coins yields §b2 §einterest.", "§r§eFrom §610 §eto §620 §emillion coins yields §b1 §einterest.", "§r§eFrom §620 §eto §630 §emillion coins yields §b0.5 §einterest.", "§r§eFrom §630 §eto §650 §emillion coins yields §b0.2 §einterest.", "§r§eFrom §650 §eto §6160 §emillion coins yields §b0.1 §einterest."], 'cost' => [50000000, EnchantedItem::get(VanillaBlocks::GOLD()->asItem())->setCount(50)], 'collection' => 1000000],
            6 => ['limit' => 6000000000, 'name' => '§cLuxurious', 'interest' => ["§r§eFirst §610M §ecoins yields §b2 §einterest.", "§r§eFrom §610M §eto §620M §ecoins yields §b1 §einterest.", "§r§eFrom §620M §eto §630M §ecoins yields §b0.5 §einterest.", "§r§eFrom §630M §eto §650M §ecoins yields §b0.2 §einterest.", "§r§eFrom §650M §eto §6160M §ecoins yields §b0.1 §einterest.", "§r§eFrom §6160M §eto §65.5B §emillion coins yields §b0.01 §einterest."], 'cost' => [250000000, EnchantedItem::get(VanillaBlocks::GOLD()->asItem())->setCount(100)], 'collection' => 2000000],
            7 => ['limit' => 60000000000, 'name' => '§9Palatial', 'interest' => ["§r§eFirst §610M §ecoins yields §b2 §einterest.", "§r§eFrom §610M §eto §620M §ecoins yields §b1 §einterest.", "§r§eFrom §620M §eto §630M §ecoins yields §b0.5 §einterest.", "§r§eFrom §630M §eto §650M §ecoins yields §b0.2 §einterest.", "§r§eFrom §650M §eto §6160M §ecoins yields §b0.1 §einterest.", "§r§eFrom §6160M §eto §65.5B §emillion coins yields §b0.01 §einterest.", "§r§eFrom §65.5B §eto §655B §emillion coins yields §b0.001 §einterest."], 'cost' => [1000000000, EnchantedItem::get(VanillaBlocks::GOLD()->asItem())->setCount(200)], 'collection' => 3000000],
        ];

        Main::getInstance()->getScheduler()->scheduleRepeatingTask(new ClosureTask(function (): void {
            if (self::$interestSeason != CalendarAPI::getCurrentSeason()) {
                self::updateInterest();
                self::$interestSeason = CalendarAPI::getCurrentSeason();
            }
        }), 20 * 60);
    }

    public static function saveBank(): void
    {
        Main::getInstance()->getDatabase()->set('profile-bank', json_encode(self::$bank));
        Main::getInstance()->getDatabase()->set('interest-season', json_encode(self::$interestSeason));
        Main::getInstance()->getDatabase()->set('transaction', json_encode(self::$transaction));
    }

    public static function hasBankAccount(FrostPlayer $player): void
    {
        if (!array_key_exists($player->getCurrentProfileId(), self::$bank)) {
            self::createBankAccount($player);
        }
    }

    public static function upgradeBankAccount(FrostPlayer $player): bool
    {
        self::hasBankAccount($player);

        $upgraded = false;

        if (self::getBankLevel($player) < count(self::$levels)) {
            ++self::$bank[$player->getCurrentProfileId()]['level'];
            $upgraded = true;
        }

        return $upgraded;
    }

    public static function createBankAccount(FrostPlayer $player): void
    {
        $profileId = $player->getCurrentProfileId();
        self::$bank[$profileId]['balance'] = 0;
        self::$bank[$profileId]['level'] = 1;
    }

    public static function getBankLevel(FrostPlayer $player): int
    {
        return self::$bank[$player->getCurrentProfileId()]['level'] ?? 1;
    }

    public static function getNextBankLevel(FrostPlayer $player): int
    {
        return self::getBankLevel($player) < count(self::$levels) ? self::getBankLevel($player) + 1 : -1;
    }

    public static function getLevelInfo(int $value): array
    {
        return self::$levels[$value];
    }

    public static function getBankBalance(FrostPlayer $player): int
    {
        self::hasBankAccount($player);

        return self::$bank[$player->getCurrentProfileId()]['balance'];
    }

    public static function addToBalance(FrostPlayer $player, int $value): bool
    {
        self::hasBankAccount($player);

        $addedMoney = false;

        if ((self::getBankBalance($player) + $value) <= self::$levels[self::getBankLevel($player)]['limit']) {
            self::$bank[$player->getCurrentProfileId()]['balance'] = self::$bank[$player->getCurrentProfileId()]['balance'] + $value;
            self::addTransactions($player, '§a+'.Utils::intToPrefix($value), 'deposit');
            $addedMoney = true;
        }

        return $addedMoney;
    }

    public static function deductFromBalance(FrostPlayer $player, int $value): bool
    {
        self::hasBankAccount($player);

        if (0 == $value) {
            return false;
        }

        $deductedMoney = false;

        if (self::getBankBalance($player) >= $value) {
            self::$bank[$player->getCurrentProfileId()]['balance'] = self::$bank[$player->getCurrentProfileId()]['balance'] - $value;
            self::addTransactions($player, '§c-'.Utils::intToPrefix($value), 'withdraw');
            $deductedMoney = true;
        }

        return $deductedMoney;
    }

    public static function getMaxInterestForPlayer(FrostPlayer $player): int
    {
        $level = self::getBankLevel($player);

        return self::LEVEL_INTEREST_CAP[$level] ?? 0;
    }

    public static function getTransactions(FrostPlayer $player): array
    {
        return self::$transaction[$player->getCurrentProfileId()] ?? ['§cno transactions yet.'];
    }

    public static function addTransactions(FrostPlayer $player, string $amount, string $type): void
    {
        $transaction = self::$transaction[$player->getCurrentProfileId()] ?? [];
        $transaction[] = '§7'.date('h:i')." >> §e{$player->getName()} §7{$type} §r{$amount}";
        self::$transaction[$player->getCurrentProfileId()] = $transaction;
    }

    public static function calculateInterest(int $balance, int $level): int
    {
        $interest = 0;
        $remaining = $balance;
        $previousMax = 0;

        foreach (self::INTEREST_TIERS as $tier) {
            if ($remaining <= 0) {
                break;
            }

            $tierRange = $tier['max'] - $previousMax;
            $amount = min($tierRange, $remaining);

            $interest += (int) floor($amount * $tier['rate']);

            $remaining -= $amount;
            $previousMax = $tier['max'];
        }

        $levelCap = self::LEVEL_INTEREST_CAP[$level] ?? 0;

        return min($interest, $levelCap);
    }

    private static function updateInterest(): void
    {
        foreach (self::$bank as $profileId => $bank) {
            $balance = $bank['balance'];
            $level = $bank['level'];

            $interest = self::calculateInterest($balance, $level);

            if ($interest <= 0) {
                continue;
            }

            $newBalance = min($balance + $interest, self::$levels[$level]['limit']);

            self::$bank[$profileId]['balance'] = $newBalance;

            self::$transaction[$profileId][] = '§7'.date('h:i').' >> §aInterest §7+§6'.Utils::intToPrefix($interest).' §eSeason : §7'.self::$interestSeason;
        }

        foreach (self::getServer()->getOnlinePlayers() as $player) {
            if ($player instanceof FrostPlayer) {
                if ($player->getCurrentProfileID() === $profileId) {
                    $player->sendToasts('§eBank Interest', '§7Received  §e'.number_format($newBalance - $balance).'§7 From Bank Interest');
                }
            }
        }

        self::saveBank();
    }
}
