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

namespace FrostNetwork\SkyblockCore\menus\auction;

use FrostNetwork\SkyblockCore\api\auction\AuctionAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\minionItems\MinionItems;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class CreateAuctionMenu extends GUI
{
    private ?int $startBid = null;
    private ?int $duration = null; // in minutes
    private bool $listingCreated = false;
    private bool $formTransition = false;
    private ?Item $storedItem = null;

    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'DoubleChest', '§eCreate Auction Listing');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $inv->clearAll();

        // show live values
        $inv->setItem(20, VanillaItems::PAPER()->setCustomName('§bSet Start Bid: §f'.(null !== $this->startBid ? "{$this->startBid} coins" : '100 coins')));
        $inv->setItem(24, VanillaItems::CLOCK()->setCustomName('§bSet Duration: §f'.(null !== $this->duration ? "{$this->duration} mins" : '60 mins')));
        $inv->setItem(31, VanillaItems::EMERALD()->setCustomName('§aConfirm Auction'));
        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§cBack'));
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();

        if ($itemIn instanceof MinionItems) {
            return $transaction->discard();
        }

        if (!$itemIn instanceof FrostItem && !$itemIn instanceof FrostArmor) {
            return $transaction->discard();
        }

        if ($itemIn->isCoopSoulBond()) {
            return $transaction->discard();
        }

        if (!$itemIn->isAuctionble()) {
            return $transaction->discard();
        }

        if (13 === $slot) {
            return $transaction->continue();
        }

        switch ($slot) {
            case 20:
                $this->handleFormSwitch($player, fn () => $this->openStartBidForm($player));

                break;

            case 24:
                $this->handleFormSwitch($player, fn () => $this->openDurationForm($player));

                break;

            case 31:
                $this->confirmAuction($player);

                break;

            case 49:
                new AuctionMainMenu($player);

                break;
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $player, Inventory $inventory): void
    {
        if ($this->formTransition) {
            return;
        }

        if (!$this->listingCreated) {
            $item = $inventory->getItem(13);
            if (!$item->isNull()) {
                if ($player->getInventory()->canAddItem($item)) {
                    $player->getInventory()->addItem($item);
                } else {
                    $player->dropItem($item);
                }
            }
        }
    }

    private function handleFormSwitch(FrostPlayer $player, callable $formCallback): void
    {
        $this->formTransition = true;
        $item = $this->getInventory()->getItem(13);
        $this->storedItem = $item->isNull() ? null : clone $item;

        $player->removeCurrentWindow();

        Utils::executeLater(function () use ($formCallback) {
            $formCallback();
        }, 3);
    }

    private function openStartBidForm(FrostPlayer $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            $this->formTransition = false;

            if (null === $data) {
                $player->sendMessage('§cCancelled setting start bid.');
                $this->displayWithStoredItem();

                return;
            }

            $value = (int) $data[0];
            if ($value <= 0) {
                $player->sendMessage('§cPlease enter a valid positive number!');
                $this->displayWithStoredItem();

                return;
            }

            $this->startBid = $value;
            $player->sendMessage("§aStart bid set to §e{$this->startBid}");

            $this->displayWithStoredItem(true);
        });

        $form->setTitle('§bSet Start Bid');
        $form->addInput('Enter starting bid (coins):', 'e.g. 100');
        $player->sendForm($form);
    }

    private function openDurationForm(FrostPlayer $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            $this->formTransition = false;

            if (null === $data) {
                $player->sendMessage('§cCancelled setting duration.');
                $this->displayWithStoredItem();

                return;
            }

            $value = (int) $data[0];
            if ($value <= 0) {
                $player->sendMessage('§cDuration must be at least 1 minute!');
                $this->displayWithStoredItem();

                return;
            }

            $this->duration = $value;
            $player->sendMessage("§aDuration set to §e{$this->duration} minutes");

            $this->displayWithStoredItem(true);
        });

        $form->setTitle('§bSet Duration');
        $form->addInput('Enter duration (in minutes):', 'e.g. 60');
        $player->sendForm($form);
    }

    private function displayWithStoredItem(bool $updateValues = false): void
    {
        $this->display();

        Utils::executeLater(function () use ($updateValues) {
            $inv = $this->getInventory();

            if (null !== $this->storedItem && !$this->storedItem->isNull()) {
                $inv->setItem(13, $this->storedItem);
                $this->storedItem = null;
            }

            if ($updateValues) {
                $inv->setItem(20, VanillaItems::PAPER()->setCustomName('§bSet Start Bid: §f'.(null !== $this->startBid ? "{$this->startBid} coins" : 'Not Set')));
                $inv->setItem(24, VanillaItems::CLOCK()->setCustomName('§bSet Duration: §f'.(null !== $this->duration ? "{$this->duration} mins" : 'Not Set')));
            }
        }, 2);
    }

    private function confirmAuction(FrostPlayer $player): void
    {
        $inv = $this->getInventory();
        $item = $inv->getItem(13);

        if ($item->isNull()) {
            $player->sendMessage('§cPlease place an item in the center slot to list!');

            return;
        }

        $playerListings = AuctionAPI::getPlayerListings($player);

        $activeListings = array_filter(
            $playerListings,
            fn ($listing) => $listing->getRemainingTime() > 0 || !$listing->getClaimed()
        );

        if (count($activeListings) >= 10) {
            $player->sendMessage('§cYou already have 10 ongoing or unclaimed listings! Please claim or wait for them to end before creating a new one.');

            return;
        }

        $startBid = $this->startBid ?? 100;
        $duration = $this->duration ?? 60;

        AuctionAPI::createListing($player, $item, $duration * 60, $startBid);

        $this->listingCreated = true;
        $inv->setItem(13, VanillaBlocks::AIR()->asItem());

        $player->sendMessage("§aAuction listing created!§7 (Start Bid: §e{$startBid}§7, Duration: §e{$duration} mins§7)");
        new AuctionMainMenu($player);
    }
}
