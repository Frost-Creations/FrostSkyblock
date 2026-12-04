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
use FrostNetwork\SkyblockCore\api\auction\Listing;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class BoughtItemsMenu extends GUI
{
    /** @var array<int, string> slot => listingId */
    private array $slotListings = [];

    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'Chest', '§aYour Purchases & Refunds');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $this->slotListings = [];
        $listings = AuctionAPI::getExpiredListings();
        $slot = 0;

        foreach ($listings as $id => $listing) {
            if (!$listing instanceof Listing) {
                continue;
            }
            if ($listing->getRemainingTime() > 0) {
                continue;
            }
            if ($listing->hasClaimed($frostPlayer)) {
                continue;
            }

            $playerId = $frostPlayer->getUniqueId()->toString().':'.$frostPlayer->getCurrentProfileId();

            $isSeller = $listing->isSeller($frostPlayer);
            $isBuyer = $listing->isBuyer($frostPlayer);
            $isBidder = isset($listing->getBids()[$playerId]) && !$isBuyer && !$isSeller;

            if ($isSeller) {
                continue;
            }
            if (!$isBuyer && !$isBidder) {
                continue;
            }

            $item = clone $listing->getItem();

            if ($isBuyer) {
                $item->setCustomName('§r§aPurchased Item§r');
                $item->setLore([
                    '§7You won this auction!',
                    '§7Click to claim your item.',
                    '§7Seller: §e'.$listing->getPlayername(),
                ]);
            } elseif ($isBidder) {
                $bidValue = $listing->getBids()[$playerId]['bidValue'] ?? 0;
                $item->setCustomName('§r§cRefundable Bid§r');
                $item->setLore([
                    '§7You were outbid in this auction.',
                    '§7Refund: §e$'.$bidValue,
                    '§7Click to reclaim your money.',
                ]);
            }

            $inv->setItem($slot, $item);
            $this->slotListings[$slot] = $id;
            ++$slot;
        }

        if (0 === $slot) {
            $inv->setItem(13, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§7No Items To Claim§r'));
        }

        $inv->setItem(26, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r §cBack §r'));
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();

        if ('§r §cBack §r' === $itemOut->getCustomName()) {
            new AuctionMainMenu($frostPlayer);

            return $transaction->discard();
        }

        if (!isset($this->slotListings[$slot])) {
            return $transaction->discard();
        }

        $listingId = $this->slotListings[$slot];
        $listing = AuctionAPI::getListing($listingId);
        if (!$listing instanceof Listing) {
            $frostPlayer->sendMessage('§cThis auction listing could not be found.');

            return $transaction->discard();
        }

        // Prevent sellers from claiming
        if ($listing->isSeller($frostPlayer)) {
            return $transaction->discard();
        }

        // If player already claimed, don’t let them again
        if ($listing->hasClaimed($frostPlayer)) {
            $frostPlayer->sendMessage('§7You have already claimed this auction.');

            return $transaction->discard();
        }

        // Check if they can claim (buyer or refund)
        if (!$listing->canClaim($frostPlayer)) {
            $frostPlayer->sendMessage('§7You are not eligible to claim this.');

            return $transaction->discard();
        }

        // Process claim
        $msg = $listing->processClaim($frostPlayer);

        // 🔹 Add friendly message for clarity
        if ($listing->isBuyer($frostPlayer)) {
            $frostPlayer->sendMessage('§aYou have successfully claimed your purchased item!');
        } else {
            $frostPlayer->sendMessage('§aYour refund has been returned to your balance!');
        }

        // Also show the system’s claim message (if any)
        if (!empty($msg)) {
            $frostPlayer->sendMessage($msg);
        }

        // 🧹 Remove listing if everyone claimed
        if ($listing->isFullyClaimed()) {
            AuctionAPI::removeListing($listingId);
        }

        AuctionAPI::saveListings();

        // 🔄 Refresh the menu to hide claimed item
        $this->refresh($frostPlayer);

        return $transaction->discard();
    }

    private function refresh(FrostPlayer $player): void
    {
        $menu = new BoughtItemsMenu($player);
        $menu->display();
    }
}
