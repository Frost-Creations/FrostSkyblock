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

namespace FrostNetwork\SkyblockCore\api\pet;

class PetRarity
{
    public const COMMON = 'COMMON';
    public const UNCOMMON = 'UNCOMMON';
    public const RARE = 'RARE';
    public const EPIC = 'EPIC';
    public const LEGENDARY = 'LEGENDARY';
    public const MYTHIC = 'MYTHIC';

    public static function getColor(string $rarity): string
    {
        return match (strtoupper($rarity)) {
            self::COMMON => '§f',
            self::UNCOMMON => '§a',
            self::RARE => '§3',
            self::EPIC => '§4',
            self::LEGENDARY => '§6',
            self::MYTHIC => '§d',
            default => '§7',
        };
    }

    public static function getFormattedName(string $rarity): string
    {
        $color = self::getColor($rarity);
        return $color . '§l' . strtoupper($rarity);
    }

    public static function getMultiplier(string $rarity): float
    {
        return match (strtoupper($rarity)) {
            self::COMMON => 0.6,
            self::UNCOMMON => 0.75,
            self::RARE => 0.9,
            self::EPIC => 1.0,
            self::LEGENDARY => 1.2,
            self::MYTHIC => 1.4,
            default => 1.0,
        };
    }
}
