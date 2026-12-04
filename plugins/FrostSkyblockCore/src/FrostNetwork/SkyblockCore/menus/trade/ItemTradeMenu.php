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

namespace FrostNetwork\SkyblockCore\menus\trade;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\trades\Trade;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class ItemTradeMenu extends GUI
{
    private array $slots = [
        20 => 1,
        21 => 5,
        22 => 10,
        23 => 32,
        24 => 64,
    ];

    public function __construct(private readonly Trade $trade, FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', 'Trade Menu');
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();

        if (49 === $slot) {
            $player->removeCurrentWindow();

            return $transaction->discard();
        }

        if (48 === $slot) {
            new TradesViewMenu($player);

            return $transaction->discard();
        }

        if (isset($this->slots[$slot])) {
            $count = $this->slots[$slot];

            $itemNeeded = $this->trade->getInput()->setCount($this->trade->getInput()->getCount() * $count);

            if (!$player->getInventory()->contains($itemNeeded)) {
                $player->sendMessage("§cYou don't have enough items to execute this trade!");
                $player->removeCurrentWindow();

                return $transaction->discard();
            }

            $player->getInventory()->removeItem($itemNeeded);
            API::giveItemsToPlayer($player, $itemNeeded);
        }

        return $transaction->discard();
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        for ($i = 0; $i <= 53; ++$i) {
            $inv->setItem($i, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::GRAY())->asItem()->setCustomName(' '));
        }

        foreach ($this->slots as $k => $v) {
            $inv->setItem($k, $this->trade->getViewItem($v));
        }

        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo back')->setLore(['§r§7To Trades']));
        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));
    }
}
