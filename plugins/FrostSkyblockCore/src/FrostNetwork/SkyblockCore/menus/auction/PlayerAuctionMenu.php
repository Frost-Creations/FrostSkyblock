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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\auction\AuctionAPI;
use FrostNetwork\SkyblockCore\api\auction\Listing;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class PlayerAuctionMenu extends GUI
{
    /** @var array<int, Listing> */
    private array $slotListings = [];

    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'Chest', '§eYour Listings');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $this->slotListings = [];
        $listings = AuctionAPI::getPlayerListings($frostPlayer);
        $slot = 0;
        $hasListings = false;

        foreach ($listings as $listing) {
            // Skip listings that are fully claimed or already removed
            if ($listing->isFullyClaimed()) {
                continue;
            }

            // ✅ Skip expired listings that the seller already claimed
            if ($listing->getRemainingTime() <= 0 && $listing->hasSellerClaimed()) {
                continue;
            }

            $claimable = $listing->canClaim($frostPlayer);
            $hasListings = true;

            $timeLeft = $listing->getRemainingTime();
            $highestBid = $listing->getHighestBidValue();

            $item = clone $listing->getItem();
            $status = $timeLeft <= 0 ? '§cExpired' : '§aActive';

            $lore = [
                '§7Current Bid: '.($highestBid > 0 ? '§a$'.$highestBid : '§cNo bids yet'),
                '§7Status: '.$status,
                '§7Ends In: §e'.gmdate('H:i:s', max(0, $timeLeft)),
            ];

            if ($timeLeft <= 0) {
                if ($highestBid > 0) {
                    if ($claimable) {
                        $lore[] = '§aClick to claim your coins!';
                    } else {
                        $lore[] = '§7Already claimed your coins.';
                    }
                } else {
                    $lore[] = '§eNo bids placed.';
                    $lore[] = '§aClick to reclaim your item!';
                }
            } else {
                $lore[] = '§7Auction still ongoing.';
            }

            $item->setCustomName('§r§bYour Auction Item§r');
            $item->setLore($lore);

            $inv->setItem($slot, $item);
            $this->slotListings[$slot] = $listing;
            ++$slot;
        }

        if (!$hasListings) {
            $inv->setItem(13, VanillaBlocks::BARRIER()->asItem()->setCustomName('§cYou have no listings.'));
        }

        // Back button
        $inv->setItem(26, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r §cBack §r'));
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();

        if ('§r §cBack §r' === $itemOut->getCustomName()) {
            new AuctionMainMenu($player);

            return $transaction->discard();
        }

        if (!isset($this->slotListings[$slot])) {
            return $transaction->discard();
        }

        $listing = $this->slotListings[$slot];

        // Skip interaction with already claimed listings
        if ($listing->isFullyClaimed()) {
            $player->sendMessage('§7This listing has already been claimed or removed.');

            return $transaction->discard();
        }

        // Auction still active
        if ($listing->getRemainingTime() > 0) {
            $player->sendMessage('§eThis auction is still active!');

            return $transaction->discard();
        }

        $highestBid = $listing->getHighestBidValue();

        // Handle reclaim or coin claim
        if ($highestBid <= 0) {
            API::giveItemsToPlayer($player, $listing->getItem(), true);
            $player->sendMessage('§aYou reclaimed your auction item since no one bid.');
            $listing->setClaimed($player);
            AuctionAPI::removeListing($listing);
        } elseif ($listing->canClaim($player)) {
            $msg = $listing->processClaim($player);
            $player->sendMessage($msg);

            if ($listing->isFullyClaimed()) {
                AuctionAPI::removeListing($listing);
            }
        } else {
            $player->sendMessage('§7You have already claimed this auction or nothing to claim.');
        }

        // Refresh menu
        new PlayerAuctionMenu($player);

        return $transaction->discard();
    }
}
