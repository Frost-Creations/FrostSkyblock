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

class DropTier
{
    // Bestiary Tiers
    public const COMMON = 'Common';
    public const UNCOMMON = 'Uncommon';
    public const RARE = 'Rare';
    public const LEGENDARY = 'Legendary';
    public const RNGESUS = 'RNGesus';

    // Slayer / RNG Meter Tiers
    public const GUARANTEED = 'Guaranteed';
    public const OCCASIONAL = 'Occasional';
    public const EXTRAORDINARY = 'Extraordinary';
    public const PRAY_RNGESUS = 'Pray RNGesus';
    public const RNGESUS_INCARNATE = 'RNGesus Incarnate';

    public static function isRareBestiaryDrop(string $tier): bool
    {
        return in_array($tier, [self::RARE, self::LEGENDARY, self::RNGESUS], true);
    }

    public static function isRareSlayerDrop(string $tier): bool
    {
        return in_array($tier, [self::OCCASIONAL, self::RARE, self::EXTRAORDINARY, self::PRAY_RNGESUS, self::RNGESUS_INCARNATE], true);
    }

    public static function getBestiaryTier(float $baseChance): string
    {
        if ($baseChance <= 0.01) {
            return self::RNGESUS;
        }
        if ($baseChance <= 0.1) {
            return self::LEGENDARY;
        }
        if ($baseChance <= 1.0) {
            return self::RARE;
        }
        if ($baseChance <= 30.0) {
            return self::UNCOMMON;
        }
        return self::COMMON;
    }

    public static function getSlayerTier(float $baseChance): string
    {
        if ($baseChance >= 100.0) {
            return self::GUARANTEED;
        }
        if ($baseChance >= 20.0) {
            return self::OCCASIONAL;
        }
        if ($baseChance >= 5.0) {
            return self::RARE;
        }
        if ($baseChance >= 1.0) {
            return self::EXTRAORDINARY;
        }
        if ($baseChance > 0.01) {
            return self::PRAY_RNGESUS;
        }
        return self::RNGESUS_INCARNATE;
    }
}
