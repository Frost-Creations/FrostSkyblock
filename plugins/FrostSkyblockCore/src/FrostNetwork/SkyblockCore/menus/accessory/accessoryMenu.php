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

namespace FrostNetwork\SkyblockCore\menus\accessory;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\accessorys\accessoryItem;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class accessoryMenu extends GUI
{
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', '§mc§c§f§a§acsbgl');
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        if ($itemIn instanceof accessoryItem) {
            $itemIn->onActive($frostPlayer);

            return $transaction->continue();
        }

        if ($itemOut instanceof accessoryItem) {
            $itemOut->onDeactivate($frostPlayer);

            return $transaction->continue();
        }

        if (36 === $action->getSlot()) {
            Utils::playSound($frostPlayer, 'note.bass', 1.5, 3);
            $frostPlayer->removeCurrentWindow();

            return $transaction->discard();
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        $items = $inv->getContents();
        $accessorys = [];

        foreach ($items as $item) {
            if ($item instanceof accessoryItem) {
                $accessorys[] = Utils::encodeSingleItemToB64($item);
            }
        }

        $frostPlayer->getSession()->addAccessory($accessorys);
        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        for ($i = 0; $i <= 53; ++$i) {
            $inv->setItem($i, API::getItem(CustomItemIds::LOCK));
        }

        for ($i = 2; $i < $frostPlayer->getSession()->getAccessoriesSlots() + 2; ++$i) {
            $inv->setItem($i, VanillaItems::AIR());
        }

        $inv->setItem(36, API::getItem(CustomItemIds::INV)->setCustomName('§r§cClose')->setLore([]));

        $contents = $frostPlayer->getSession()->getAccessories();
        foreach ($contents as $item) {
            $inv->addItem(Utils::decodeSingleItemFromB64($item));
        }
    }
}
