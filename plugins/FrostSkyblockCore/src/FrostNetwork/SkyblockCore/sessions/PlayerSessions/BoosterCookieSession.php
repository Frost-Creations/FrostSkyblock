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

namespace FrostNetwork\SkyblockCore\sessions\PlayerSessions;

trait BoosterCookieSession
{
    private int $boosterCookieExpiry = 0;

    public function loadBoosterCookie(): void
    {
        $this->boosterCookieExpiry = (int) ($this->getDatabase()->get("{$this->profileID}.{$this->frostPlayer}.booster_cookie_expiry") ?? 0);
    }

    public function saveBoosterCookie(): void
    {
        $this->getDatabase()->set("{$this->profileID}.{$this->frostPlayer}.booster_cookie_expiry", (string) $this->boosterCookieExpiry);
    }

    public function getBoosterCookieExpiry(): int
    {
        return $this->boosterCookieExpiry;
    }

    public function setBoosterCookieExpiry(int $timestamp): void
    {
        $this->boosterCookieExpiry = max(0, $timestamp);
    }

    public function hasBoosterCookie(): bool
    {
        return time() < $this->boosterCookieExpiry;
    }

    public function getBoosterCookieTimeRemaining(): int
    {
        return max(0, $this->boosterCookieExpiry - time());
    }

    public function addBoosterCookieTime(int $seconds = 345600): void
    {
        if ($this->hasBoosterCookie()) {
            $this->boosterCookieExpiry += $seconds;
        } else {
            $this->boosterCookieExpiry = time() + $seconds;
        }
    }
}
