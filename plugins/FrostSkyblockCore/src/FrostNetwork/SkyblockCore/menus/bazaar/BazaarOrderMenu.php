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

class BazaarOrderMenu extends GUI
{
    private Item $item;

    public function __construct(FrostPlayer $frostPlayer, Item $item)
    {
        $this->item = $item;
        parent::__construct($frostPlayer, 'DoubleChest', LanguageAPI::translate($frostPlayer, 'bazaar.menu_title'));
    }

    public function Inventory(Inventory $inv, $frostPlayer): void
    {
        $inv->setItem(0, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(1, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(2, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(3, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(4, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(5, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(6, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(7, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(8, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(9, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(10, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(11, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(12, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(13, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(14, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(15, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(16, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(17, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(18, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $demand = BazaarAPI::getCheapestOffer($this->item, $frostPlayer);
        if (0 === $demand) {
            $demand = 'NO OFFERS';
        }
        $inv->setItem(19, VanillaBlocks::CHEST()->asItem()->setCustomName("§r §eInstantly Buy §r\n§r §7 §r\n§r §7Demanded: §e{$demand} §r"));
        $demand = BazaarAPI::getExpensiveOrder($this->item, $frostPlayer);
        if (0 === $demand) {
            $demand = 'NO ORDERS';
        }
        $inv->setItem(20, VanillaBlocks::HOPPER()->asItem()->setCustomName("§r §eInstantly Sell §r\n§r §7 §r\n§r §7Demanded: §e{$demand} §r"));
        $inv->setItem(21, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(22, $this->item);
        $inv->setItem(23, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $orderRanking = BazaarAPI::getOrdersRanking($this->item);
        $inv->setItem(24, VanillaItems::PAPER()->setCustomName("§r §eCreate Order §r\n§r §7 §r\n§r §aTop Orders §r\n{$orderRanking}"));
        $offerRanking = BazaarAPI::getOffersRanking($this->item);
        $inv->setItem(25, VanillaItems::PAPER()->setCustomName("§r §eCreate Offer §r\n§r §7 §r\n§r §aTop Offers §r\n{$offerRanking}"));
        $inv->setItem(26, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(27, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(28, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(29, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(30, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(31, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(32, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(33, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(34, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(35, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(36, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(37, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(38, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(39, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(40, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(41, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(42, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(43, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(44, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(45, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(46, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(47, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(48, VanillaItems::ARROW()->setCustomName("§r §cBack §r\n§r §7click to go back to the privious menu §r"));
        $inv->setItem(49, VanillaItems::REDSTONE_DUST()->setCustomName("§r §cExit §r\n§r §7click to exit the menu §r"));
        $inv->setItem(50, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(51, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(52, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(53, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::RED())->asItem()->setCustomName('§r §7 §r'));
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        if (19 === $transaction->getAction()->getSlot()) {
            $demand = BazaarAPI::getCheapestOffer($this->item, $frostPlayer);
            if (0 !== $demand) {
                new BazaarItemCountMenu($frostPlayer, $this->item, 'Order', $demand);
            } else {
                $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.no_offer_available'));
                $frostPlayer->removeCurrentWindow();
                Utils::playSound($frostPlayer, 'mob.villager.no');
            }
        } elseif (20 === $transaction->getAction()->getSlot()) {
            $demand = BazaarAPI::getExpensiveOrder($this->item, $frostPlayer);
            if (0 !== $demand) {
                new BazaarItemCountMenu($frostPlayer, $this->item, 'Offer', $demand);
            } else {
                $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.no_order_available'));
                $frostPlayer->removeCurrentWindow();
                Utils::playSound($frostPlayer, 'mob.villager.no');
            }
        } elseif (24 === $transaction->getAction()->getSlot()) {
            new BazaarItemCountMenu($frostPlayer, $this->item, 'Order');
        } elseif (25 === $transaction->getAction()->getSlot()) {
            new BazaarItemCountMenu($frostPlayer, $this->item, 'Offer');
        } elseif ("§r §cBack §r\n§r §7click to go back to the privious menu §r" === $itemOut->getCustomName()) {
            new BazaarMainMenu($frostPlayer);
        } elseif ("§r §cExit §r\n§r §7click to exit the menu §r" === $itemOut->getCustomName()) {
            $frostPlayer->removeCurrentWindow();
        }

        return $transaction->discard();
    }
}
