<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\api\slayer;

class SlayerTier
{
    /**
     * @param SlayerDrop[] $drops
     * @param string[]     $abilities
     */
    public function __construct(
        private readonly int $tier,
        private readonly string $bossName,
        private readonly int $bossLevel,
        private readonly int $costCoins,
        private readonly int $requiredCombatXP,
        private readonly int $requiredCombatLevel,
        private readonly int $requiredSlayerLevel,
        private readonly int $rewardSlayerXP,
        private readonly float $health,
        private readonly float $damage,
        private readonly array $abilities = [],
        private readonly array $drops = []
    ) {}

    public function getTier(): int
    {
        return $this->tier;
    }

    public function getBossName(): string
    {
        return $this->bossName;
    }

    public function getBossLevel(): int
    {
        return $this->bossLevel;
    }

    public function getCostCoins(): int
    {
        return $this->costCoins;
    }

    public function getRequiredCombatXP(): int
    {
        return $this->requiredCombatXP;
    }

    public function getRequiredCombatLevel(): int
    {
        return $this->requiredCombatLevel;
    }

    public function getRequiredSlayerLevel(): int
    {
        return $this->requiredSlayerLevel;
    }

    public function getRewardSlayerXP(): int
    {
        return $this->rewardSlayerXP;
    }

    public function getHealth(): float
    {
        return $this->health;
    }

    public function getDamage(): float
    {
        return $this->damage;
    }

    /**
     * @return string[]
     */
    public function getAbilities(): array
    {
        return $this->abilities;
    }

    /**
     * @return SlayerDrop[]
     */
    public function getDrops(): array
    {
        return $this->drops;
    }
}
