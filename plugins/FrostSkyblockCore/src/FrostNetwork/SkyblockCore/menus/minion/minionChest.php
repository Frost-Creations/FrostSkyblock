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

namespace FrostNetwork\SkyblockCore\menus\minion;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\SimpleInventory;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;

class minionChest extends GUI
{
    public array $name = [
        7 => '§mc§c§f§a§mc1',
        14 => '§mc§c§f§a§mc2',
        21 => '§mc§c§f§a§mc3',
    ];
    private SimpleInventory $inventory;

    public function __construct(FrostPlayer $frostPlayer, SimpleInventory $inventory, int $slots)
    {
        $this->inventory = $inventory;

        parent::__construct($frostPlayer, 'SingleChest', $this->name[$slots]);
    }

    /**
     * @param mixed $action
     */
    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $item = $transaction->getIn();
        $itemOut = $transaction->getOut();

        if ($item instanceof Item || $item instanceof ItemBlock) {
            return $transaction->discard();
        }

        $this->inventory->removeItem($itemOut);

        return $transaction->continue();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        foreach (array_reverse($this->inventory->getContents(), true) as $slot => $items) {
            $inv->addItem($items);
        }
    }
}
