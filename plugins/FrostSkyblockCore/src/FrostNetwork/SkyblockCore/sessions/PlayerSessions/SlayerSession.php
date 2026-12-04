<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\api\slayer\SlayerQuest;

trait SlayerSession
{
    /** @var array<string, int> */
    private array $slayerXP = [
        'zombie' => 0,
        'spider' => 0,
        'wolf' => 0,
        'enderman' => 0,
    ];

    private ?SlayerQuest $activeSlayerQuest = null;

    public function getSlayerXp(string $type): int
    {
        return $this->slayerXP[strtolower($type)] ?? 0;
    }

    public function setSlayerXp(string $type, int $xp): void
    {
        $this->slayerXP[strtolower($type)] = max(0, $xp);
    }

    public function addSlayerXp(string $type, int $xp): void
    {
        $key = strtolower($type);
        $this->slayerXP[$key] = ($this->slayerXP[$key] ?? 0) + max(0, $xp);
    }

    public function getActiveSlayerQuest(): ?SlayerQuest
    {
        return $this->activeSlayerQuest;
    }

    public function setActiveSlayerQuest(?SlayerQuest $quest): void
    {
        $this->activeSlayerQuest = $quest;
    }

    public function hasActiveSlayerQuest(): bool
    {
        return null !== $this->activeSlayerQuest;
    }

    public function cancelActiveSlayerQuest(): void
    {
        $this->activeSlayerQuest = null;
    }

    public function getPermanentSlayerHealthBonus(): int
    {
        $zombieSlayer = SlayerAPI::getSlayer('zombie');
        if (null === $zombieSlayer) {
            return 0;
        }

        $level = $zombieSlayer->getLevelForXP($this->getSlayerXp('zombie'));

        return $zombieSlayer->getPermanentHealthBonus($level);
    }

    public function getPermanentSlayerRegenBonus(): int
    {
        $zombieSlayer = SlayerAPI::getSlayer('zombie');
        if (null === $zombieSlayer) {
            return 0;
        }

        $level = $zombieSlayer->getLevelForXP($this->getSlayerXp('zombie'));

        return $zombieSlayer->getPermanentRegenBonus($level);
    }

    public function loadSlayer(): void
    {
        $raw = $this->getDatabase()->get("slayer.{$this->profileID}.{$this->frostPlayer}") ?? '[]';
        $data = json_decode((string) $raw, true);
        if (is_array($data)) {
            if (isset($data['xp']) && is_array($data['xp'])) {
                foreach ($data['xp'] as $type => $xp) {
                    $this->slayerXP[strtolower((string) $type)] = (int) $xp;
                }
            }

            if (isset($data['activeQuest']) && is_array($data['activeQuest'])) {
                $this->activeSlayerQuest = SlayerQuest::fromArray($data['activeQuest']);
            }
        }
    }

    public function saveSlayer(): void
    {
        $data = [
            'xp' => $this->slayerXP,
            'activeQuest' => $this->activeSlayerQuest?->toArray(),
        ];

        $this->getDatabase()->set("slayer.{$this->profileID}.{$this->frostPlayer}", json_encode($data));
    }
}
