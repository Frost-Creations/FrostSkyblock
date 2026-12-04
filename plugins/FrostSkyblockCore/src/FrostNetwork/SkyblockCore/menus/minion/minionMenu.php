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
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\minionItems\CustomSkin;
use FrostNetwork\SkyblockCore\items\minionItems\MinionItems;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\item\VanillaItems;

class minionMenu extends GUI
{
    public array $name = [
        1 => '§m§e§e§c§m1',
        2 => '§m§e§e§c§m2',
        3 => '§m§e§e§c§m3',
        4 => '§m§e§e§c§m4',
        5 => '§m§e§e§c§m5',
        6 => '§m§e§e§c§m6',
        7 => '§m§e§e§c§m7',
        8 => '§m§e§e§c§m8',
        9 => '§m§e§e§c§m9',
        10 => '§m§e§e§c§m10',
        11 => '§m§e§e§c§m11',
    ];
    private BaseMinion $minion;

    public function __construct(FrostPlayer $frostPlayer, BaseMinion $minion)
    {
        $this->minion = $minion;
        $name = $this->name[$minion->getLevel()] ?? '§m§e§e§c§m2';
        parent::__construct($frostPlayer, 'DoubleChest', $name);
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $item = $transaction->getIn();
        $inv = $action->getInventory();
        $slot = $action->getSlot();
        $minioninventory = $this->minion->getMinionInventory();

        $array_1 = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14];
        $array_2 = [21, 19];
        $slot = $transaction->getAction()->getSlot();
        if (in_array($slot, $array_1)) {
            $inv->removeItem($itemOut);
            $minioninventory->removeItem($itemOut);
            API::giveItemsToPlayer($player, $itemOut, true, true);
        }

        if (in_array($slot, $array_2)) {
            $isMinionItem = $item instanceof MinionItems;
            $isMinionOut = $itemOut instanceof MinionItems;

            if ($isMinionItem) {
                $this->minion->addUpdate($slot, $item);
            } elseif ($isMinionOut) {
                $this->minion->addUpdate($slot, 'Null');
            } else {
                $transaction->discard();

                return $transaction->discard();
            }

            return $transaction->continue();
        }

        switch ($slot) {
            case 49:
                foreach (array_reverse($minioninventory->getContents(), true) as $slot => $items) {
                    API::giveItemsToPlayer($player, $items, true, true);
                    $minioninventory->removeItem($items);
                    Utils::playSound($player, 'random.pop', 1.5, 3);
                    $inv->removeItem($items);
                }

                break;

            case 46:
                $this->minion->removeMinion($player);
                $player->removeCurrentWindow();

                break;

            case 52:
                $player->removeCurrentWindow();
                if ($this->minion->getLevel() < 11) {
                    new updateMenu($player, $this->minion);
                } else {
                    $player->sendMessage(LanguageAPI::Translate($player, 'max-minion'));
                    Utils::playSound($player, 'note.bass', 1.5, 3);
                }

                break;

            case 17:
                Utils::playSound($player, 'note.bass', 1.5, 3);
                $player->removeCurrentWindow();

                break;

            case 28:
                $existingFuel = $this->minion->getFuel();
                if ('Null' === $existingFuel) {
                    $items = ['Coal', 'Coal Block', 'Enchanted Coal', 'Enchanted CharCoal', 'Enchanted Lava Bucket'];
                    $rawName = preg_replace('/§[a-f0-9klmnor]/i', '', $item->getName());

                    if (in_array($rawName, $items, true)) {
                        Utils::executeLater(function () use ($inv, $item): void {
                            $inv->setItem(28, $item);
                        }, 3);

                        $this->minion->addFuel($item);

                        return $transaction->continue();
                    }
                }

                if ($itemOut instanceof Item || $itemOut instanceof ItemBlock) {
                    return $transaction->discard();
                }

                break;

            case 16:
                $existingskin = $this->minion->getCustomskin();
                if ('Null' === $existingskin) {
                    if ($item instanceof CustomSkin) {
                        $item->setSkin($this->minion, $item);

                        return $transaction->continue();
                    }
                }

                if ($itemOut instanceof CustomSkin) {
                    $itemOut->removeSkin($this->minion);

                    return $transaction->continue();
                }

                break;
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $inv->setItem(46, API::getItem(CustomItemIds::REMOVE)->setCustomName('§r §cRemove §r'));
        $inv->setItem(17, API::getItem(CustomItemIds::INV)->setCustomName('§cclose')->setLore([]));
        $inv->setItem(49, API::getItem(CustomItemIds::COLLECT)->setCustomName('§r §eCollect-All §r'));
        $inv->setItem(52, API::getItem(CustomItemIds::UPDATE)->setCustomName('§r §aUpgrade Minion'));
        foreach (array_reverse($this->minion->getMinionInventory()->getContents(), true) as $slot => $items) {
            $inv->addItem($items);
        }
        $inv->setItem(19, VanillaItems::AIR());
        $inv->setItem(28, VanillaItems::AIR());
        $Upgrades = $this->minion->getUpgrades();
        if ('Null' !== $Upgrades[0]) {
            $item = Utils::decodeSingleItemFromB64($Upgrades[0]);
            $inv->setItem(21, $item);
        }
        if ('Null' !== $Upgrades[1]) {
            $item = Utils::decodeSingleItemFromB64($Upgrades[1]);
            $inv->setItem(19, $item);
        }
        if ('Null' !== $this->minion->getFuel()) {
            $item = Utils::decodeSingleItemFromB64($this->minion->getFuel());
            $inv->setItem(28, $item);
        }
        if ('Null' !== $this->minion->getCustomskin()) {
            $item = Utils::decodeSingleItemFromB64($this->minion->getCustomskin());
            $inv->setItem(16, $item);
        }
    }
}
