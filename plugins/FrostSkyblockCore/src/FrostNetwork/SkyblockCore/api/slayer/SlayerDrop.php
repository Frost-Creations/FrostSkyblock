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

use pocketmine\item\Item;

class SlayerDrop
{
    public const POOL_TOKEN = 'token';
    public const POOL_MAIN = 'main';
    public const POOL_EXTRA = 'extra';
    public const POOL_SEPARATE = 'separate';

    public function __construct(
        private readonly Item $item,
        private readonly int $minAmount,
        private readonly int $maxAmount,
        private readonly float $weight,
        private readonly string $rarityName,
        private readonly string $pool = self::POOL_MAIN,
        private readonly int $requiredSlayerLevel = 0,
        private readonly ?string $broadcastPrefix = null
    ) {}

    public function getItem(): Item
    {
        return clone $this->item;
    }

    public function getMinAmount(): int
    {
        return $this->minAmount;
    }

    public function getMaxAmount(): int
    {
        return $this->maxAmount;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function getRarityName(): string
    {
        return $this->rarityName;
    }

    public function getPool(): string
    {
        return $this->pool;
    }

    public function getRequiredSlayerLevel(): int
    {
        return $this->requiredSlayerLevel;
    }

    public function getBroadcastPrefix(): ?string
    {
        return $this->broadcastPrefix;
    }
}
