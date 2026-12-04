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

namespace FrostNetwork\SkyblockCore\menus\bank;

use FrostNetwork\SkyblockCore\api\BankAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class BankMenu
{
    public static function mainMenu(FrostPlayer $player): void
    {
        if (!ProfileAPI::hasProfilePermissions($player, 'bank')) {
            $player->sendMessage(LanguageAPI::translate($player, 'no-bank-permission'));

            return;
        }

        $bankLevel = BankAPI::getLevelInfo(BankAPI::getBankLevel($player))['name'];
        $bankBalance = BankAPI::getBankBalance($player);
        $interest = BankAPI::calculateInterest($bankBalance, BankAPI::getBankLevel($player));
        $limit = BankAPI::getLevelInfo(BankAPI::getBankLevel($player))['limit'];
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::withdrawMenu($player);

                    break;

                case 1:
                    self::depositMenu($player);

                    break;

                case 2:
                    if (-1 === BankAPI::getNextBankLevel($player)) {
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.upgrade.max'));
                        Utils::playSound($player, 'note.bass', 1.5, 3);

                        return;
                    }
                    self::updateMenu($player);

                    break;

                case 3:
                    self::transactionsMenu($player);

                    break;
            }
        });
        $form->setTitle('§l§o§n§g§r'.LanguageAPI::translate($player, 'bank.title'));
        $form->setContent(LanguageAPI::translate($player, 'bank.content', [
            '{bankLevel}' => $bankLevel,
            '{balance}' => Utils::intToPrefix($bankBalance),
            '{limit}' => Utils::intToPrefix($limit),
            '{interest}' => $interest,
        ]));

        $form->addButton("§lWITHDRAW MONEY\n§l§d» §r§8Click To Withdraw");
        $form->addButton("§lDEPOSIT MONEY\n§l§d» §r§8Click To Deposit");
        $form->addButton("§lUPDATE BANK\n§l§d» §r§8Click To Update");
        $form->addButton("§lTRANSACTIONS\n§l§d» §r§8Click To Transactions");
        $player->sendForm($form);
    }

    private static function withdrawMenu(FrostPlayer $player): void
    {
        $bankBalance = BankAPI::getBankBalance($player);
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($bankBalance) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    if (BankAPI::deductFromBalance($player, $bankBalance)) {
                        EconomyAPI::addMoney($player, $bankBalance, 'Bank Withdraw');
                        Utils::playSound($player, 'Orb', 3, 2);
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.withdraw.success', ['{amount}' => $bankBalance]));

                        return;
                    }

                    $player->sendMessage(LanguageAPI::translate($player, 'bank.withdraw.zero'));
                    Utils::playSound($player, 'note.bass', 1.5, 3);

                    break;

                case 1:
                    if (BankAPI::deductFromBalance($player, (int) $bankBalance / 2)) {
                        EconomyAPI::addMoney($player, $bankBalance / 2, 'Bank Withdraw');
                        Utils::playSound($player, 'Orb', 3, 2);
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.withdraw.success', ['{amount}' => $bankBalance / 2]));

                        return;
                    }

                    $player->sendMessage(LanguageAPI::translate($player, 'bank.withdraw.zero'));
                    Utils::playSound($player, 'note.bass', 1.5, 3);

                    break;

                case 2:
                    self::customWithdrawMenu($player);

                    break;
            }
        });
        $form->setTitle('§l§o§n§g§rWithdraw Money');
        $form->setContent("§r§7Current balance : §e{$bankBalance}");
        $form->addButton("§lWITHDRAW ALL\n§l§d» §r§8Click To Withdraw");
        $form->addButton("§lWITHDRAW HALF\n§l§d» §r§8Click To Withdraw");
        $form->addButton("§lWITHDRAW CUSTOM\n§l§d» §r§8Click To Withdraw");
        $player->sendForm($form);
    }

    private static function customWithdrawMenu(FrostPlayer $player): void
    {
        $bankBalance = BankAPI::getBankBalance($player);
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            if (null === $data) {
                return;
            }

            $amount = $data[2];

            if (!is_numeric($amount)) {
                $amount = Utils::prefixToInt($data[2]);
            }

            if (BankAPI::deductFromBalance($player, (int) $amount)) {
                EconomyAPI::addMoney($player, (int) $amount, 'Bank Withdraw');
                $player->sendMessage(LanguageAPI::translate($player, 'bank.withdraw.success', ['{amount}' => $amount]));
                Utils::playSound($player, 'Orb', 3, 2);

                return;
            }

            $player->sendMessage(LanguageAPI::translate($player, 'bank.withdraw.insufficient'));
            Utils::playSound($player, 'note.bass', 1.5, 3);
        });
        $form->setTitle('§c§u§s§t§o§m§rBank');
        $form->addHeader('Custom Withdraw');
        $form->addDivider();
        $form->addInput('Amount to withdraw', '§'.$bankBalance);
        $form->addDivider();
        $form->addLabel("§r§7Current balance : §e{$bankBalance}");
        $player->sendForm($form);
    }

    private static function depositMenu(FrostPlayer $player): void
    {
        $balance = EconomyAPI::getMoney($player);
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($balance) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    if (BankAPI::addToBalance($player, (int) $balance)) {
                        EconomyAPI::removeMoney($player, $balance, 'Bank Deposit');
                        Utils::playSound($player, 'Orb', 3, 2);
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.success', ['{amount}' => $balance]));

                        return;
                    }

                    $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.limit-reached'));
                    Utils::playSound($player, 'note.bass', 1.5, 3);

                    break;

                case 1:
                    if (BankAPI::addToBalance($player, (int) $balance / 2)) {
                        EconomyAPI::removeMoney($player, $balance / 2, 'Bank Deposit');
                        Utils::playSound($player, 'Orb', 3, 2);
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.success', ['{amount}' => $balance / 2]));

                        return;
                    }

                    $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.limit-reached'));
                    Utils::playSound($player, 'note.bass', 1.5, 3);

                    break;

                case 2:
                    self::customDepositMenu($player);

                    break;
            }
        });
        $form->setTitle('§l§o§n§g§rDeposit Money');
        $form->setContent("§r§7Current balance : §e{$balance}");
        $form->addButton("§lDEPOSIT ALL\n§l§d» §r§8Click To Deposit");
        $form->addButton("§lDEPOSIT HALF\n§l§d» §r§8Click To Deposit");
        $form->addButton("§lDEPOSIT CUSTOM\n§l§d» §r§8Click To Deposit");
        $player->sendForm($form);
    }

    private static function customDepositMenu(FrostPlayer $player): void
    {
        $balance = EconomyAPI::getMoney($player);
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($balance) {
            if (null === $data) {
                return;
            }

            $amount = $data[2];

            if (!is_numeric($amount)) {
                $amount = Utils::prefixToInt($data[2]);
            }

            if ($balance < $amount) {
                $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.insufficient'));
                Utils::playSound($player, 'note.bass', 1.5, 3);

                return;
            }

            if (BankAPI::addToBalance($player, (int) $amount)) {
                EconomyAPI::removeMoney($player, (int) $amount, 'Bank Deposit');
                Utils::playSound($player, 'Orb', 3, 2);
                $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.success', ['{amount}' => $amount]));

                return;
            }

            $player->sendMessage(LanguageAPI::translate($player, 'bank.deposit.limit-reached'));
            Utils::playSound($player, 'note.bass', 1.5, 3);
        });
        $form->setTitle('§c§u§s§t§o§m§rBank');
        $form->addHeader('Custom Deposit');
        $form->addDivider();
        $form->addInput('Amount to deposit', '§'.$balance);
        $form->addDivider();
        $form->addLabel("§r§7Current balance : §e{$balance}");
        $player->sendForm($form);
    }

    private static function updateMenu(FrostPlayer $player): void
    {
        $balance = EconomyAPI::getMoney($player);
        $nextLevel = BankAPI::getNextBankLevel($player);
        $name = BankAPI::getLevelInfo($nextLevel)['name'];
        $amount = BankAPI::getLevelInfo($nextLevel)['cost'][0];
        $item = BankAPI::getLevelInfo($nextLevel)['cost'][1];
        $collection = BankAPI::getLevelInfo($nextLevel)['collection'];
        $itemName = $item->getName();
        $itemCount = $item->getCount();
        $limit = BankAPI::getLevelInfo($nextLevel)['limit'];
        $maxInterest = BankAPI::getMaxInterestForPlayer($player);
        $interest = implode("\n", BankAPI::getLevelInfo(BankAPI::getBankLevel($player))['interest']);
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($balance, $name, $itemName, $amount, $item, $itemCount, $collection) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    if ($player->getSession()->getCollectionCount('Gold Ingot') < $collection) {
                        $player->sendMessage('You have insufficient gold collection.');
                        Utils::playSound($player, 'note.bass', 1.5, 3);

                        return;
                    }

                    if ($amount > $balance) {
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.upgrade.insufficient'));
                        Utils::playSound($player, 'note.bass', 1.5, 3);

                        return;
                    }

                    $totalInInv = 0;
                    foreach ($player->getInventory()->getContents() as $items) {
                        if ($items->getStateId() == $item->getStateId() && $items->getName() == $itemName) {
                            $totalInInv += $item->getCount();
                        }

                        if ($totalInInv < $itemCount) {
                            return;
                        }
                    }

                    if (BankAPI::upgradeBankAccount($player)) {
                        EconomyAPI::removeMoney($player, $amount, 'Bank Upgrade');
                        $player->getInventory()->removeItem($item);
                        Utils::playSound($player, 'Orb', 3, 2);
                        $player->sendMessage(LanguageAPI::translate($player, 'bank.upgrade.success', ['{name}' => $name]));

                        return;
                    }
            }
        });

        $collection = Utils::intToPrefix($collection);
        $form->setTitle('§l§o§n§g§rUpgrade Bank');
        $form->setContent(LanguageAPI::translate($player, 'bank.upgrade.content', ['{balance}' => $balance, '{name}' => $name, '{itemName}' => $itemName, '{itemCount}' => $itemCount, '{amount}' => $amount, '{limit}' => $limit, '{interest}' => $interest, '{maxInterest}' => $maxInterest, '{collection}' => $collection]));
        $form->addButton("§lUPGRADE BANK\n§l§d» §r§8Click To Upgrade");
        $player->sendForm($form);
    }

    private static function transactionsMenu(FrostPlayer $player): void
    {
        $transactions = BankAPI::getTransactions($player);
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::mainMenu($player);

                    break;
            }
        });
        $form->setTitle('§l§o§n§g§rTransactions');
        $form->setContent(implode("\n", $transactions));
        $form->addButton("§lBACK\n§l§d» §r§8Click To Go Back");
        $player->sendForm($form);
    }
}
