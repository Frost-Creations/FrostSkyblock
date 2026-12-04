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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class updateMenu extends GUI
{
    private BaseMinion $minion;

    public function __construct(FrostPlayer $frostPlayer, BaseMinion $minion)
    {
        $this->minion = $minion;
        parent::__construct($frostPlayer, 'DoubleChest', '§c§e§s§t§r2');
    }

    /**
     * @param mixed $action
     */
    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $action->getSlot();

        if (17 === $slot) {
            Utils::playSound($player, 'note.bass', 1.5, 3);
            $player->removeCurrentWindow();

            return $transaction->discard();
        }

        if (25 === $slot) {
            $this->minion->levelUP($player, $itemOut);
            $player->removeCurrentWindow();

            return $transaction->discard();
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $needItems = $this->minion->getHandler()::getItems($this->minion->getTargetId(), $this->minion->getLevel() + 1);
        $slotsforitem = [10, 11, 12, 19, 21, 28, 29, 30];

        foreach ($slotsforitem as $slot) {
            $inv->setItem($slot, clone $needItems);
        }

        $inv->setItem(20, $this->minion->getEggItem($this->minion->getLevel()));
        $inv->setItem(25, $this->minion->getEggItem($this->minion->getLevel() + 1));
        $inv->setItem(17, API::getItem(CustomItemIds::INV)->setCustomName('§cClose'));
    }
}
