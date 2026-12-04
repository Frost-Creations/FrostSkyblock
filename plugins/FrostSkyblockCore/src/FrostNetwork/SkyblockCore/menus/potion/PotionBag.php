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

namespace FrostNetwork\SkyblockCore\menus\potion;

use FrostNetwork\SkyblockCore\api\PotionBagAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;

class PotionBag extends GUI
{
    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'SingleChest', '§mc§c§f§a§pbg');
    }

    /**
     * @param mixed $action
     */
    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $itemInId = $itemIn->getTypeId();
        $itemOutId = $itemOut->getTypeId();
        $slot = $action->getSlot();
        $potions = [ItemTypeIds::POTION, ItemTypeIds::SPLASH_POTION, -10000];

        $slots = [0, 1, 2, 3, 4, 5, 6];

        if (in_array($slot, $slots) && in_array($itemOutId, $potions) && in_array($itemInId, $potions)) {
            return $transaction->continue();
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        $array = [];
        for ($i = 0; $i < 7; ++$i) {
            $array[] = $inv->getItem($i);
        }

        PotionBagAPI::setPotionInv($frostPlayer, $array);
        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $contents = PotionBagAPI::getPotionInv($frostPlayer);
        if (is_null($contents)) {
            return;
        }

        for ($i = 0; $i < 7; ++$i) {
            if (!array_key_exists($i, $contents)) {
                continue;
            }
            $inv->setItem($i, $contents[$i]);
        }
    }
}
