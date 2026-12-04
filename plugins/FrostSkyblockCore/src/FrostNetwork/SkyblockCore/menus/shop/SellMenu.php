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

namespace FrostNetwork\SkyblockCore\menus\shop;

use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\ShopAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class SellMenu extends GUI
{
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', 'Sell Menu');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $inv->clearAll();
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        return $transaction->continue();
    }

    public function closeListener(FrostPlayer $player, Inventory $inventory): void
    {
        $items = $inventory->getContents();
        $totalValue = 0;
        $soldItems = [];
        $inventory->clearAll();

        foreach ($items as $item) {
            $rawName = preg_replace('/§[a-f0-9klmnor]/i', '', $item->getName());
            $price = ShopAPI::getItemSellPrice()[$rawName] ?? null;

            if (null !== $price) {
                $count = $item->getCount();
                $totalValue += $price * $count;
                $soldItems[] = $item->getName().' x'.$count;
                if (in_array($rawName, ShopAPI::isLimitedItem(), true)) {
                    ShopAPI::increaseItemLimit($player->getUniqueId()->toString(), $rawName, $count);
                }
            } else {
                $player->getInventory()->addItem($item);
            }
        }

        if ($totalValue > 0) {
            $soldItemsName = implode(', ', $soldItems);
            EconomyAPI::addMoney($player, $totalValue, 'Shop Sale of: '.$soldItemsName);
            Utils::playSound($player, 'entity.villager.trade', 2);
            $player->sendMessage("§aYou have sold your items for §6{$totalValue} §acoins.");
        } else {
            $player->sendMessage('§cNo sellable items found!');
        }
    }
}
