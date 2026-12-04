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
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class AuctionListingMenu extends GUI
{
    private Listing $listing;
    private bool $formTransition = false;
    private ?Item $auctionItem = null;

    public function __construct(FrostPlayer $player, Listing $listing)
    {
        $this->listing = $listing;
        $this->auctionItem = $listing->getItem();
        parent::__construct($player, 'Chest', '§eAuction Details');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $inv->clearAll();

        // Center auction item
        $inv->setItem(13, $this->auctionItem);

        // Buttons
        $inv->setItem(11, VanillaItems::GOLD_INGOT()->setCustomName('§r §aPlace Bid §r'));
        $inv->setItem(15, VanillaItems::BOOK()->setCustomName('§r §bView Seller §r'));
        $inv->setItem(26, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r §cBack §r'));

        // Info
        $inv->setItem(22, VanillaItems::CLOCK()->setCustomName(
            '§eTime Remaining: §f'.gmdate('H:i:s', $this->listing->getRemainingTime())."\n"
            .'§eHighest Bid: §f'.$this->listing->getHighestBidValue()."\n"
            .'§eStart Bid: §f'.$this->listing->getStartBid()
        ));
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $name = $itemOut->getCustomName();

        switch ($name) {
            case '§r §aPlace Bid §r':
                $this->handleFormSwitch($player, fn () => $this->openBidForm($player));

                break;

            case '§r §bView Seller §r':
                $this->handleFormSwitch($player, fn () => $this->openSellerInfoForm($player));

                break;

            case '§r §cBack §r':
                new AuctionBrowseMenu($player);

                break;
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $player, Inventory $inventory): void
    {
        if ($this->formTransition) {
            return;
        }
        new AuctionBrowseMenu($player);
    }

    /**
     * Safe menu → form transition handler.
     */
    private function handleFormSwitch(FrostPlayer $player, callable $formCallback): void
    {
        $this->formTransition = true;
        $player->removeCurrentWindow();

        Utils::executeLater(function () use ($formCallback) {
            $formCallback();
        }, 3);
    }

    private function openBidForm(FrostPlayer $player): void
    {
        // 🧩 Check if player already has 10 active/unclaimed bids
        $activeBids = $this->countPlayerActiveBids($player);
        if ($activeBids >= 10) {
            $player->sendMessage('§cYou already have 10 active or unclaimed bids. Claim or finish them before bidding again!');
            $this->display();

            return;
        }

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            $this->formTransition = false;

            if (null === $data) {
                $player->sendMessage('§cBid cancelled.');
                $this->display();

                return;
            }

            $bidAmount = (int) ($data[0] ?? 0);
            if ($bidAmount <= 0) {
                $player->sendMessage('§cInvalid bid amount.');
                $this->display();

                return;
            }

            $highestBid = $this->listing->getHighestBidValue();
            $startBid = $this->listing->getStartBid();

            // ✅ Check if there’s no highest bid yet
            if ($highestBid <= 0) {
                if ($bidAmount < $startBid) {
                    $player->sendMessage("§cYour bid must be at least the start bid of §e{$startBid}§c coins!");
                    $this->display();

                    return;
                }
            } else {
                // ✅ If there IS a highest bid, ensure bid > highest
                if ($bidAmount <= $highestBid) {
                    $player->sendMessage("§cYou must bid higher than the current highest bid of §e{$highestBid}§c!");
                    $this->display();

                    return;
                }
            }

            // Proceed with placing the bid
            $result = $this->listing->addBid($player, $bidAmount);

            if (!$result['success']) {
                switch ($result['reason']) {
                    case 'below_highest':
                        $player->sendMessage('§cYou must bid higher than the current highest bid of §e'.$result['highest'].'§c!');

                        break;

                    case 'lower_or_equal':
                        $player->sendMessage('§cYour new bid must be higher than your existing bid.');

                        break;

                    case 'not_enough':
                        $needed = $result['needed'];
                        $balance = $result['balance'];
                        $player->sendMessage("§cYou don’t have enough coins for this bid increase! §7(Need §e{$needed}§7 more, you have §e{$balance}§7)");

                        break;
                }
                $this->display();

                return;
            }

            $newBid = $result['newBid'];
            $diff = $result['difference'];
            if ($diff > 0) {
                $player->sendMessage("§aYou increased your bid by §e{$diff}§a coins (New bid: §6{$newBid}§a).");
            } else {
                $player->sendMessage("§aYou placed a bid of §e{$newBid}§a coins!");
            }

            AuctionAPI::saveListings();
            $this->display();
        });

        $form->setTitle('§bPlace Bid');
        $form->addInput('Enter your bid amount (coins):', 'e.g. 150');
        $player->sendForm($form);
    }

    /**
     * Count all ongoing + unclaimed bids for this player.
     */
    private function countPlayerActiveBids(FrostPlayer $player): int
    {
        $count = 0;
        $uuid = $player->getUniqueId()->toString();
        $profile = $player->getCurrentProfileId();

        foreach (AuctionAPI::getListings() as $listing) {
            // Ignore listings the player created (seller)
            if ($listing->getUUID() === $uuid && $listing->getProfileId() === $profile) {
                continue;
            }

            $playerId = $uuid.':'.$profile;

            // Player participated in this listing?
            if (isset($listing->getBids()[$playerId])) {
                // Still running OR unclaimed
                if ($listing->getRemainingTime() > 0 || !$listing->hasClaimed($player)) {
                    ++$count;
                }
            }
        }

        return $count;
    }

    private function openSellerInfoForm(FrostPlayer $player): void
    {
        $sellerName = $this->listing->getPlayerName();
        $uuid = $this->listing->getUUID();
        $profile = $this->listing->getProfileId();
        $startBid = $this->listing->getStartBid();

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            $this->formTransition = false;
            $this->display();
        });

        $form->setTitle('§bSeller Information');
        $form->addLabel(
            "§r§eSeller: §f{$sellerName}\n"
            ."§r§eProfile ID: §f{$profile}\n"
            ."§r§eSeller UUID: §7{$uuid}\n\n"
            ."§r§eStart Bid: §f{$startBid}\n"
            .'§r§eCurrent Highest: §f'.$this->listing->getHighestBidValue()
        );
        $player->sendForm($form);
    }
}
