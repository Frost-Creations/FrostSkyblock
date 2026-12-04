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

namespace FrostNetwork\SkyblockCore\api\auction;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\item\Item;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;

class AuctionAPI extends BaseAPI
{
    /** @var Listing[] */
    private static array $listings = [];

    /** @var array<string, bool> Messages already sent to players (uuid:profileId => true) */
    private static array $notified = [];

    // ----------------------------------------------------------
    // 🔹 Initialization - Start the repeating task
    // ----------------------------------------------------------

    public static function init(): void
    {
        $plugin = Main::getInstance();
        // Runs every 3 minutes (3 * 60 * 20 ticks)
        $plugin->getScheduler()->scheduleRepeatingTask(new ClosureTask(function (): void {
            self::checkExpiredListings();
        }), 200);
    }

    // ----------------------------------------------------------
    // 🔹 Core Listing Save/Load
    // ----------------------------------------------------------

    public static function saveListings(): void
    {
        $listings = [];

        foreach (self::$listings as $key => $product) {
            $listings[$key] = [
                'item' => Utils::encodeSingleItemToB64($product->getItem()),
                'uuid' => $product->getUUID(),
                'name' => $product->getPlayerName(),
                'profileId' => $product->getProfileId(),
                'timeLimit' => $product->getTimeLimit(),
                'startBid' => $product->getStartBid(),
                'buyer' => $product->getBuyer(),
                'startTime' => $product->getStartTime(),
                'bids' => $product->getBids(),
                'claimed' => $product->getClaimed(),
            ];
        }

        Main::getInstance()->getDatabase()->set('auction-listings', json_encode($listings));
    }

    public static function loadListings(): void
    {
        $listings = json_decode(Main::getInstance()->getDatabase()->get('auction-listings') ?? '[]', true);
        self::$listings = [];

        foreach ($listings as $key => $product) {
            $listing = new Listing(
                Utils::decodeSingleItemFromB64($product['item']),
                $key,
                $product['uuid'],
                $product['name'],
                $product['profileId'],
                $product['timeLimit'],
                $product['startBid'],
                $product['buyer'],
                $product['startTime'],
                $product['bids'],
                $product['claimed']
            );

            self::$listings[$key] = $listing;
        }

        self::init();
    }

    // ----------------------------------------------------------
    // 🔹 Auction Listing Management
    // ----------------------------------------------------------

    public static function createListing(FrostPlayer $player, Item $item, int $timeLimit, int $startBid): void
    {
        $randomId = bin2hex(random_bytes(16));
        self::$listings[$randomId] = new Listing(
            $item,
            $randomId,
            $player->getUniqueId()->toString(),
            $player->getName(),
            $player->getCurrentProfileId(),
            $timeLimit,
            $startBid
        );

        self::saveListings();
    }

    public static function getListings(?string $uuid = null): array
    {
        $array = [];

        foreach (self::$listings as $listing) {
            if (null !== $uuid && $listing->getUUID() === $uuid) {
                continue;
            }
            if ($listing->getRemainingTime() <= 0) {
                continue;
            }
            $array[] = $listing;
        }

        return $array;
    }

    public static function getExpiredListings(): array
    {
        $array = [];

        foreach (self::$listings as $key => $listing) {
            if ($listing->getRemainingTime() <= 0 && !$listing->isFullyClaimed()) {
                $array[$key] = $listing;
            }
        }

        return $array;
    }

    public static function getPlayerListings(FrostPlayer $player): array
    {
        $array = [];

        foreach (self::$listings as $listing) {
            if ($listing->getUUID() !== $player->getUniqueId()->toString()) {
                continue;
            }
            if ($listing->getProfileId() !== $player->getCurrentProfileId()) {
                continue;
            }
            $array[] = $listing;
        }

        return $array;
    }

    public static function getBoughtItems(FrostPlayer $player): array
    {
        $array = [];

        foreach (self::$listings as $listing) {
            if ($listing->getRemainingTime() > 0) {
                continue;
            }
            $buyer = $listing->getBuyer();

            if ($buyer['uuid'] !== $player->getUniqueId()->toString()) {
                continue;
            }
            if ($buyer['profileId'] !== $player->getCurrentProfileId()) {
                continue;
            }

            $array[] = $listing;
        }

        return $array;
    }

    public static function getListing(string $id): ?Listing
    {
        return self::$listings[$id] ?? null;
    }

    public static function saveListing(Listing $listing): void
    {
        self::$listings[$listing->getId()] = $listing;
        self::saveListings();
    }

    public static function removeListing(Listing|string $listing): void
    {
        $id = $listing instanceof Listing ? $listing->getId() : $listing;
        unset(self::$listings[$id]);
        self::saveListings();
    }

    // ----------------------------------------------------------
    // 🔹 Expired Listing Monitor (Repeating Task)
    // ----------------------------------------------------------

    public static function checkExpiredListings(): void
    {
        foreach (self::$listings as $listing) {
            if ($listing->getRemainingTime() > 0) {
                continue;
            } // Still active
            if ($listing->isFullyClaimed()) {
                continue;
            } // Everything claimed (buyer + seller)
            if ($listing->hasSellerClaimed()) {
                continue;
            } // Seller already claimed manually

            $listingId = $listing->getId();
            $sellerKey = $listing->getUUID().':'.$listing->getProfileId().':'.$listingId;

            if (!isset(self::$notified[$sellerKey])) {
                $sellerPlayer = Server::getInstance()->getPlayerExact($listing->getPlayerName());
                $itemName = $listing->getItem()->getName();

                if ($sellerPlayer instanceof FrostPlayer && $sellerPlayer->isOnline()) {
                    $sellerPlayer->sendMessage("§e⚠ Your auction for §6{$itemName} §ehas expired! You can now claim your earnings or unsold item.");
                    self::$notified[$sellerKey] = true;
                }
            }

            // 🔸 Notify buyer if exists and not yet notified
            $buyer = $listing->getBuyer();
            if (!empty($buyer['uuid']) && !empty($buyer['profileId'])) {
                $buyerKey = $buyer['uuid'].':'.$buyer['profileId'].':'.$listingId;

                if (!isset(self::$notified[$buyerKey])) {
                    $buyerPlayer = Server::getInstance()->getPlayerExact($buyer['name'] ?? '');
                    $itemName = $listing->getItem()->getName();

                    if ($buyerPlayer instanceof FrostPlayer && $buyerPlayer->isOnline()) {
                        $buyerPlayer->sendMessage("§a🏆 You have won the auction for §6{$itemName}§a! Use §e/ah claim§a to collect your item.");
                        Main::getInstance()->getLogger()->info('§7[§bAuction§7] §aBuyer notified for winning listing: §f');
                        self::$notified[$buyerKey] = true;
                    }
                }
            }
        }
    }
}
