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

class BazaarItemCountMenu extends GUI
{
    private Item $item;
    private string $bazaarType;
    private int $demand;

    public function __construct(FrostPlayer $frostPlayer, Item $item, string $type, int $demand = -1)
    {
        $this->item = $item;
        $this->bazaarType = $type;
        $this->demand = $demand;
        parent::__construct($frostPlayer, 'Chest', LanguageAPI::translate($frostPlayer, 'bazaar.count_menu_title'));
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $filler = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_GRAY)->asItem()->setCustomName('§r §7 §r');
        $chest = VanillaBlocks::CHEST()->asItem()->setCustomName('§r §eWhole-Inventory §r');
        $book = VanillaItems::BOOK()->setCustomName('§r §eCustom §r');

        $singleItem = clone $this->item;
        $inv->setItem(10, $singleItem->setCount(1)->setLore(array_merge($singleItem->getLore(), ['§r§7━━━━━━━━━━━━━━━', '§r§7Count: §e1x', '§r§7━━━━━━━━━━━━━━━'])));

        $maxStackItem = clone $this->item;
        $inv->setItem(12, $maxStackItem->setCount($maxStackItem->getMaxStackSize())->setLore(array_merge($maxStackItem->getLore(), ['§r§7━━━━━━━━━━━━━━━', '§r§7Count: §e'.$maxStackItem->getMaxStackSize().'x', '§r§7━━━━━━━━━━━━━━━'])));

        $inv->setItem(14, $chest);
        $inv->setItem(16, $book);

        for ($i = 0; $i <= 26; ++$i) {
            if (!in_array($i, [10, 12, 14, 16])) {
                $inv->setItem($i, $filler);
            }
        }
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $itemOutName = $transaction->getOut()->getCustomName();

        if ($this->isItemCountClick($transaction)) {
            $this->handleItemCountSelection($frostPlayer, $itemOut);
        } elseif ('§r §eWhole-Inventory §r' === $itemOutName) {
            $this->handleWholeInventorySelection($frostPlayer);
        } elseif (16 === $transaction->getAction()->getSlot()) {
            $this->handleCustomSelection($frostPlayer);
        }

        return $transaction->discard();
    }

    private function isItemCountClick(InvMenuTransaction $transaction): bool
    {
        $itemOutId = $transaction->getOut()->getVanillaName();
        $itemOutName = $transaction->getOut()->getCustomName();

        return $itemOutId === $this->item->getVanillaName() && '§r §7 §r' !== $itemOutName;
    }

    private function handleItemCountSelection(FrostPlayer $frostPlayer, Item $itemOut): void
    {
        $count = $itemOut->getCount();
        $this->item->setCount($count);

        if (-1 === $this->demand) {
            $this->openNextMenu($frostPlayer);

            return;
        }

        if ('Order' === $this->bazaarType) {
            $this->processOrder($frostPlayer, $count);
        } elseif ('Offer' === $this->bazaarType) {
            $this->processOffer($frostPlayer, $count);
        }
    }

    private function handleWholeInventorySelection(FrostPlayer $frostPlayer): void
    {
        $count = $this->calculateWholeInventoryCount($frostPlayer);
        if ($count <= 0) {
            return;
        }

        $this->item->setCount($count);

        if (-1 === $this->demand) {
            $this->openNextMenu($frostPlayer);

            return;
        }

        if ('Order' === $this->bazaarType) {
            $this->processOrder($frostPlayer, $count);
        } elseif ('Offer' === $this->bazaarType) {
            $this->processOffer($frostPlayer, $count);
        }
    }

    private function handleCustomSelection(FrostPlayer $frostPlayer): void
    {
        $frostPlayer->removeCurrentWindow();
        bazaarUIMenu::InstantItemCountMenu($frostPlayer, $this->item, $this->demand, $this->bazaarType);
    }

    private function calculateWholeInventoryCount(FrostPlayer $frostPlayer): int
    {
        $playerInventory = $frostPlayer->getInventory();

        if ('Order' === $this->bazaarType) {
            $emptySlots = 0;
            for ($i = 0; $i < $playerInventory->getSize(); ++$i) {
                if ($playerInventory->isSlotEmpty($i)) {
                    ++$emptySlots;
                }
            }

            return $emptySlots * $this->item->getMaxStackSize();
        }
        if ('Offer' === $this->bazaarType) {
            $matchingSlots = 0;
            for ($i = 0; $i < $playerInventory->getSize(); ++$i) {
                $invItem = $playerInventory->getItem($i);
                if ($this->item->getTypeId() === $invItem->getTypeId() && $this->item->getName() === $invItem->getName()) {
                    ++$matchingSlots;
                }
            }

            return $matchingSlots * $this->item->getMaxStackSize();
        }

        return 0;
    }

    private function processOrder(FrostPlayer $frostPlayer, int $count): void
    {
        $balance = EconomyAPI::getMoney($frostPlayer);
        if (!is_numeric($balance) || $balance < ($this->demand * $count)) {
            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_money'));
            $frostPlayer->removeCurrentWindow();
            Utils::playSound($frostPlayer, 'mob.villager.no');

            return;
        }

        $orders = BazaarAPI::getOrderCount($frostPlayer);
        if ($orders >= 5) {
            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.max_orders_reached'));
            $frostPlayer->removeCurrentWindow();
            Utils::playSound($frostPlayer, 'mob.villager.no');

            return;
        }

        EconomyAPI::removeMoney($frostPlayer, $this->demand * $count, 'Bazaar Order');
        BazaarAPI::createOrder($frostPlayer, $this->item, $this->demand);
        $frostPlayer->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$this->item->getName(), $this->demand], LanguageAPI::translate($frostPlayer, 'bazaar.order_created')));
        $frostPlayer->removeCurrentWindow();
        Utils::playSound($frostPlayer, 'Orb', 2, 2);
    }

    private function processOffer(FrostPlayer $frostPlayer, int $count): void
    {
        if (!BazaarAPI::hasItem($this->item->setCount($count), $frostPlayer->getInventory(), true)) {
            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.not_enough_items'));
            $frostPlayer->removeCurrentWindow();
            Utils::playSound($frostPlayer, 'mob.villager.no');

            return;
        }

        $offers = BazaarAPI::getOfferCount($frostPlayer);
        if ($offers >= 5) {
            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'bazaar.max_offers_reached'));
            $frostPlayer->removeCurrentWindow();
            Utils::playSound($frostPlayer, 'mob.villager.no');

            return;
        }

        BazaarAPI::removeItem($frostPlayer, $this->item);
        BazaarAPI::createOffer($frostPlayer, $this->item, $this->demand);
        $frostPlayer->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$this->item->getName(), $this->demand], LanguageAPI::translate($frostPlayer, 'bazaar.offer_created')));
        $frostPlayer->removeCurrentWindow();
        Utils::playSound($frostPlayer, 'Orb', 2, 2);
    }

    private function openNextMenu(FrostPlayer $frostPlayer): void
    {
        if ('Order' === $this->bazaarType) {
            new OrderMenu($frostPlayer, $this->item);
        } elseif ('Offer' === $this->bazaarType) {
            new OfferMenu($frostPlayer, $this->item);
        }
    }
}
