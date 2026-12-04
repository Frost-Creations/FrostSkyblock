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

namespace FrostNetwork\SkyblockCore\menus\anvil;

use FrostNetwork\SkyblockCore\api\AnvilAPI;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaBow;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\world\sound\AnvilUseSound;

class Anvil extends GUI
{
    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'Chest', '§mc§c§f§a§anv');
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $inv = $action->getInventory();
        $slot = $action->getSlot();

        switch ($slot) {
            case 0:
            case 1:
                $this->updateAnvilMenu($inv);

                return $transaction->continue();

                break;

            case 4:
                if (-10000 === $itemOut->getTypeId()) {
                    return $transaction->discard();
                }

                $itemA = $inv->getItem(0);
                $itemB = $inv->getItem(1);

                $item = AnvilAPI::getAnvilResult($itemA, $itemB, $this->player)['item'];
                $xp = AnvilAPI::getAnvilResult($itemA, $itemB, $this->player)['cost'];

                if ($xp > $frostPlayer->getXpManager()->getXpLevel()) {
                    $frostPlayer->sendMessage('§cYou dont have enough xp to do this!');
                    Utils::playSound($frostPlayer, 'note.bass', 1.5, 3);
                    $frostPlayer->removeCurrentWindow();

                    return $transaction->discard();
                }

                if ($item instanceof VanillaBow || $item instanceof FrostItem) {
                    $item->updateDescription();
                }

                API::giveItemsToPlayer($frostPlayer, $item);
                $frostPlayer->getXpManager()->subtractXpLevels($xp);
                $frostPlayer->getWorld()->addSound($frostPlayer->getPosition(), new AnvilUseSound(), [$frostPlayer]);

                $air = VanillaBlocks::AIR()->asItem();
                $inv->setItem(0, $air);
                $inv->setItem(1, $air);

                $this->updateAnvilMenu($inv);

                return $transaction->discard();

                break;
        }

        return $transaction->discard();
    }

    public function updateAnvilMenu(Inventory $inv): void
    {
        Utils::executeLater(function () use ($inv): void {
            $itemA = $inv->getItem(0);
            $itemB = $inv->getItem(1);
            if (-10000 === $itemA->getTypeId() || -10000 === $itemB->getTypeId()) {
                $inv->setItem(4, VanillaBlocks::AIR()->asItem());

                return;
            }

            $result = AnvilAPI::getAnvilResult($itemA, $itemB, $this->player)['item'];
            $cost = AnvilAPI::getAnvilResult($itemA, $itemB, $this->player)['cost'];

            if ($result instanceof VanillaBow || $result instanceof FrostItem) {
                $result->updateDescription();
            }

            $lore = $result->getLore();
            $lore[] = ' ';
            $lore[] = "§r§cXP REQUIRED : {$cost}";
            $result->setLore($lore);
            $inv->setItem(4, $result);
        }, 1);
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        $anvilGrid = [0, 1];
        $playerInv = $frostPlayer->getInventory();
        $world = $frostPlayer->getWorld();
        $pos = $frostPlayer->getPosition();

        foreach ($anvilGrid as $anvilGridSlot) {
            $item = $inv->getItem($anvilGridSlot);
            if ($playerInv->canAddItem($item)) {
                $playerInv->addItem($item);
            } else {
                $world->dropItem($pos, $item);
            }
        }

        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void {}
}
