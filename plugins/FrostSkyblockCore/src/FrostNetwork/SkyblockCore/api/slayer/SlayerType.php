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

abstract class SlayerType
{
    abstract public function getId(): string;

    abstract public function getName(): string;

    abstract public function getDescription(): string;

    /**
     * @return SlayerTier[]
     */
    abstract public function getTiers(): array;

    public function getTier(int $tier): ?SlayerTier
    {
        return $this->getTiers()[$tier] ?? null;
    }

    /**
     * @return array<int, int> Map of level => required XP
     */
    abstract public function getLevelRequirements(): array;

    public function getRequiredXPForLevel(int $level): int
    {
        return $this->getLevelRequirements()[$level] ?? 999999999;
    }

    public function getLevelForXP(int $totalXP): int
    {
        $currentLevel = 0;
        foreach ($this->getLevelRequirements() as $lvl => $reqXP) {
            if ($totalXP >= $reqXP) {
                $currentLevel = $lvl;
            } else {
                break;
            }
        }

        return $currentLevel;
    }

    abstract public function getPermanentHealthBonus(int $level): int;

    abstract public function getPermanentRegenBonus(int $level): int;

    /**
     * @return string[]
     */
    abstract public function getUnlockedRecipes(int $level): array;
}
