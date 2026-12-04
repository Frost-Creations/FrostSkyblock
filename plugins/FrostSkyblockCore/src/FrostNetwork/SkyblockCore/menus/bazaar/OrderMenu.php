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

namespace FrostNetwork\SkyblockCore\menus\bazaar;

use FrostNetwork\SkyblockCore\api\bazaar\BazaarAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class OrderMenu extends GUI
{
    private Item $item;

    public function __construct(FrostPlayer $frostPlayer, Item $item)
    {
        $this->item = $item;
        parent::__construct($frostPlayer, 'DoubleChest', LanguageAPI::translate($frostPlayer, 'bazaar.order_menu_title'));
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $lightBlueFiller = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_GRAY)->asItem()->setCustomName('§r §7 §r');
        $redFiller = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED)->asItem()->setCustomName('§r §7 §r');

        for ($i = 0; $i <= 44; ++$i) {
            if ($i <= 17 || 20 === $i || 22 === $i || 24 === $i || ($i >= 26 && $i <= 44)) {
                $inv->setItem($i, $lightBlueFiller);
            }
        }

        for ($i = 45; $i <= 53; ++$i) {
            if ($i <= 47 || $i >= 50) {
                $inv->setItem($i, $redFiller);
            }
        }

        $top = BazaarAPI::getExpensiveOrder($this->item, $frostPlayer);
        if (0 === $top) {
            $inv->setItem(19, VanillaItems::GOLD_NUGGET()->setCustomName("§r §eSame As The Top §r\n§r §7 §r\n§r §6Per Unit: §eNO ORDERS §r"));
        } else {
            $inv->setItem(19, VanillaItems::GOLD_NUGGET()->setCustomName("§r §eSame As The Top §r\n§r §7 §r\n§r §6Per Unit: §e{$top} §r\n§r §7 §r\n§r §6Total: §e".$top * $this->item->getCount()));
        }
        $top = BazaarAPI::getExpensiveOrder($this->item, $frostPlayer);
        if (0 === $top) {
            $inv->setItem(21, VanillaItems::GOLD_INGOT()->setCustomName("§r §eBeat The Top With + 1 §r\n§r §7 §r\n§r §6Per Unit: §eNO ORDERS §r"));
        } else {
            ++$top;
            $inv->setItem(21, VanillaItems::GOLD_INGOT()->setCustomName("§r §eBeat The Top With + 1 §r\n§r §7 §r\n§r §6Per Unit: §e".$top." §r\n§r §6Total: §e".$top * $this->item->getCount()));
        }
        $demand = BazaarAPI::getCheapestOffer($this->item, $frostPlayer);
        if (0 === $demand) {
            $demand = 'NO OFFERS';
        }
        $inv->setItem(23, VanillaBlocks::GOLD()->asItem()->setCustomName("§r §eMost Demanded §r\n§r §7 §r\n§r §6Per Unit: §e{$demand} §r"));
        $inv->setItem(25, VanillaBlocks::OAK_SIGN()->asItem()->setCustomName('§r §eCustom §r'));
        $inv->setItem(48, VanillaItems::ARROW()->setCustomName("§r §cBack §r\n§r §7click to go back to the privious menu §r"));
        $inv->setItem(49, VanillaItems::REDSTONE_DUST()->setCustomName("§r §cExit §r\n§r §7click to exit the menu §r"));
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $orders = BazaarAPI::getOrderCount($frostPlayer);

        if (19 === $transaction->getAction()->getSlot()) {
            $top = BazaarAPI::getExpensiveOrder($this->item, $frostPlayer);
            if (0 !== $top) {
                $balance = EconomyAPI::getMoney($frostPlayer);
                if (is_numeric($balance)) {
                    if ($balance >= ($top * $this->item->getCount())) {
                        if ($orders < 5) {
                            EconomyAPI::removeMoney($frostPlayer, $top * $this->item->getCount(), 'Bazaar Order');
                            BazaarAPI::createOrder($frostPlayer, $this->item, $top);
                            $frostPlayer->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$this->item->getName(), $top], LanguageAPI::translate($frostPlayer, 'bazaar.order_created')));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'Orb', 2, 2);
                        } else {
                            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.max_orders_reached'));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'mob.villager.no');
                        }
                    } else {
                        $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
                        $frostPlayer->removeCurrentWindow();
                        Utils::playSound($frostPlayer, 'mob.villager.no');
                    }
                } else {
                    $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
                    $frostPlayer->removeCurrentWindow();
                    Utils::playSound($frostPlayer, 'mob.villager.no');
                }
            }
        } elseif (21 === $transaction->getAction()->getSlot()) {
            $top = BazaarAPI::getExpensiveOrder($this->item, $frostPlayer);
            if (0 !== $top && $top + 1 <= 10000000) {
                $balance = EconomyAPI::getMoney($frostPlayer);
                if (is_numeric($balance)) {
                    ++$top;
                    if ($balance >= ($top * $this->item->getCount())) {
                        if ($orders < 5) {
                            EconomyAPI::removeMoney($frostPlayer, $top * $this->item->getCount(), 'Bazaar Order');
                            BazaarAPI::createOrder($frostPlayer, $this->item, $top);
                            $frostPlayer->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$this->item->getName(), $top], LanguageAPI::translate($frostPlayer, 'bazaar.order_created')));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'Orb', 2, 2);
                        } else {
                            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.max_orders_reached'));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'mob.villager.no');
                        }
                    } else {
                        $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
                        $frostPlayer->removeCurrentWindow();
                        Utils::playSound($frostPlayer, 'mob.villager.no');
                    }
                } else {
                    $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
                    $frostPlayer->removeCurrentWindow();
                    Utils::playSound($frostPlayer, 'mob.villager.no');
                }
            }
        } elseif (23 === $transaction->getAction()->getSlot()) {
            $demand = BazaarAPI::getCheapestOffer($this->item, $frostPlayer);
            if (PHP_INT_MAX !== $demand) {
                $balance = EconomyAPI::getMoney($frostPlayer);
                if (is_numeric($balance)) {
                    if ($balance >= ($demand * $this->item->getCount())) {
                        if ($orders < 5) {
                            EconomyAPI::removeMoney($frostPlayer, $demand * $this->item->getCount(), 'Bazaar Order');
                            BazaarAPI::createOrder($frostPlayer, $this->item, $demand);
                            $frostPlayer->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$this->item->getName(), $demand], LanguageAPI::translate($frostPlayer, 'bazaar.order_created')));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'Orb', 2, 2);
                        } else {
                            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.max_orders_reached'));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'mob.villager.no');
                        }
                    } else {
                        $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
                        $frostPlayer->removeCurrentWindow();
                        Utils::playSound($frostPlayer, 'mob.villager.no');
                    }
                } else {
                    $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
                    $frostPlayer->removeCurrentWindow();
                    Utils::playSound($frostPlayer, 'mob.villager.no');
                }
            }
        } elseif ('§r §eCustom §r' === $itemOut->getCustomName()) {
            $frostPlayer->removeCurrentWindow();
            Utils::executeLater(function () use ($frostPlayer) {
                bazaarUIMenu::CustomBazaarPrice($frostPlayer, $this->item, 'Order');
            }, 10);
        } elseif ("§r §cBack §r\n§r §7click to go back to the privious menu §r" === $itemOut->getCustomName()) {
            new BazaarOrderMenu($frostPlayer, $this->item);
        } elseif ("§r §cExit §r\n§r §7click to exit the menu §r" === $itemOut->getCustomName()) {
            $frostPlayer->removeCurrentWindow();
        }

        return $transaction->discard();
    }
}
