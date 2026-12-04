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

namespace FrostNetwork\SkyblockCore\menus;

use FrostNetwork\SkyblockCore\FrostPlayer;
use muqsit\invmenu\InvMenu;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use muqsit\invmenu\type\InvMenuTypeIds;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\player\Player;

abstract class GUI
{
    protected FrostPlayer $frostPlayer;
    protected string $type;
    protected InvMenu $menu;

    public function __construct(FrostPlayer $frostPlayer, string $type, string $name = '')
    {
        $this->type = $type;
        $this->frostPlayer = $frostPlayer;

        $this->frostPlayer->removeCurrentWindow();

        $this->menu = match ($type) {
            'DoubleChest' => InvMenu::create(InvMenuTypeIds::TYPE_DOUBLE_CHEST),
            default => InvMenu::create(InvMenuTypeIds::TYPE_CHEST)
        };

        $this->menu->getInventory()->clearAll();
        $this->menu->setName($name);

        $this->menu->setListener(
            function (InvMenuTransaction $transaction): InvMenuTransactionResult {
                $player = $transaction->getPlayer();
                if (!$player instanceof FrostPlayer) {
                    return $transaction->discard();
                }

                return $this->transactionListener(
                    $player,
                    $transaction->getIn(),
                    $transaction->getOut(),
                    $transaction->getAction(),
                    $transaction
                );
            }
        );

        $this->menu->setInventoryCloseListener(
            function (Player $player, Inventory $inv): void {
                if ($player instanceof FrostPlayer) {
                    $this->closeListener($player, $inv);
                }
            }
        );

        $this->Inventory($this->menu->getInventory(), $this->frostPlayer);
        $this->display();
    }

    public function getInventory(): Inventory
    {
        return $this->menu->getInventory();
    }

    public function transactionListener(
        FrostPlayer $player,
        Item $itemIn,
        Item $itemOut,
        $action,
        InvMenuTransaction $transaction
    ): InvMenuTransactionResult {
        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $player, Inventory $inventory): void {}

    abstract public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void;

    public function display(): void
    {
        if ($this->frostPlayer->isOnline()) {
            $this->menu->send($this->frostPlayer);
        }
    }

    public function setName(string $name): void
    {
        $this->menu->setName($name);
    }
}
