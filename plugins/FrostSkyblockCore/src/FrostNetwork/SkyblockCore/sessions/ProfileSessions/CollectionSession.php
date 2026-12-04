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

namespace FrostNetwork\SkyblockCore\sessions\ProfileSessions;

trait CollectionSession
{
    public function getCollectionLevel(string $collection): int
    {
        return (int) ($this->getDatabase()->get("player.{$this->profileID}.collection.level.{$collection}") ?? 0);
    }

    public function getCollectionCount(string $collection): int
    {
        return (int) ($this->getDatabase()->get("player.{$this->profileID}.collection.count.{$collection}") ?? 0);
    }

    public function setCollectionLevel(string $collection, int $lvl): void
    {
        $this->getDatabase()->set("player.{$this->profileID}.collection.level.{$collection}", $lvl);
    }

    public function setCollectionCount(string $collection, int $count): void
    {
        $this->getDatabase()->set("player.{$this->profileID}.collection.count.{$collection}", $count);
    }

    public function increaseCollectionCount(string $collection, int $count): void
    {
        $this->getDatabase()->getRedis()->incrby("player.{$this->profileID}.collection.count.{$collection}", $count);
    }

    public function increaseMinionCraft(string $minion, int $count): void
    {
        $this->getDatabase()->getRedis()->incrby("player.{$this->profileID}.total.minion.craft", $count);
        $array = $this->getMinionsCraft();
        $array[] = $minion;
        $this->getDatabase()->set("player.{$this->profileID}.minions.craft", json_encode($array));
    }

    public function getMinionsCraft(): array
    {
        return json_decode($this->getDatabase()->getRedis()->get("player.{$this->profileID}.minions.craft") ?? '[]', true);
    }

    public function getTotalMinionCrafts(): int
    {
        return (int) ($this->getDatabase()->get("player.{$this->profileID}.total.minion.craft") ?? 0);
    }

    public function decreaseCollectionCount(string $collection, int $count): void
    {
        $this->getDatabase()->getRedis()->decrby("player.{$this->profileID}.collection.count.{$collection}", $count);
    }

    public function getAllUnlockedRecipesIdentifiers(): array
    {
        return $this->getDatabase()->getRedis()->smembers("player.{$this->profileID}.collection.list");
    }

    public function unlockRecipe(string $id): void
    {
        $this->getDatabase()->getRedis()->sadd("player.{$this->profileID}.collection.list", $id);
    }

    public function getAllUnlockedTradeIdentifiers(): array
    {
        return $this->getDatabase()->getRedis()->smembers("player.{$this->profileID}.trade.list");
    }

    public function unlockTrade(string $id): void
    {
        $this->getDatabase()->getRedis()->sadd("player.{$this->profileID}.trade.list", $id);
    }

    public function lockTrade(string $id): void
    {
        $this->getDatabase()->getRedis()->srem("player.{$this->profileID}.trade.list", $id);
    }
}
