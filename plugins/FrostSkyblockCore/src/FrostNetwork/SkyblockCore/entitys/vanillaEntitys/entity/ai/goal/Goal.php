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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal;

abstract class Goal
{
    public const FLAG_MOVE = 0;
    public const FLAG_LOOK = 1;
    public const FLAG_JUMP = 2;
    public const FLAG_TARGET = 3;

    /** @var int[] */
    protected array $flags = [];

    abstract public function canUse(): bool;

    public function canContinueToUse(): bool
    {
        return $this->canUse();
    }

    public function isInterruptable(): bool
    {
        return true;
    }

    public function start(): void {}

    public function stop(): void {}

    public function requiresUpdateEveryTick(): bool
    {
        return false;
    }

    public function tick(): void {}

    /**
     * @return int[]
     */
    public function getFlags(): array
    {
        return $this->flags;
    }

    public function setFlags(int ...$flags): void
    {
        $this->flags = $flags;
    }

    public function adjustedTickDelay(int $ticks): int
    {
        return $this->requiresUpdateEveryTick() ? $ticks : $this->reducedTickDelay($ticks);
    }

    public function reducedTickDelay(int $ticks): int
    {
        return (int) \ceil($ticks / 2);
    }

    public function getCurrentDebugInfo(): ?string
    {
        return null;
    }
}
