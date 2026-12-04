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

namespace FrostNetwork\SkyblockCore\api\dropchance;

use FrostNetwork\SkyblockCore\api\BaseAPI;

class DropChanceAPI extends BaseAPI
{
    /**
     * Calculates final drop chance for non-slayer mobs based on Hypixel Skyblock formula:
     * Base Chance * (1 + Looting Level * 0.15) * (1 + Luck Level * 0.05) * (1 + (Magic Find + Pet Luck) / 100)
     */
    public static function calculateDropChance(
        float $baseChance,
        float $magicFind = 0.0,
        float $petLuck = 0.0,
        int $lootingLevel = 0,
        int $luckLevel = 0,
        bool $isPetDrop = false,
        bool $isArmorDrop = false
    ): float {
        $chance = $baseChance;

        // Looting applies to all drops except pets
        if (!$isPetDrop && $lootingLevel > 0) {
            $chance *= (1 + ($lootingLevel * 0.15));
        }

        // Luck applies to armor pieces only
        if ($isArmorDrop && $luckLevel > 0) {
            $chance *= (1 + ($luckLevel * 0.05));
        }

        // Magic Find & Pet Luck affect items with drop chances lower than 5% (after other modifications)
        if ($chance < 5.0) {
            $boost = $isPetDrop ? $petLuck : $magicFind;
            $chance *= (1 + ($boost / 100));
        }

        return $chance;
    }

    /**
     * Calculates Pest drop chance: Base Chance * (1 + Overbloom / 100)
     */
    public static function calculatePestDropChance(float $baseChance, float $overbloom = 0.0): float
    {
        return $baseChance * (1 + ($overbloom / 100));
    }

    /**
     * Rolls whether a drop occurs given a final percentage chance (0.0 to 100.0).
     */
    public static function rollDrop(float $finalChance): bool
    {
        if ($finalChance <= 0.0) {
            return false;
        }
        if ($finalChance >= 100.0) {
            return true;
        }

        $random = mt_rand(0, 1000000) / 10000;
        return $random <= $finalChance;
    }

    /**
     * Full roll helper combining calculation and rolling.
     */
    public static function rollDropWithChance(
        float $baseChance,
        float $magicFind = 0.0,
        float $petLuck = 0.0,
        int $lootingLevel = 0,
        int $luckLevel = 0,
        bool $isPetDrop = false,
        bool $isArmorDrop = false
    ): bool {
        $finalChance = self::calculateDropChance($baseChance, $magicFind, $petLuck, $lootingLevel, $luckLevel, $isPetDrop, $isArmorDrop);
        return self::rollDrop($finalChance);
    }

    /**
     * Handles pooled (mutually exclusive) drop rolls.
     * @param array<string, float> $poolEntries [itemName => baseChance]
     */
    public static function handlePooledDrop(array $poolEntries, float $magicFind = 0.0, float $petLuck = 0.0, bool $isPetDrop = false): ?string
    {
        $pool = new DropPool();
        foreach ($poolEntries as $name => $chance) {
            $pool->addEntry($name, $chance);
        }
        return $pool->roll($magicFind, $petLuck, $isPetDrop);
    }
}
