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

trait SessionIslandData
{
    public function getIslandWorld(): ?string
    {
        return $this->getDatabase()->get("Island.{$this->profileID}.world") ?? null;
    }

    public function setIslandWorld(string $worldName): void
    {
        $this->getDatabase()->set("Island.{$this->profileID}.world", $worldName);
    }

    public function setVisit(bool $setting): void
    {
        $this->getDatabase()->set("Island.{$this->profileID}.visit", $setting);
    }

    public function getVisit(): bool
    {
        return (bool) $this->getDatabase()->get("Island.{$this->profileID}.visit") ?? false;
    }

    public function getBanGuestsList(): array
    {
        return $this->getDatabase()->getRedis()->smembers("Island.{$this->profileID}.banGuest");
    }

    public function addBanGuest(string $banGuest): void
    {
        $this->getDatabase()->getRedis()->sadd("Island.{$this->profileID}.banGuest", $banGuest);
    }

    public function removeBanGuest(string $banGuest): void
    {
        $this->getDatabase()->getRedis()->srem("Island.{$this->profileID}.banGuest", $banGuest);
    }

    public function getMinionLimit(): int
    {
        return (int) ($this->getDatabase()->get("Island.{$this->profileID}.minion") ?? 5);
    }

    public function increaseMinionLimit(): void
    {
        $this->getDatabase()->set("Island.{$this->profileID}.minion", $this->getMinionLimit() + 1);
    }
}
