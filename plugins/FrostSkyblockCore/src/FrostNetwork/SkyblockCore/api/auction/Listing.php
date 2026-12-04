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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\item\Item;
use pocketmine\Server;

class Listing
{
    protected string $id;
    protected string $uuid;
    protected string $playerName;
    protected string $profileId;
    protected int $timeLimit;
    protected int $startBid;
    protected int $remainingTime;
    protected int $startTime;
    protected array $bids;
    protected array $buyer;

    /** @var array<string, bool> playerId => claimed */
    protected array $claimed = [];
    private Item $item;

    public function __construct(
        Item $item,
        string $id,
        string $uuid,
        string $playerName,
        string $profileId,
        int $timeLimit,
        int $startBid,
        array $buyer = [],
        int $startTime = -1,
        array $bids = [],
        array $claimed = []
    ) {
        $this->item = $item;
        $this->id = $id;
        $this->uuid = $uuid;
        $this->playerName = $playerName;
        $this->profileId = $profileId;
        $this->timeLimit = $timeLimit;
        $this->startBid = $startBid;
        $this->buyer = $buyer;
        $this->startTime = -1 == $startTime ? time() : $startTime;
        $this->bids = $bids;
        $this->claimed = $claimed;

        $this->updateListingTime();
    }

    public function getItem(): Item
    {
        return $this->item;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getUUID(): string
    {
        return $this->uuid;
    }

    public function getPlayerName(): string
    {
        return $this->playerName;
    }

    public function getProfileId(): string
    {
        return $this->profileId;
    }

    public function getTimeLimit(): int
    {
        return $this->timeLimit;
    }

    public function getStartBid(): int
    {
        return $this->startBid;
    }

    public function getStartTime(): int
    {
        return $this->startTime;
    }

    public function getBids(): array
    {
        return $this->bids;
    }

    public function getBuyer(): array
    {
        return $this->buyer;
    }

    public function getClaimed(): array
    {
        return $this->claimed;
    }

    public function addBid(FrostPlayer $player, int $newBid): array
    {
        $playerId = $this->makePlayerId($player);
        $highestBid = $this->getHighestBidValue();
        $currentBid = $this->bids[$playerId]['bidValue'] ?? 0;
        $difference = $newBid - $currentBid;

        if ($newBid <= $highestBid) {
            return ['success' => false, 'reason' => 'below_highest', 'highest' => $highestBid];
        }

        if ($difference <= 0) {
            return ['success' => false, 'reason' => 'lower_or_equal'];
        }

        $balance = EconomyAPI::getMoney($player);
        if ($balance < $difference) {
            return ['success' => false, 'reason' => 'not_enough', 'needed' => $difference, 'balance' => $balance];
        }

        EconomyAPI::removeMoney($player, $difference, 'add on ah');

        $this->bids[$playerId] = [
            'bidValue' => $newBid,
            'uuid' => $player->getUniqueId()->toString(),
            'profileId' => $player->getCurrentProfileId(),
            'name' => $player->getName(),
        ];
        $this->claimed[$playerId] = false;

        $this->updateBidders();

        $this->notifyOverbidPlayers($player);

        return ['success' => true, 'difference' => $difference, 'newBid' => $newBid];
    }

    public function updateListingTime(): void
    {
        $this->remainingTime = $this->startTime + $this->timeLimit - time();
    }

    public function updateBidders(): void
    {
        if (empty($this->bids)) {
            return;
        }

        $topBid = null;
        foreach ($this->bids as $bid) {
            if (null === $topBid || $bid['bidValue'] > $topBid['bidValue']) {
                $topBid = $bid;
            }
        }

        $this->buyer = $topBid ?? [];
    }

    public function getHighestBidValue(): int
    {
        $max = 0;
        foreach ($this->bids as $bid) {
            $max = max($max, $bid['bidValue']);
        }

        return $max;
    }

    public function getHighestBidderName(): ?string
    {
        if (empty($this->buyer)) {
            $this->updateBidders();
        }

        return $this->buyer['name'] ?? null;
    }

    public function getRemainingTime(): int
    {
        $this->updateListingTime();
        if ($this->remainingTime <= 0 && [] === $this->buyer) {
            $this->updateBidders();
        }

        return $this->remainingTime;
    }

    public function hasClaimed(FrostPlayer $player): bool
    {
        $id = $this->makePlayerId($player);

        return $this->claimed[$id] ?? false;
    }

    public function setClaimed(FrostPlayer $player): void
    {
        $id = $this->makePlayerId($player);
        $this->claimed[$id] = true;
    }

    public function canClaim(FrostPlayer $player): bool
    {
        $id = $this->makePlayerId($player);
        if ($this->remainingTime > 0) {
            return false;
        }
        if ($this->hasClaimed($player)) {
            return false;
        }

        if ($this->isSeller($player)) {
            return $this->getHighestBidValue() > 0;
        }

        if ($this->isBuyer($player)) {
            return true;
        }

        return isset($this->bids[$id]);
    }

    public function hasSellerClaimed(): bool
    {
        $id = $this->uuid.':'.$this->profileId;

        return $this->claimed[$id] ?? false;
    }

    public function isSeller(FrostPlayer $player): bool
    {
        return $this->uuid === $player->getUniqueId()->toString()
            && $this->profileId === $player->getCurrentProfileId();
    }

    public function isBuyer(FrostPlayer $player): bool
    {
        if ([] === $this->buyer) {
            return false;
        }

        return $this->buyer['uuid'] === $player->getUniqueId()->toString()
            && $this->buyer['profileId'] === $player->getCurrentProfileId();
    }

    public function processClaim(FrostPlayer $player): ?string
    {
        if (!$this->canClaim($player)) {
            return '§cYou cannot claim anything from this auction.';
        }

        $this->setClaimed($player);

        if ($this->isSeller($player)) {
            $amount = $this->getHighestBidValue();
            EconomyAPI::addMoney($player, $amount, 'ah item sold');

            return "§aYou claimed §6{$amount} §afrom your sold item!";
        }

        if ($this->isBuyer($player)) {
            API::giveItemsToPlayer($player, $this->item, true);

            return '§aYou received your purchased item!';
        }

        $id = $this->makePlayerId($player);
        $refund = $this->bids[$id]['bidValue'] ?? 0;
        if ($refund > 0) {
            EconomyAPI::addMoney($player, $refund, 'ah refunded bid');

            return "§aYou reclaimed your refunded bid of §6{$refund}§a.";
        }

        return '§cNothing to claim.';
    }

    public function getAllParticipantIds(): array
    {
        $participants = [$this->uuid.':'.$this->profileId];
        foreach ($this->bids as $id => $_) {
            $participants[] = $id;
        }

        return array_unique($participants);
    }

    public function isFullyClaimed(): bool
    {
        foreach ($this->getAllParticipantIds() as $id) {
            if (!isset($this->claimed[$id]) || false === $this->claimed[$id]) {
                return false;
            }
        }

        return true;
    }

    /**
     * Notify all players who have been overbid.
     */
    private function notifyOverbidPlayers(FrostPlayer $newBidder): void
    {
        $newId = $this->makePlayerId($newBidder);
        $newName = $newBidder->getName();
        $itemName = $this->item->getName();
        $newBid = $this->getHighestBidValue();

        foreach ($this->bids as $bidderId => $bidData) {
            if ($bidderId === $newId) {
                continue;
            }

            $bidder = Server::getInstance()->getPlayerExact($bidData['name'] ?? '');
            if ($bidder instanceof FrostPlayer && $bidder->isOnline()) {
                $bidder->sendMessage("§e⚠ You have been §coverbid§e on §6{$itemName}§e by §b{$newName}§e with §6{$newBid}§e coins!");
            }
        }
    }

    private function makePlayerId(FrostPlayer $player): string
    {
        return $player->getUniqueId()->toString().':'.$player->getCurrentProfileId();
    }
}
