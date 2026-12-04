<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\api\pet;

abstract class PetType
{
    protected string $id;
    protected string $name;
    protected string $networkId;
    protected string $category;
    protected string $movementType;
    /** @var PetPerk[] */
    protected array $perks = [];

    public function __construct(
        string $id,
        string $name,
        string $networkId,
        string $category = 'Combat',
        string $movementType = PetMovementType::WALKING
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->networkId = $networkId;
        $this->category = $category;
        $this->movementType = $movementType;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getNetworkId(): string
    {
        return $this->networkId;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getMovementType(): string
    {
        return $this->movementType;
    }

    public function isFlying(): bool
    {
        return $this->movementType === PetMovementType::FLYING;
    }

    /**
     * @return PetPerk[]
     */
    public function getPerks(): array
    {
        return $this->perks;
    }

    /**
     * Get base stat bonuses at level 100 for Legendary rarity.
     * Scale according to level and rarity multiplier.
     *
     * @return array<string, float>
     */
    abstract public function getBaseStats(): array;

    /**
     * Calculates scaled stats for a pet at a specific level and rarity.
     *
     * @return array<string, float>
     */
    public function getStatsForLevel(int $level, string $rarity): array
    {
        $base = $this->getBaseStats();
        $mult = PetRarity::getMultiplier($rarity);
        $levelRatio = max(1, min(100, $level)) / 100.0;

        $scaled = [];
        foreach ($base as $statKey => $baseValue) {
            $scaled[$statKey] = round($baseValue * $levelRatio * $mult, 1);
        }

        return $scaled;
    }
}
