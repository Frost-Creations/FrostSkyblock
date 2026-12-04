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
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class ManageOrderMenu extends GUI
{
    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'DoubleChest', 'Manage Orders');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $orders = BazaarAPI::getOrders();
        $slot = 0;
        foreach ($orders as $orderId) {
            if ($slot >= 54) {
                break;
            }
            $data = BazaarAPI::getOrderData($orderId);
            if (null === $data) {
                continue;
            }
            $customerID = $data['customerID'];
            if ($customerID !== $frostPlayer->getUniqueId()->toString()) {
                continue;
            }
            $item = Utils::decodeSingleItemFromB64($data['item']);
            $price = $data['price'];
            $bought = $data['bought'];
            $count = $item->getCount() - $bought;
            $lore = [
                '§r§7━━━━━━━━━━━━━━━',
                "§r§7Progress: §e{$bought}§7/§e{$item->getCount()}",
                '§r§7━━━━━━━━━━━━━━━',
                "§r§7Price Per Unit: §e{$price}",
                '§r§7Total: §e'.($price * $item->getCount()),
                '§r§7━━━━━━━━━━━━━━━',
            ];
            if ($count === $item->getCount()) {
                $lore[] = '§r§7Click to cancel';
            } elseif (0 === $count) {
                $lore[] = '§r§7Click to claim';
            }
            $itemObj = $item->setLore($lore);
            $inv->setItem($slot, $itemObj);
            ++$slot;
        }
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $itemOutName = $transaction->getOut()->getCustomName();
        if ('§r §7 §r' === $itemOutName) {
            return $transaction->discard();
        }

        $orders = BazaarAPI::getOrders();
        foreach ($orders as $orderId) {
            $data = BazaarAPI::getOrderData($orderId);
            if (null === $data || $data['customerID'] !== $frostPlayer->getUniqueId()->toString()) {
                continue;
            }
            $item = Utils::decodeSingleItemFromB64($data['item']);
            $price = $data['price'];
            $count = $item->getCount() - $data['bought'];
            if (!$itemOut->equals($item->setCount($count))) {
                continue;
            }

            if ($count === $item->getCount()) {
                $this->cancelOrder($frostPlayer, $orderId, $itemOut->getName(), $price * $count);
            } elseif (0 === $count) {
                $this->claimOrder($frostPlayer, $orderId, $item, $count, $data['bought']);
            }

            break;
        }

        return $transaction->discard();
    }

    private function cancelOrder(FrostPlayer $player, string $orderId, string $itemName, int $refundAmount): void
    {
        EconomyAPI::addMoney($player, $refundAmount, 'Bazaar Order Cancel');
        $redis = BazaarAPI::getDatabase()->getRedis();
        $redis->srem('bazaar:orders', $orderId);
        $redis->del("bazaar:order:{$orderId}");
        $player->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$itemName, $refundAmount], LanguageAPI::translate($player, 'bazaar.order_cancelled')));
        $player->removeCurrentWindow();
        Utils::playSound($player, 'Orb', 2, 2);
    }

    private function claimOrder(FrostPlayer $player, string $orderId, Item $item, int $count, int $bought): void
    {
        $inventory = $player->getInventory();
        $availableSpace = $this->calculateAvailableSpace($inventory);

        if ($availableSpace >= $count) {
            $claimItem = clone $item;
            $claimItem->setCount($count);
            if ($inventory->canAddItem($claimItem)) {
                $inventory->addItem($claimItem);
                $this->removeOrder($orderId);
                $player->sendMessage(LanguageAPI::translate($player, 'bazaar.order_claimed'));
                Utils::playSound($player, 'Orb', 2, 2);
            } else {
                $player->sendMessage(LanguageAPI::translate($player, 'bazaar.inventory_full'));
                Utils::playSound($player, 'mob.villager.no');
            }
        } else {
            $claimCount = $availableSpace;
            $claimItem = clone $item;
            $claimItem->setCount($claimCount);
            if ($inventory->canAddItem($claimItem)) {
                $inventory->addItem($claimItem);
                $redis = BazaarAPI::getDatabase()->getRedis();
                $redis->hset("bazaar:order:{$orderId}", 'bought', $bought + $claimCount);
                $player->sendMessage(LanguageAPI::translate($player, 'bazaar.order_claimed'));
                Utils::playSound($player, 'Orb', 2, 2);
            } else {
                $player->sendMessage(LanguageAPI::translate($player, 'bazaar.inventory_full'));
                Utils::playSound($player, 'mob.villager.no');
            }
        }
        $player->removeCurrentWindow();
    }

    private function calculateAvailableSpace(Inventory $inventory): int
    {
        $slots = 0;
        for ($i = 0; $i < $inventory->getSize(); ++$i) {
            if ($inventory->isSlotEmpty($i)) {
                ++$slots;
            }
        }

        return $slots * 64;
    }

    private function removeOrder(string $orderId): void
    {
        $redis = BazaarAPI::getDatabase()->getRedis();
        $redis->srem('bazaar:orders', $orderId);
        $redis->del("bazaar:order:{$orderId}");
    }
}
