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
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;

class TradeMenu extends GUI
{
    private FrostPlayer $player1;
    private FrostPlayer $player2;
    private bool $itemsReturned = false;
    private bool $tradeAccepted = false;

    private bool $player1Inmenu = false;
    private bool $player2Inmenu = false;

    private array $currentTradeContents = [];

    private array $player1Slots = [0, 1, 2, 3, 9, 10, 11, 12, 18, 19, 20, 21, 27, 28, 29, 30, 36, 37, 38, 39];
    private array $player2Slots = [5, 6, 7, 8, 14, 15, 16, 17, 23, 24, 25, 26, 32, 33, 34, 35, 41, 42, 43, 44];
    private array $closeSlots = [46, 47, 48, 49, 50, 51, 52];

    public function __construct(FrostPlayer $player1, FrostPlayer $player2, private int $player1coin = 0, private int $player2coin = 0)
    {
        $this->player1 = $player1;
        $this->player2 = $player2;

        parent::__construct($player1, 'DoubleChest', '§3Trading');
        $this->menu->send($player2);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $this->rebuildInventory($inv);
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, $transaction): InvMenuTransactionResult
    {
        if (!$action instanceof SlotChangeAction) {
            return $transaction->discard();
        }

        if (($itemIn instanceof FrostItem || $itemIn instanceof FrostArmor) && $itemIn->isCoopSoulBond()) {
            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'trade.soulbound.deny'));

            return $transaction->discard();
        }

        $slot = $action->getSlot();
        $inv = $action->getInventory();
        $isPlayer1 = $frostPlayer->getName() === $this->player1->getName();
        $isPlayer2 = $frostPlayer->getName() === $this->player2->getName();
        $redstoneId = ItemTypeIds::fromBlockTypeId(VanillaBlocks::REDSTONE()->getTypeId());
        $emeraldId = ItemTypeIds::fromBlockTypeId(VanillaBlocks::EMERALD()->getTypeId());

        if ((46 === $slot && $isPlayer1) || (52 === $slot && $isPlayer2)) {
            $this->handleFormSwitch($frostPlayer, fn () => $this->openCoinsForm($frostPlayer));

            return $transaction->discard();
        }

        $acceptSlot = $isPlayer1 ? 45 : 53;
        $isAcceptButton = (45 === $slot || 53 === $slot);

        if ($isAcceptButton && ($isPlayer1 || $isPlayer2)) {
            if ($slot !== $acceptSlot) {
                return $transaction->discard();
            }

            $currentBlockId = $itemOut->getTypeId();

            $this->currentTradeContents = $inv->getContents();

            if ($currentBlockId === $redstoneId) {
                $inv->setItem($acceptSlot, VanillaBlocks::EMERALD()->asItem()->setCustomName('§aAccepted'));
            } elseif ($currentBlockId === $emeraldId) {
                $inv->setItem($acceptSlot, VanillaBlocks::REDSTONE()->asItem()->setCustomName('§cAccept Trade'));
            }

            if ($inv->getItem(45)->getTypeId() === $emeraldId && $inv->getItem(53)->getTypeId() === $emeraldId) {
                if (!$this->tradeAccepted) {
                    $this->tradeAccepted = true;
                    $this->completeTrade($inv);
                }
            } else {
                $this->tradeAccepted = false;
            }

            return $transaction->discard();
        }

        $isP1Slot = in_array($slot, $this->player1Slots);
        $isP2Slot = in_array($slot, $this->player2Slots);

        if ($inv->getItem(45)->getTypeId() === $emeraldId || $inv->getItem(53)->getTypeId() === $emeraldId) {
            $frostPlayer->sendMessage(LanguageAPI::translate($frostPlayer, 'trade.locked'));

            return $transaction->discard();
        }

        if ($isP1Slot && $isPlayer1 || $isP2Slot && $isPlayer2) {
            if ($inv->getItem(45)->getTypeId() === $emeraldId) {
                $inv->setItem(45, VanillaBlocks::REDSTONE()->asItem()->setCustomName('§cAccept Trade'));
            }
            if ($inv->getItem(53)->getTypeId() === $emeraldId) {
                $inv->setItem(53, VanillaBlocks::REDSTONE()->asItem()->setCustomName('§cAccept Trade'));
            }
            $this->tradeAccepted = false;

            return $transaction->continue();
        }

        if (in_array($slot, $this->closeSlots) || ($isP1Slot && $isPlayer2) || ($isP2Slot && $isPlayer1)) {
            return $transaction->discard();
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        if ($this->player1Inmenu || $this->player2Inmenu) {
            return;
        }

        if (!$this->itemsReturned) {
            $this->returnItems($inv);
        }

        foreach ($inv->getViewers() as $viewer) {
            if ($viewer->getCurrentWindow() === $inv) {
                $viewer->removeCurrentWindow();
            }
        }
    }

    /**
     * Rebuilds all non-trade slots in the inventory (dividers, buttons, coins).
     */
    private function rebuildInventory(Inventory $inv): void
    {
        $inv->clearAll(false);

        foreach ($this->currentTradeContents as $slot => $item) {
            $inv->setItem($slot, $item);
        }

        $glass = VanillaBlocks::GLASS()->asItem()->setCustomName('§r §7 §r');
        for ($i = 4; $i <= 40; $i += 9) {
            $inv->setItem($i, $glass);
        }

        $inv->setItem(45, VanillaBlocks::REDSTONE()->asItem()->setCustomName('§cAccept Trade'));
        $inv->setItem(46, API::getItem(CustomItemIds::COINS)->setCustomName("§r §e{$this->player1->getName()} Paying: {$this->player1coin} §r"));

        $inv->setItem(47, $glass);
        $inv->setItem(48, $glass);
        $inv->setItem(49, $glass);
        $inv->setItem(50, $glass);
        $inv->setItem(51, $glass);

        $inv->setItem(52, API::getItem(CustomItemIds::COINS)->setCustomName("§r §e{$this->player2->getName()} Paying: {$this->player2coin} §r"));
        $inv->setItem(53, VanillaBlocks::REDSTONE()->asItem()->setCustomName('§cAccept Trade'));

        if ($this->tradeAccepted) {
            $emerald = VanillaBlocks::EMERALD()->asItem()->setCustomName('§aAccepted');
            $inv->setItem(45, $emerald);
            $inv->setItem(53, $emerald);
        }
    }

    /**
     * Refreshes the menu for both players after a state change (like coins updated).
     */
    private function refreshTradeInventory(): void
    {
        $this->currentTradeContents = $this->menu->getInventory()->getContents();
        $this->rebuildInventory($this->menu->getInventory());
    }

    private function completeTrade(Inventory $inv): void
    {
        if ($this->itemsReturned) {
            return;
        }

        if ($this->player1coin > 0) {
            EconomyAPI::addMoney($this->player2, $this->player1coin, 'Trade with '.$this->player1->getName());
            EconomyAPI::removeMoney($this->player1, $this->player1coin, 'Trade with '.$this->player2->getName());
        }
        if ($this->player2coin > 0) {
            EconomyAPI::addMoney($this->player1, $this->player2coin, 'Trade with '.$this->player2->getName());
            EconomyAPI::removeMoney($this->player2, $this->player2coin, 'Trade with '.$this->player1->getName());
        }

        $slotsToTransfer = array_merge($this->player1Slots, $this->player2Slots);

        foreach ($slotsToTransfer as $slot) {
            $item = $inv->getItem($slot);
            if (BlockTypeIds::AIR !== $item->getBlock()->getTypeId()) {
                $inv->setItem($slot, VanillaBlocks::AIR()->asItem());

                $destination = in_array($slot, $this->player1Slots) ? $this->player2 : $this->player1;
                API::giveItemsToPlayer($destination, $item);
            }
        }

        $this->itemsReturned = true;

        $this->player1->removeCurrentWindow();
        $this->player2->removeCurrentWindow();

        $this->player1->sendMessage(LanguageAPI::translate($this->player1, 'trade.successful'));
        $this->player2->sendMessage(LanguageAPI::translate($this->player2, 'trade.successful'));
    }

    /**
     * Safely switches from menu -> form by setting a flag and reopening the menu on completion.
     */
    private function handleFormSwitch(FrostPlayer $player, callable $formCallback): void
    {
        if ($player->getName() === $this->player1->getName()) {
            $this->player1Inmenu = true;
        } else {
            $this->player2Inmenu = true;
        }

        $this->currentTradeContents = $this->menu->getInventory()->getContents();

        Utils::executeLater(fn () => $player->removeCurrentWindow(), 1);
        Utils::executeLater(fn () => $formCallback(), 3);
    }

    /**
     * Opens a form to input coin amount for trade.
     */
    private function openCoinsForm(FrostPlayer $player): void
    {
        $isPlayer1 = $player->getName() === $this->player1->getName();
        $currentCoins = $isPlayer1 ? $this->player1coin : $this->player2coin;

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($isPlayer1): void {
            if ($isPlayer1) {
                $this->player1Inmenu = false;
            } else {
                $this->player2Inmenu = false;
            }

            $amount = 0;
            if (null !== $data && isset($data[0])) {
                $amount = abs((int) trim($data[0]));
            }

            if (null !== $data && $amount > 0) {
                if (EconomyAPI::getMoney($player) < $amount) {
                    $player->sendMessage(LanguageAPI::translate($player, 'trade.coin.insufficient'));
                } else {
                    if ($isPlayer1) {
                        $this->player1coin = $amount;
                    } else {
                        $this->player2coin = $amount;
                    }
                }
            }

            $this->refreshTradeInventory();
            $this->menu->send($player);
        });

        $form->setTitle('§eSet Trade Money');
        $form->addInput('Enter amount you want to offer:', (string) $currentCoins);
        $player->sendForm($form);
    }

    private function returnItems(Inventory $inv): void
    {
        $slotsToReturn = array_merge($this->player1Slots, $this->player2Slots);

        foreach ($slotsToReturn as $slot) {
            $item = $inv->getItem($slot);

            if (!$item->isNull()) {
                $owner = in_array($slot, $this->player1Slots) ? $this->player1 : $this->player2;
                API::giveItemsToPlayer($owner, $item);
            }
        }

        $this->itemsReturned = true;

        if ($this->player1->isOnline()) {
            if ($this->player1->getCurrentWindow() === $inv) {
                $this->player1->removeCurrentWindow();
            }
            $this->player1->sendMessage(LanguageAPI::translate($this->player1, 'trade.cancelled'));
        }
        if ($this->player2->isOnline()) {
            if ($this->player2->getCurrentWindow() === $inv) {
                $this->player2->removeCurrentWindow();
            }
            $this->player2->sendMessage(LanguageAPI::translate($this->player2, 'trade.cancelled'));
        }
    }
}
