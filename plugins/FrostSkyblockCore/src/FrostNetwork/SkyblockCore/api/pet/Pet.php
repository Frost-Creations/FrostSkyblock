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

use pocketmine\utils\Utils;

class Pet
{
    private string $uuid;
    private string $typeId;
    private int $level;
    private float $exp;
    private string $rarity;
    private bool $active;

    public function __construct(
        string $uuid,
        string $typeId,
        string $rarity = PetRarity::LEGENDARY,
        int $level = 1,
        float $exp = 0.0,
        bool $active = false
    ) {
        $this->uuid = $uuid;
        $this->typeId = $typeId;
        $this->rarity = strtoupper($rarity);
        $this->level = max(1, min(100, $level));
        $this->exp = max(0.0, $exp);
        $this->active = $active;
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getTypeId(): string
    {
        return $this->typeId;
    }

    public function getType(): ?PetType
    {
        return PetAPI::getPetType($this->typeId);
    }

    public function getRarity(): string
    {
        return $this->rarity;
    }

    public function setRarity(string $rarity): void
    {
        $this->rarity = strtoupper($rarity);
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function setLevel(int $level): void
    {
        $this->level = max(1, min(100, $level));
    }

    public function getExp(): float
    {
        return $this->exp;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getExpForNextLevel(): float
    {
        return PetAPI::getExpForLevel($this->level + 1);
    }

    public function addExp(float $amount): bool
    {
        if ($this->level >= 100) {
            return false;
        }

        $this->exp += $amount;
        $leveledUp = false;

        while ($this->level < 100 && $this->exp >= $this->getExpForNextLevel()) {
            $this->exp -= $this->getExpForNextLevel();
            $this->level++;
            $leveledUp = true;
        }

        if ($this->level >= 100) {
            $this->exp = 0.0;
        }

        return $leveledUp;
    }

    public function getStats(): array
    {
        $type = $this->getType();
        if (null === $type) {
            return [];
        }

        return $type->getStatsForLevel($this->level, $this->rarity);
    }

    public function toArray(): array
    {
        return [
            'uuid' => $this->uuid,
            'typeId' => $this->typeId,
            'rarity' => $this->rarity,
            'level' => $this->level,
            'exp' => $this->exp,
            'active' => $this->active,
        ];
    }

    public static function fromArray(array $data): ?self
    {
        if (!isset($data['uuid'], $data['typeId'])) {
            return null;
        }

        return new self(
            (string) $data['uuid'],
            (string) $data['typeId'],
            (string) ($data['rarity'] ?? PetRarity::LEGENDARY),
            (int) ($data['level'] ?? 1),
            (float) ($data['exp'] ?? 0.0),
            (bool) ($data['active'] ?? false)
        );
    }
}
