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

namespace FrostNetwork\SkyblockCore\api\slayer\types;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\slayer\SlayerDrop;
use FrostNetwork\SkyblockCore\api\slayer\SlayerTier;
use FrostNetwork\SkyblockCore\api\slayer\SlayerType;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\item\VanillaItems;

class ZombieSlayer extends SlayerType
{
    private const LEVEL_REQUIREMENTS = [
        1 => 5,
        2 => 15,
        3 => 200,
        4 => 1000,
        5 => 5000,
        6 => 20000,
        7 => 100000,
        8 => 400000,
        9 => 1000000,
    ];

    /** @var array<int, SlayerTier> */
    private array $tiers = [];

    public function __construct()
    {
        $this->initTiers();
    }

    public function getId(): string
    {
        return 'zombie';
    }

    public function getName(): string
    {
        return 'Zombie Slayer';
    }

    public function getDescription(): string
    {
        return 'Slay zombies and defeat the Revenant Horror & Atoned Horror bosses.';
    }

    public function getTiers(): array
    {
        return $this->tiers;
    }

    public function getLevelRequirements(): array
    {
        return self::LEVEL_REQUIREMENTS;
    }

    public function getPermanentHealthBonus(int $level): int
    {
        return match (true) {
            $level >= 9 => 34,
            $level >= 8 => 28,
            $level >= 7 => 23,
            $level >= 6 => 18,
            $level >= 5 => 14,
            $level >= 4 => 10,
            $level >= 3 => 7,
            $level >= 2 => 4,
            $level >= 1 => 2,
            default => 0,
        };
    }

    public function getPermanentRegenBonus(int $level): int
    {
        return $level >= 8 ? 30 : 0;
    }

    public function getUnlockedRecipes(int $level): array
    {
        return match ($level) {
            1 => ['Undead Catalyst'],
            2 => ['Wand of Healing', 'Zombie Ring'],
            3 => ['Revenant Falchion', 'Wand of Mending'],
            4 => ['Crystallized Heart', 'Small Slayer Sack'],
            5 => ['Revenant Minion I', 'Devour Ring'],
            6 => ['Reaper Falchion', 'Wand of Restoration', 'Revived Heart', 'Revenant Catalyst'],
            7 => ['Scythe Blade', 'Reaper Mask', 'Wand of Atonement'],
            8 => ['Zombie Brain Mixin', 'Halberd of the Shredded', 'Atoned Horror Tier V'],
            9 => ['Reaper Gem', 'Warden Helmet'],
            default => [],
        };
    }

    private function initTiers(): void
    {
        $revenantFlesh = API::getItem(CustomItemIds::REVENANT_FLESH) ?? API::getItem('revenant_flesh') ?? VanillaItems::ROTTEN_FLESH();
        $coal = API::getItem('coal') ?? VanillaItems::COAL();
        $bone = API::getItem('bone') ?? VanillaItems::BONE();
        $blazeRod = API::getItem('blaze_rod') ?? VanillaItems::BLAZE_ROD();
        $prismarineShard = API::getItem('prismarine_shard') ?? VanillaItems::PRISMARINE_SHARD();
        $quartz = API::getItem('quartz') ?? VanillaItems::QUARTZ();
        $enchantedBook = API::getItem('enchanted_book') ?? VanillaItems::ENCHANTED_BOOK();
        $zombieHead = API::getItem('zombie_head') ?? VanillaItems::ZOMBIE_HEAD();
        $slimeBall = API::getItem('slime_ball') ?? VanillaItems::SLIME_BALL();
        $ironIngot = API::getItem('iron_ingot') ?? VanillaItems::IRON_INGOT();
        $netherStar = API::getItem('nether_star') ?? VanillaItems::NETHER_STAR();
        $heartOfTheSea = API::getItem('heart_of_the_sea') ?? VanillaItems::HEART_OF_THE_SEA();
        $dye = API::getItem('dye') ?? VanillaItems::DYE();
        $undeadCatalyst = API::getItem(CustomItemIds::UNDEAD_CATALYST) ?? API::getItem('undead_catalyst') ?? VanillaItems::NETHER_STAR();

        // Tier I
        $t1Drops = [
            new SlayerDrop($revenantFlesh, 1, 3, 10000, 'Guaranteed', SlayerDrop::POOL_TOKEN, 0),
            new SlayerDrop($dye, 1, 1, 0.000001, 'RNGesus Incarnate', SlayerDrop::POOL_SEPARATE, 0, '§d§lRNGesus Incarnate! §r§dMatcha Dye'),
        ];
        $this->tiers[1] = new SlayerTier(
            tier: 1,
            bossName: 'Revenant Horror',
            bossLevel: 7,
            costCoins: 2000,
            requiredCombatXP: 100,
            requiredCombatLevel: 0,
            requiredSlayerLevel: 0,
            rewardSlayerXP: 5,
            health: 500.0,
            damage: 15.0,
            abilities: ['Life Drain'],
            drops: $t1Drops
        );

        // Tier II
        $t2Drops = [
            new SlayerDrop($revenantFlesh, 9, 18, 10000, 'Guaranteed', SlayerDrop::POOL_TOKEN, 0),
            new SlayerDrop($coal, 1, 1, 2000, 'Occasional', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($bone, 1, 1, 250, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
            new SlayerDrop($blazeRod, 1, 1, 125, 'Extraordinary', SlayerDrop::POOL_MAIN, 6),
            new SlayerDrop($prismarineShard, 1, 1, 83, 'Extraordinary', SlayerDrop::POOL_EXTRA, 2),
            new SlayerDrop($undeadCatalyst, 1, 1, 202, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
        ];
        $this->tiers[2] = new SlayerTier(
            tier: 2,
            bossName: 'Revenant Horror',
            bossLevel: 44,
            costCoins: 7500,
            requiredCombatXP: 1000,
            requiredCombatLevel: 5,
            requiredSlayerLevel: 1,
            rewardSlayerXP: 25,
            health: 20000.0,
            damage: 25.0,
            abilities: ['Life Drain', 'Pestilence'],
            drops: $t2Drops
        );

        // Tier III
        $t3Drops = [
            new SlayerDrop($revenantFlesh, 30, 50, 10000, 'Guaranteed', SlayerDrop::POOL_TOKEN, 0),
            new SlayerDrop($coal, 1, 2, 2000, 'Occasional', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($prismarineShard, 1, 1, 333, 'Extraordinary', SlayerDrop::POOL_EXTRA, 2),
            new SlayerDrop($bone, 1, 1, 250, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
            new SlayerDrop($blazeRod, 1, 1, 125, 'Extraordinary', SlayerDrop::POOL_MAIN, 6),
            new SlayerDrop($quartz, 1, 1, 100, 'Extraordinary', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($enchantedBook, 1, 1, 50, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 4, '§5§lPRAY RNGesus! §r§dSmite VI Book'),
            new SlayerDrop($zombieHead, 1, 1, 10, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 5, '§5§lPRAY RNGesus! §r§dBeheaded Horror'),
            new SlayerDrop($undeadCatalyst, 1, 1, 201, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
        ];
        $this->tiers[3] = new SlayerTier(
            tier: 3,
            bossName: 'Revenant Horror',
            bossLevel: 137,
            costCoins: 20000,
            requiredCombatXP: 2500,
            requiredCombatLevel: 10,
            requiredSlayerLevel: 2,
            rewardSlayerXP: 100,
            health: 400000.0,
            damage: 120.0,
            abilities: ['Life Drain', 'Pestilence', 'Enrage', 'Slam Dunk'],
            drops: $t3Drops
        );

        // Tier IV
        $t4Drops = [
            new SlayerDrop($revenantFlesh, 50, 64, 10000, 'Guaranteed', SlayerDrop::POOL_TOKEN, 0),
            new SlayerDrop($coal, 2, 3, 2000, 'Occasional', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($prismarineShard, 1, 1, 833, 'Rare', SlayerDrop::POOL_EXTRA, 2),
            new SlayerDrop($quartz, 1, 1, 150, 'Extraordinary', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($blazeRod, 1, 1, 125, 'Extraordinary', SlayerDrop::POOL_MAIN, 6),
            new SlayerDrop($bone, 1, 1, 75, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
            new SlayerDrop($enchantedBook, 1, 1, 50, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 4, '§5§lPRAY RNGesus! §r§dSmite VI Book'),
            new SlayerDrop($zombieHead, 1, 1, 20, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 5, '§5§lPRAY RNGesus! §r§dBeheaded Horror'),
            new SlayerDrop($slimeBall, 1, 1, 20, 'Pray RNGesus', SlayerDrop::POOL_EXTRA, 6, '§5§lPRAY RNGesus! §r§dSnake Rune I'),
            new SlayerDrop($ironIngot, 1, 1, 7, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 7, '§5§lPRAY RNGesus! §r§dScythe Blade'),
            new SlayerDrop($undeadCatalyst, 1, 1, 60, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
        ];
        $this->tiers[4] = new SlayerTier(
            tier: 4,
            bossName: 'Revenant Horror',
            bossLevel: 217,
            costCoins: 50000,
            requiredCombatXP: 5000,
            requiredCombatLevel: 15,
            requiredSlayerLevel: 3,
            rewardSlayerXP: 500,
            health: 1500000.0,
            damage: 400.0,
            abilities: ['Life Drain', 'Pestilence', 'Enrage', 'Slam Dunk'],
            drops: $t4Drops
        );

        // Tier V
        $t5Drops = [
            new SlayerDrop($revenantFlesh, 63, 64, 10000, 'Guaranteed', SlayerDrop::POOL_TOKEN, 0),
            new SlayerDrop($coal, 3, 4, 2000, 'Occasional', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($prismarineShard, 1, 1, 833, 'Rare', SlayerDrop::POOL_EXTRA, 2),
            new SlayerDrop($quartz, 1, 1, 200, 'Extraordinary', SlayerDrop::POOL_MAIN, 0),
            new SlayerDrop($blazeRod, 1, 1, 125, 'Extraordinary', SlayerDrop::POOL_MAIN, 6),
            new SlayerDrop($enchantedBook, 1, 1, 50, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 4, '§5§lPRAY RNGesus! §r§dSmite VI Book'),
            new SlayerDrop($zombieHead, 1, 1, 20, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 5, '§5§lPRAY RNGesus! §r§dBeheaded Horror'),
            new SlayerDrop($ironIngot, 1, 1, 15, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 7, '§5§lPRAY RNGesus! §r§dScythe Blade'),
            new SlayerDrop($netherStar, 1, 1, 7, 'Pray RNGesus', SlayerDrop::POOL_MAIN, 7, '§5§lPRAY RNGesus! §r§dSevered Hand (Smite VII)'),
            new SlayerDrop($heartOfTheSea, 1, 1, 2, 'RNGesus Incarnate', SlayerDrop::POOL_MAIN, 7, '§d§lRNGesus Incarnate! §r§d§lWarden Heart'),
            new SlayerDrop($undeadCatalyst, 1, 1, 169, 'Extraordinary', SlayerDrop::POOL_MAIN, 3),
        ];
        $this->tiers[5] = new SlayerTier(
            tier: 5,
            bossName: 'Atoned Horror',
            bossLevel: 377,
            costCoins: 100000,
            requiredCombatXP: 10000,
            requiredCombatLevel: 25,
            requiredSlayerLevel: 7,
            rewardSlayerXP: 1500,
            health: 10000000.0,
            damage: 2400.0,
            abilities: ['Life Drain', 'Pestilence', 'Enrage', 'Slam Dunk', 'Redemption', 'Explosive Assault', 'Thermonuclear'],
            drops: $t5Drops
        );
    }
}
