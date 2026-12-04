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
use FrostNetwork\SkyblockCore\api\trades\TradesAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\menus\items\SkyblockMenu;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class TradesViewMenu extends GUI
{
    private array $slots = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 18, 27, 36, 45, 17, 26, 35, 44, 53, 46, 47, 48, 49, 50, 51, 52];

    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', 'Trade View');
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();
        $id = $transaction->getItemClicked()->getNamedTag()->getString('id', '');

        assert($player instanceof FrostPlayer);

        if (48 === $slot) {
            $player->removeCurrentWindow();
            SkyblockMenu::send($player);

            return $transaction->discard();
        }

        if (49 === $slot) {
            $transaction->getPlayer()->removeCurrentWindow();

            return $transaction->discard();
        }

        if ('' !== $id) {
            new ItemTradeMenu(TradesAPI::getById($id), $player);
        }

        return $transaction->discard();
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        foreach ($this->slots as $slot) {
            $inv->setItem($slot, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::GRAY())->asItem()->setCustomName(' '));
        }

        $session = $frostPlayer->getSession();
        $ids = $session->getAllUnlockedRecipesIdentifiers();
        foreach (TradesAPI::getAll() as $trade) {
            if (in_array($trade->getId(), $ids)) {
                $inv->addItem($trade->getViewItem());
            } else {
                $inv->addItem($this->getNotUnlockedItem());
            }
        }

        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo back')->setLore(['§r§7To SkyBlock Menu']));
        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));
    }

    public function getNotUnlockedItem(): Item
    {
        $item = API::getItem(CustomItemIds::LOCK);
        $item->setCustomName('§r§c???');
        $item->setLore([
            '§r§7Progress through your item',
            '§r§7collections and explore the',
            '§r§7world to unlock new trades',
        ]);
        $item->getNamedTag()->setString('uniqueid', uniqid());

        return $item;
    }
}
