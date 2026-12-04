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

class SlayerQuest
{
    private int $currentProgressXP = 0;
    private int $lastMinibossSpawnXP = 0;
    private int $lastMinibossSpawnTime = 0;
    private bool $bossSpawned = false;
    private ?int $bossEntityId = null;
    private int $startedTime;

    public function __construct(
        private readonly string $slayerTypeId,
        private readonly int $tier,
        private readonly int $targetXP,
        ?int $startedTime = null
    ) {
        $this->startedTime = $startedTime ?? time();
    }

    public function getSlayerTypeId(): string
    {
        return $this->slayerTypeId;
    }

    public function getTier(): int
    {
        return $this->tier;
    }

    public function getTargetXP(): int
    {
        return $this->targetXP;
    }

    public function getCurrentProgressXP(): int
    {
        return $this->currentProgressXP;
    }

    public function addProgressXP(int $xp): void
    {
        $this->currentProgressXP = min($this->targetXP, $this->currentProgressXP + $xp);
    }

    public function isProgressCompleted(): bool
    {
        return $this->currentProgressXP >= $this->targetXP;
    }

    public function getProgressPercentage(): float
    {
        if ($this->targetXP <= 0) {
            return 100.0;
        }

        return ($this->currentProgressXP / $this->targetXP) * 100.0;
    }

    public function getLastMinibossSpawnXP(): int
    {
        return $this->lastMinibossSpawnXP;
    }

    public function setLastMinibossSpawnXP(int $xp): void
    {
        $this->lastMinibossSpawnXP = $xp;
    }

    public function getLastMinibossSpawnTime(): int
    {
        return $this->lastMinibossSpawnTime;
    }

    public function setLastMinibossSpawnTime(int $timestamp): void
    {
        $this->lastMinibossSpawnTime = $timestamp;
    }

    public function isBossSpawned(): bool
    {
        return $this->bossSpawned;
    }

    public function setBossSpawned(bool $value = true): void
    {
        $this->bossSpawned = $value;
    }

    public function getBossEntityId(): ?int
    {
        return $this->bossEntityId;
    }

    public function setBossEntityId(?int $entityId): void
    {
        $this->bossEntityId = $entityId;
    }

    public function getStartedTime(): int
    {
        return $this->startedTime;
    }

    public function toArray(): array
    {
        return [
            'slayerTypeId' => $this->slayerTypeId,
            'tier' => $this->tier,
            'targetXP' => $this->targetXP,
            'currentProgressXP' => $this->currentProgressXP,
            'lastMinibossSpawnXP' => $this->lastMinibossSpawnXP,
            'lastMinibossSpawnTime' => $this->lastMinibossSpawnTime,
            'bossSpawned' => $this->bossSpawned,
            'bossEntityId' => $this->bossEntityId,
            'startedTime' => $this->startedTime,
        ];
    }

    public static function fromArray(array $data): ?self
    {
        if (!isset($data['slayerTypeId'], $data['tier'], $data['targetXP'])) {
            return null;
        }

        $quest = new self(
            (string) $data['slayerTypeId'],
            (int) $data['tier'],
            (int) $data['targetXP'],
            (int) ($data['startedTime'] ?? time())
        );

        $quest->currentProgressXP = (int) ($data['currentProgressXP'] ?? 0);
        $quest->lastMinibossSpawnXP = (int) ($data['lastMinibossSpawnXP'] ?? 0);
        $quest->lastMinibossSpawnTime = (int) ($data['lastMinibossSpawnTime'] ?? 0);
        $quest->bossSpawned = (bool) ($data['bossSpawned'] ?? false);
        $quest->bossEntityId = isset($data['bossEntityId']) ? (int) $data['bossEntityId'] : null;

        return $quest;
    }
}
