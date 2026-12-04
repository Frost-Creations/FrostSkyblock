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

namespace FrostNetwork\SkyblockCore\items;

class CustomItemIds
{
    public const PREFIX = 'frost:';

    public const SKYBLOCK_MENU = self::PREFIX.'menu';
    public const ROGUE_SWORD = self::PREFIX.'rogue_sword';
    public const COMPACTOR = self::PREFIX.'compactor';
    public const SUPER_COMPACTOR = self::PREFIX.'super_compactor';

    public const REMOVE = self::PREFIX.'remove';
    public const COLLECT = self::PREFIX.'collect';
    public const UPDATE = self::PREFIX.'update';
    public const INV = self::PREFIX.'inv';
    public const LOCK = self::PREFIX.'lock';
    public const WEATHER = self::PREFIX.'weather';
    public const HASTE_RING = self::PREFIX.'haste_ring';
    public const HASTE_ARTIFACT = self::PREFIX.'haste_artifact';
    public const HASTE_POTION = self::PREFIX.'haste_potion';
    public const SPLASH_HASTE_POTION = self::PREFIX.'splash_haste_potion';
    public const AWKWARD_POTION = self::PREFIX.'awkward_potion';
    public const ZOMBIE_HEART = self::PREFIX.'zombie_heart';
    public const CRYSTALLIZED_HEART = self::PREFIX.'crystallized_heart';
    public const UNDEAD_CATALYST = self::PREFIX.'undead_catalyst';
    public const STONE_PALTFORM = self::PREFIX.'stone_pal';
    public const AUTOSMELTER = self::PREFIX.'auto_smalter';
    public const CUSTOM_SKIN = self::PREFIX.'customskin';
    public const DIAMONDSPREADING = self::PREFIX.'diamondspreading';
    public const FLINT_SHOVEL = self::PREFIX.'flint_shovel';
    public const BUILDER_WAND = self::PREFIX.'builder_wand';
    public const COINS = self::PREFIX.'coins';
    public const BEGINNER_SACK = self::PREFIX.'beginner_sack';
    public const SMALL_SACK = self::PREFIX.'small_sack';
    public const MEDIUM_SACK = self::PREFIX.'medium_sack';
    public const LARGE_SACK = self::PREFIX.'large_sack';
    public const LARGE_ENCHANTED_SACK = self::PREFIX.'large_ench_sack';
    public const ENCHENTED_LAVA = self::PREFIX.'ench_lava';
    public const REVENANT_FLESH = self::PREFIX.'revenant_flesh';
    public const BOOSTER_COOKIE = self::PREFIX.'booster_cookie';

    public const ENCHENTED_BOOK = self::PREFIX.'ench_book';

    public const MINNIOW_BAIT = self::PREFIX.'minnow_bait';

    public const GOLEM_HELMET = self::PREFIX.'golem_helmet';
    public const GOLEM_CHESTPLATE = self::PREFIX.'golem_chestplate';
    public const GOLEM_LEGGINGS = self::PREFIX.'golem_leggings';
    public const GOLEM_BOOTS = self::PREFIX.'golem_boots';
    public const GOLEM_HAT = self::PREFIX.'golem_hat';

    public const PROSPECTING_HELMET = self::PREFIX.'prospecting_helmet';
    public const PROSPECTING_CHESTPLATE = self::PREFIX.'prospecting_chestplate';
    public const PROSPECTING_LEGGINGS = self::PREFIX.'prospecting_leggings';
    public const PROSPECTING_BOOTS = self::PREFIX.'prospecting_boots';

    public const HARDENED_DIAMOND_HELMET = self::PREFIX.'hardened_diamond_helmet';
    public const HARDENED_DIAMOND_CHESTPLATE = self::PREFIX.'hardened_diamond_chestplate';
    public const HARDENED_DIAMOND_LEGGINGS = self::PREFIX.'hardened_diamond_leggings';
    public const HARDENED_DIAMOND_BOOTS = self::PREFIX.'hardened_diamond_boots';

    public const PERFECT_1_HELMET = self::PREFIX.'perfect_1_helmet';
    public const PERFECT_1_CHESTPLATE = self::PREFIX.'perfect_1_chestplate';
    public const PERFECT_1_LEGGINGS = self::PREFIX.'perfect_1_leggings';
    public const PERFECT_1_BOOTS = self::PREFIX.'perfect_1_boots';

    public const PERFECT_2_HELMET = self::PREFIX.'perfect_2_helmet';
    public const PERFECT_2_CHESTPLATE = self::PREFIX.'perfect_2_chestplate';
    public const PERFECT_2_LEGGINGS = self::PREFIX.'perfect_2_leggings';
    public const PERFECT_2_BOOTS = self::PREFIX.'perfect_2_boots';

    public const PERFECT_3_HELMET = self::PREFIX.'perfect_3_helmet';
    public const PERFECT_3_CHESTPLATE = self::PREFIX.'perfect_3_chestplate';
    public const PERFECT_3_LEGGINGS = self::PREFIX.'perfect_3_leggings';
    public const PERFECT_3_BOOTS = self::PREFIX.'perfect_3_boots';

    public const PERFECT_4_HELMET = self::PREFIX.'perfect_4_helmet';
    public const PERFECT_4_CHESTPLATE = self::PREFIX.'perfect_4_chestplate';
    public const PERFECT_4_LEGGINGS = self::PREFIX.'perfect_4_leggings';
    public const PERFECT_4_BOOTS = self::PREFIX.'perfect_4_boots';

    public const PERFECT_5_HELMET = self::PREFIX.'perfect_5_helmet';
    public const PERFECT_5_CHESTPLATE = self::PREFIX.'perfect_5_chestplate';
    public const PERFECT_5_LEGGINGS = self::PREFIX.'perfect_5_leggings';
    public const PERFECT_5_BOOTS = self::PREFIX.'perfect_5_boots';

    public const PERFECT_6_HELMET = self::PREFIX.'perfect_6_helmet';
    public const PERFECT_6_CHESTPLATE = self::PREFIX.'perfect_6_chestplate';
    public const PERFECT_6_LEGGINGS = self::PREFIX.'perfect_6_leggings';
    public const PERFECT_6_BOOTS = self::PREFIX.'perfect_6_boots';

    public const PERFECT_7_HELMET = self::PREFIX.'perfect_7_helmet';
    public const PERFECT_7_CHESTPLATE = self::PREFIX.'perfect_7_chestplate';
    public const PERFECT_7_LEGGINGS = self::PREFIX.'perfect_7_leggings';
    public const PERFECT_7_BOOTS = self::PREFIX.'perfect_7_boots';

    public const PERFECT_8_HELMET = self::PREFIX.'perfect_8_helmet';
    public const PERFECT_8_CHESTPLATE = self::PREFIX.'perfect_8_chestplate';
    public const PERFECT_8_LEGGINGS = self::PREFIX.'perfect_8_leggings';
    public const PERFECT_8_BOOTS = self::PREFIX.'perfect_8_boots';

    public const PERFECT_9_HELMET = self::PREFIX.'perfect_9_helmet';
    public const PERFECT_9_CHESTPLATE = self::PREFIX.'perfect_9_chestplate';
    public const PERFECT_9_LEGGINGS = self::PREFIX.'perfect_9_leggings';
    public const PERFECT_9_BOOTS = self::PREFIX.'perfect_9_boots';

    public const PERFECT_10_HELMET = self::PREFIX.'perfect_10_helmet';
    public const PERFECT_10_CHESTPLATE = self::PREFIX.'perfect_10_chestplate';
    public const PERFECT_10_LEGGINGS = self::PREFIX.'perfect_10_leggings';
    public const PERFECT_10_BOOTS = self::PREFIX.'perfect_10_boots';

    public const PERFECT_11_HELMET = self::PREFIX.'perfect_11_helmet';
    public const PERFECT_11_CHESTPLATE = self::PREFIX.'perfect_11_chestplate';
    public const PERFECT_11_LEGGINGS = self::PREFIX.'perfect_11_leggings';
    public const PERFECT_11_BOOTS = self::PREFIX.'perfect_11_boots';

    public const PERFECT_12_HELMET = self::PREFIX.'perfect_12_helmet';
    public const PERFECT_12_CHESTPLATE = self::PREFIX.'perfect_12_chestplate';
    public const PERFECT_12_LEGGINGS = self::PREFIX.'perfect_12_leggings';
    public const PERFECT_12_BOOTS = self::PREFIX.'perfect_12_boots';

    public const PERFECT_13_HELMET = self::PREFIX.'perfect_13_helmet';
    public const PERFECT_13_CHESTPLATE = self::PREFIX.'perfect_13_chestplate';
    public const PERFECT_13_LEGGINGS = self::PREFIX.'perfect_13_leggings';
    public const PERFECT_13_BOOTS = self::PREFIX.'perfect_13_boots';

    public const ZOMBIE_TALISMAN = self::PREFIX.'zombie_talisman';
    public const SKELETON_TALISMAN = self::PREFIX.'skeleton_talisman';
    public const VILLAGE_AFFINITY_TALISMAN = self::PREFIX.'village_affinity_talisman';
    public const MINE_AFFINITY_TALISMAN = self::PREFIX.'mine_affinity_talisman';
    public const INTIMIDATION_TALISMAN = self::PREFIX.'intimidation_talisman';
    public const SCAVENGER_TALISMAN = self::PREFIX.'scavenger_talisman';

    public const GOLD_PORTAL = self::PREFIX.'golden_portal';

    public const CLEAVER = self::PREFIX.'cleaver';
    public const FANCY_SWORD = self::PREFIX.'fancy_sword';
    public const UNDEAD_SWORD = self::PREFIX.'undead_sword';
    public const GOLEM_SWORD = self::PREFIX.'golem_sword';

    public const ROOKIEHOE = self::PREFIX.'rookiehoe';

    public const TRAGET_DUMMY = self::PREFIX.'target_dummy';

    public const COBBLESTONE_1 = self::PREFIX.'cobblestone_1';
    public const COBBLESTONE_2 = self::PREFIX.'cobblestone_2';
    public const COBBLESTONE_3 = self::PREFIX.'cobblestone_3';
    public const COBBLESTONE_4 = self::PREFIX.'cobblestone_4';
    public const COBBLESTONE_5 = self::PREFIX.'cobblestone_5';
    public const COBBLESTONE_6 = self::PREFIX.'cobblestone_6';
    public const COBBLESTONE_7 = self::PREFIX.'cobblestone_7';
    public const COBBLESTONE_8 = self::PREFIX.'cobblestone_8';
    public const COBBLESTONE_9 = self::PREFIX.'cobblestone_9';
    public const COBBLESTONE_10 = self::PREFIX.'cobblestone_10';
    public const COBBLESTONE_11 = self::PREFIX.'cobblestone_11';

    public const ACACIA_1 = self::PREFIX.'acacia_1';
    public const ACACIA_2 = self::PREFIX.'acacia_2';
    public const ACACIA_3 = self::PREFIX.'acacia_3';
    public const ACACIA_4 = self::PREFIX.'acacia_4';
    public const ACACIA_5 = self::PREFIX.'acacia_5';
    public const ACACIA_6 = self::PREFIX.'acacia_6';
    public const ACACIA_7 = self::PREFIX.'acacia_7';
    public const ACACIA_8 = self::PREFIX.'acacia_8';
    public const ACACIA_9 = self::PREFIX.'acacia_9';
    public const ACACIA_10 = self::PREFIX.'acacia_10';
    public const ACACIA_11 = self::PREFIX.'acacia_11';

    public const BIRCH_1 = self::PREFIX.'birch_1';
    public const BIRCH_2 = self::PREFIX.'birch_2';
    public const BIRCH_3 = self::PREFIX.'birch_3';
    public const BIRCH_4 = self::PREFIX.'birch_4';
    public const BIRCH_5 = self::PREFIX.'birch_5';
    public const BIRCH_6 = self::PREFIX.'birch_6';
    public const BIRCH_7 = self::PREFIX.'birch_7';
    public const BIRCH_8 = self::PREFIX.'birch_8';
    public const BIRCH_9 = self::PREFIX.'birch_9';
    public const BIRCH_10 = self::PREFIX.'birch_10';
    public const BIRCH_11 = self::PREFIX.'birch_11';

    public const BLAZE_1 = self::PREFIX.'blaze_1';
    public const BLAZE_2 = self::PREFIX.'blaze_2';
    public const BLAZE_3 = self::PREFIX.'blaze_3';
    public const BLAZE_4 = self::PREFIX.'blaze_4';
    public const BLAZE_5 = self::PREFIX.'blaze_5';
    public const BLAZE_6 = self::PREFIX.'blaze_6';
    public const BLAZE_7 = self::PREFIX.'blaze_7';
    public const BLAZE_8 = self::PREFIX.'blaze_8';
    public const BLAZE_9 = self::PREFIX.'blaze_9';
    public const BLAZE_10 = self::PREFIX.'blaze_10';
    public const BLAZE_11 = self::PREFIX.'blaze_11';

    public const CACTUS_1 = self::PREFIX.'cactus_1';
    public const CACTUS_2 = self::PREFIX.'cactus_2';
    public const CACTUS_3 = self::PREFIX.'cactus_3';
    public const CACTUS_4 = self::PREFIX.'cactus_4';
    public const CACTUS_5 = self::PREFIX.'cactus_5';
    public const CACTUS_6 = self::PREFIX.'cactus_6';
    public const CACTUS_7 = self::PREFIX.'cactus_7';
    public const CACTUS_8 = self::PREFIX.'cactus_8';
    public const CACTUS_9 = self::PREFIX.'cactus_9';
    public const CACTUS_10 = self::PREFIX.'cactus_10';
    public const CACTUS_11 = self::PREFIX.'cactus_11';

    public const CARROT_1 = self::PREFIX.'carrot_1';
    public const CARROT_2 = self::PREFIX.'carrot_2';
    public const CARROT_3 = self::PREFIX.'carrot_3';
    public const CARROT_4 = self::PREFIX.'carrot_4';
    public const CARROT_5 = self::PREFIX.'carrot_5';
    public const CARROT_6 = self::PREFIX.'carrot_6';
    public const CARROT_7 = self::PREFIX.'carrot_7';
    public const CARROT_8 = self::PREFIX.'carrot_8';
    public const CARROT_9 = self::PREFIX.'carrot_9';
    public const CARROT_10 = self::PREFIX.'carrot_10';
    public const CARROT_11 = self::PREFIX.'carrot_11';

    public const CAVE_SPIDER_1 = self::PREFIX.'cave_spider_1';
    public const CAVE_SPIDER_2 = self::PREFIX.'cave_spider_2';
    public const CAVE_SPIDER_3 = self::PREFIX.'cave_spider_3';
    public const CAVE_SPIDER_4 = self::PREFIX.'cave_spider_4';
    public const CAVE_SPIDER_5 = self::PREFIX.'cave_spider_5';
    public const CAVE_SPIDER_6 = self::PREFIX.'cave_spider_6';
    public const CAVE_SPIDER_7 = self::PREFIX.'cave_spider_7';
    public const CAVE_SPIDER_8 = self::PREFIX.'cave_spider_8';
    public const CAVE_SPIDER_9 = self::PREFIX.'cave_spider_9';
    public const CAVE_SPIDER_10 = self::PREFIX.'cave_spider_10';
    public const CAVE_SPIDER_11 = self::PREFIX.'cave_spider_11';

    public const CLAY_1 = self::PREFIX.'clay_1';
    public const CLAY_2 = self::PREFIX.'clay_2';
    public const CLAY_3 = self::PREFIX.'clay_3';
    public const CLAY_4 = self::PREFIX.'clay_4';
    public const CLAY_5 = self::PREFIX.'clay_5';
    public const CLAY_6 = self::PREFIX.'clay_6';
    public const CLAY_7 = self::PREFIX.'clay_7';
    public const CLAY_8 = self::PREFIX.'clay_8';
    public const CLAY_9 = self::PREFIX.'clay_9';
    public const CLAY_10 = self::PREFIX.'clay_10';
    public const CLAY_11 = self::PREFIX.'clay_11';

    public const CHICKEN_1 = self::PREFIX.'chicken_1';
    public const CHICKEN_2 = self::PREFIX.'chicken_2';
    public const CHICKEN_3 = self::PREFIX.'chicken_3';
    public const CHICKEN_4 = self::PREFIX.'chicken_4';
    public const CHICKEN_5 = self::PREFIX.'chicken_5';
    public const CHICKEN_6 = self::PREFIX.'chicken_6';
    public const CHICKEN_7 = self::PREFIX.'chicken_7';
    public const CHICKEN_8 = self::PREFIX.'chicken_8';
    public const CHICKEN_9 = self::PREFIX.'chicken_9';
    public const CHICKEN_10 = self::PREFIX.'chicken_10';
    public const CHICKEN_11 = self::PREFIX.'chicken_11';

    public const COAL_1 = self::PREFIX.'coal_1';
    public const COAL_2 = self::PREFIX.'coal_2';
    public const COAL_3 = self::PREFIX.'coal_3';
    public const COAL_4 = self::PREFIX.'coal_4';
    public const COAL_5 = self::PREFIX.'coal_5';
    public const COAL_6 = self::PREFIX.'coal_6';
    public const COAL_7 = self::PREFIX.'coal_7';
    public const COAL_8 = self::PREFIX.'coal_8';
    public const COAL_9 = self::PREFIX.'coal_9';
    public const COAL_10 = self::PREFIX.'coal_10';
    public const COAL_11 = self::PREFIX.'coal_11';

    public const COCOA_1 = self::PREFIX.'cocoa_1';
    public const COCOA_2 = self::PREFIX.'cocoa_2';
    public const COCOA_3 = self::PREFIX.'cocoa_3';
    public const COCOA_4 = self::PREFIX.'cocoa_4';
    public const COCOA_5 = self::PREFIX.'cocoa_5';
    public const COCOA_6 = self::PREFIX.'cocoa_6';
    public const COCOA_7 = self::PREFIX.'cocoa_7';
    public const COCOA_8 = self::PREFIX.'cocoa_8';
    public const COCOA_9 = self::PREFIX.'cocoa_9';
    public const COCOA_10 = self::PREFIX.'cocoa_10';
    public const COCOA_11 = self::PREFIX.'cocoa_11';

    public const COW_1 = self::PREFIX.'cow_1';
    public const COW_2 = self::PREFIX.'cow_2';
    public const COW_3 = self::PREFIX.'cow_3';
    public const COW_4 = self::PREFIX.'cow_4';
    public const COW_5 = self::PREFIX.'cow_5';
    public const COW_6 = self::PREFIX.'cow_6';
    public const COW_7 = self::PREFIX.'cow_7';
    public const COW_8 = self::PREFIX.'cow_8';
    public const COW_9 = self::PREFIX.'cow_9';
    public const COW_10 = self::PREFIX.'cow_10';
    public const COW_11 = self::PREFIX.'cow_11';

    public const CREEPER_1 = self::PREFIX.'creeper_1';
    public const CREEPER_2 = self::PREFIX.'creeper_2';
    public const CREEPER_3 = self::PREFIX.'creeper_3';
    public const CREEPER_4 = self::PREFIX.'creeper_4';
    public const CREEPER_5 = self::PREFIX.'creeper_5';
    public const CREEPER_6 = self::PREFIX.'creeper_6';
    public const CREEPER_7 = self::PREFIX.'creeper_7';
    public const CREEPER_8 = self::PREFIX.'creeper_8';
    public const CREEPER_9 = self::PREFIX.'creeper_9';
    public const CREEPER_10 = self::PREFIX.'creeper_10';
    public const CREEPER_11 = self::PREFIX.'creeper_11';

    public const DARK_OAK_1 = self::PREFIX.'dark_oak_1';
    public const DARK_OAK_2 = self::PREFIX.'dark_oak_2';
    public const DARK_OAK_3 = self::PREFIX.'dark_oak_3';
    public const DARK_OAK_4 = self::PREFIX.'dark_oak_4';
    public const DARK_OAK_5 = self::PREFIX.'dark_oak_5';
    public const DARK_OAK_6 = self::PREFIX.'dark_oak_6';
    public const DARK_OAK_7 = self::PREFIX.'dark_oak_7';
    public const DARK_OAK_8 = self::PREFIX.'dark_oak_8';
    public const DARK_OAK_9 = self::PREFIX.'dark_oak_9';
    public const DARK_OAK_10 = self::PREFIX.'dark_oak_10';
    public const DARK_OAK_11 = self::PREFIX.'dark_oak_11';

    public const DIAMOND_1 = self::PREFIX.'diamond_1';
    public const DIAMOND_2 = self::PREFIX.'diamond_2';
    public const DIAMOND_3 = self::PREFIX.'diamond_3';
    public const DIAMOND_4 = self::PREFIX.'diamond_4';
    public const DIAMOND_5 = self::PREFIX.'diamond_5';
    public const DIAMOND_6 = self::PREFIX.'diamond_6';
    public const DIAMOND_7 = self::PREFIX.'diamond_7';
    public const DIAMOND_8 = self::PREFIX.'diamond_8';
    public const DIAMOND_9 = self::PREFIX.'diamond_9';
    public const DIAMOND_10 = self::PREFIX.'diamond_10';
    public const DIAMOND_11 = self::PREFIX.'diamond_11';

    public const EMERALD_1 = self::PREFIX.'emerald_1';
    public const EMERALD_2 = self::PREFIX.'emerald_2';
    public const EMERALD_3 = self::PREFIX.'emerald_3';
    public const EMERALD_4 = self::PREFIX.'emerald_4';
    public const EMERALD_5 = self::PREFIX.'emerald_5';
    public const EMERALD_6 = self::PREFIX.'emerald_6';
    public const EMERALD_7 = self::PREFIX.'emerald_7';
    public const EMERALD_8 = self::PREFIX.'emerald_8';
    public const EMERALD_9 = self::PREFIX.'emerald_9';
    public const EMERALD_10 = self::PREFIX.'emerald_10';
    public const EMERALD_11 = self::PREFIX.'emerald_11';

    public const ENDERMAN_1 = self::PREFIX.'enderman_1';
    public const ENDERMAN_2 = self::PREFIX.'enderman_2';
    public const ENDERMAN_3 = self::PREFIX.'enderman_3';
    public const ENDERMAN_4 = self::PREFIX.'enderman_4';
    public const ENDERMAN_5 = self::PREFIX.'enderman_5';
    public const ENDERMAN_6 = self::PREFIX.'enderman_6';
    public const ENDERMAN_7 = self::PREFIX.'enderman_7';
    public const ENDERMAN_8 = self::PREFIX.'enderman_8';
    public const ENDERMAN_9 = self::PREFIX.'enderman_9';
    public const ENDERMAN_10 = self::PREFIX.'enderman_10';
    public const ENDERMAN_11 = self::PREFIX.'enderman_11';

    public const ENDSTONE_1 = self::PREFIX.'endstone_1';
    public const ENDSTONE_2 = self::PREFIX.'endstone_2';
    public const ENDSTONE_3 = self::PREFIX.'endstone_3';
    public const ENDSTONE_4 = self::PREFIX.'endstone_4';
    public const ENDSTONE_5 = self::PREFIX.'endstone_5';
    public const ENDSTONE_6 = self::PREFIX.'endstone_6';
    public const ENDSTONE_7 = self::PREFIX.'endstone_7';
    public const ENDSTONE_8 = self::PREFIX.'endstone_8';
    public const ENDSTONE_9 = self::PREFIX.'endstone_9';
    public const ENDSTONE_10 = self::PREFIX.'endstone_10';
    public const ENDSTONE_11 = self::PREFIX.'endstone_11';

    public const FISHING_1 = self::PREFIX.'fishing_1';
    public const FISHING_2 = self::PREFIX.'fishing_2';
    public const FISHING_3 = self::PREFIX.'fishing_3';
    public const FISHING_4 = self::PREFIX.'fishing_4';
    public const FISHING_5 = self::PREFIX.'fishing_5';
    public const FISHING_6 = self::PREFIX.'fishing_6';
    public const FISHING_7 = self::PREFIX.'fishing_7';
    public const FISHING_8 = self::PREFIX.'fishing_8';
    public const FISHING_9 = self::PREFIX.'fishing_9';
    public const FISHING_10 = self::PREFIX.'fishing_10';
    public const FISHING_11 = self::PREFIX.'fishing_11';

    public const FLOWER_1 = self::PREFIX.'flower_1';
    public const FLOWER_2 = self::PREFIX.'flower_2';
    public const FLOWER_3 = self::PREFIX.'flower_3';
    public const FLOWER_4 = self::PREFIX.'flower_4';
    public const FLOWER_5 = self::PREFIX.'flower_5';
    public const FLOWER_6 = self::PREFIX.'flower_6';
    public const FLOWER_7 = self::PREFIX.'flower_7';
    public const FLOWER_8 = self::PREFIX.'flower_8';
    public const FLOWER_9 = self::PREFIX.'flower_9';
    public const FLOWER_10 = self::PREFIX.'flower_10';
    public const FLOWER_11 = self::PREFIX.'flower_11';

    public const GHAST_1 = self::PREFIX.'ghast_1';
    public const GHAST_2 = self::PREFIX.'ghast_2';
    public const GHAST_3 = self::PREFIX.'ghast_3';
    public const GHAST_4 = self::PREFIX.'ghast_4';
    public const GHAST_5 = self::PREFIX.'ghast_5';
    public const GHAST_6 = self::PREFIX.'ghast_6';
    public const GHAST_7 = self::PREFIX.'ghast_7';
    public const GHAST_8 = self::PREFIX.'ghast_8';
    public const GHAST_9 = self::PREFIX.'ghast_9';
    public const GHAST_10 = self::PREFIX.'ghast_10';
    public const GHAST_11 = self::PREFIX.'ghast_11';

    public const GLOWSTONE_1 = self::PREFIX.'glowstone_1';
    public const GLOWSTONE_2 = self::PREFIX.'glowstone_2';
    public const GLOWSTONE_3 = self::PREFIX.'glowstone_3';
    public const GLOWSTONE_4 = self::PREFIX.'glowstone_4';
    public const GLOWSTONE_5 = self::PREFIX.'glowstone_5';
    public const GLOWSTONE_6 = self::PREFIX.'glowstone_6';
    public const GLOWSTONE_7 = self::PREFIX.'glowstone_7';
    public const GLOWSTONE_8 = self::PREFIX.'glowstone_8';
    public const GLOWSTONE_9 = self::PREFIX.'glowstone_9';
    public const GLOWSTONE_10 = self::PREFIX.'glowstone_10';
    public const GLOWSTONE_11 = self::PREFIX.'glowstone_11';

    public const GOLD_1 = self::PREFIX.'gold_1';
    public const GOLD_2 = self::PREFIX.'gold_2';
    public const GOLD_3 = self::PREFIX.'gold_3';
    public const GOLD_4 = self::PREFIX.'gold_4';
    public const GOLD_5 = self::PREFIX.'gold_5';
    public const GOLD_6 = self::PREFIX.'gold_6';
    public const GOLD_7 = self::PREFIX.'gold_7';
    public const GOLD_8 = self::PREFIX.'gold_8';
    public const GOLD_9 = self::PREFIX.'gold_9';
    public const GOLD_10 = self::PREFIX.'gold_10';
    public const GOLD_11 = self::PREFIX.'gold_11';

    public const GRAVEL_1 = self::PREFIX.'gravel_1';
    public const GRAVEL_2 = self::PREFIX.'gravel_2';
    public const GRAVEL_3 = self::PREFIX.'gravel_3';
    public const GRAVEL_4 = self::PREFIX.'gravel_4';
    public const GRAVEL_5 = self::PREFIX.'gravel_5';
    public const GRAVEL_6 = self::PREFIX.'gravel_6';
    public const GRAVEL_7 = self::PREFIX.'gravel_7';
    public const GRAVEL_8 = self::PREFIX.'gravel_8';
    public const GRAVEL_9 = self::PREFIX.'gravel_9';
    public const GRAVEL_10 = self::PREFIX.'gravel_10';
    public const GRAVEL_11 = self::PREFIX.'gravel_11';

    public const ICE_1 = self::PREFIX.'ice_1';
    public const ICE_2 = self::PREFIX.'ice_2';
    public const ICE_3 = self::PREFIX.'ice_3';
    public const ICE_4 = self::PREFIX.'ice_4';
    public const ICE_5 = self::PREFIX.'ice_5';
    public const ICE_6 = self::PREFIX.'ice_6';
    public const ICE_7 = self::PREFIX.'ice_7';
    public const ICE_8 = self::PREFIX.'ice_8';
    public const ICE_9 = self::PREFIX.'ice_9';
    public const ICE_10 = self::PREFIX.'ice_10';
    public const ICE_11 = self::PREFIX.'ice_11';

    public const IRON_1 = self::PREFIX.'iron_1';
    public const IRON_2 = self::PREFIX.'iron_2';
    public const IRON_3 = self::PREFIX.'iron_3';
    public const IRON_4 = self::PREFIX.'iron_4';
    public const IRON_5 = self::PREFIX.'iron_5';
    public const IRON_6 = self::PREFIX.'iron_6';
    public const IRON_7 = self::PREFIX.'iron_7';
    public const IRON_8 = self::PREFIX.'iron_8';
    public const IRON_9 = self::PREFIX.'iron_9';
    public const IRON_10 = self::PREFIX.'iron_10';
    public const IRON_11 = self::PREFIX.'iron_11';

    public const JUNGLE_1 = self::PREFIX.'jungle_1';
    public const JUNGLE_2 = self::PREFIX.'jungle_2';
    public const JUNGLE_3 = self::PREFIX.'jungle_3';
    public const JUNGLE_4 = self::PREFIX.'jungle_4';
    public const JUNGLE_5 = self::PREFIX.'jungle_5';
    public const JUNGLE_6 = self::PREFIX.'jungle_6';
    public const JUNGLE_7 = self::PREFIX.'jungle_7';
    public const JUNGLE_8 = self::PREFIX.'jungle_8';
    public const JUNGLE_9 = self::PREFIX.'jungle_9';
    public const JUNGLE_10 = self::PREFIX.'jungle_10';
    public const JUNGLE_11 = self::PREFIX.'jungle_11';

    public const LAPIS_1 = self::PREFIX.'lapis_1';
    public const LAPIS_2 = self::PREFIX.'lapis_2';
    public const LAPIS_3 = self::PREFIX.'lapis_3';
    public const LAPIS_4 = self::PREFIX.'lapis_4';
    public const LAPIS_5 = self::PREFIX.'lapis_5';
    public const LAPIS_6 = self::PREFIX.'lapis_6';
    public const LAPIS_7 = self::PREFIX.'lapis_7';
    public const LAPIS_8 = self::PREFIX.'lapis_8';
    public const LAPIS_9 = self::PREFIX.'lapis_9';
    public const LAPIS_10 = self::PREFIX.'lapis_10';
    public const LAPIS_11 = self::PREFIX.'lapis_11';

    public const MAGMA_CUBE_1 = self::PREFIX.'magma_cube_1';
    public const MAGMA_CUBE_2 = self::PREFIX.'magma_cube_2';
    public const MAGMA_CUBE_3 = self::PREFIX.'magma_cube_3';
    public const MAGMA_CUBE_4 = self::PREFIX.'magma_cube_4';
    public const MAGMA_CUBE_5 = self::PREFIX.'magma_cube_5';
    public const MAGMA_CUBE_6 = self::PREFIX.'magma_cube_6';
    public const MAGMA_CUBE_7 = self::PREFIX.'magma_cube_7';
    public const MAGMA_CUBE_8 = self::PREFIX.'magma_cube_8';
    public const MAGMA_CUBE_9 = self::PREFIX.'magma_cube_9';
    public const MAGMA_CUBE_10 = self::PREFIX.'magma_cube_10';
    public const MAGMA_CUBE_11 = self::PREFIX.'magma_cube_11';

    public const MELON_1 = self::PREFIX.'melon_1';
    public const MELON_2 = self::PREFIX.'melon_2';
    public const MELON_3 = self::PREFIX.'melon_3';
    public const MELON_4 = self::PREFIX.'melon_4';
    public const MELON_5 = self::PREFIX.'melon_5';
    public const MELON_6 = self::PREFIX.'melon_6';
    public const MELON_7 = self::PREFIX.'melon_7';
    public const MELON_8 = self::PREFIX.'melon_8';
    public const MELON_9 = self::PREFIX.'melon_9';
    public const MELON_10 = self::PREFIX.'melon_10';
    public const MELON_11 = self::PREFIX.'melon_11';

    public const MUSHROOM_1 = self::PREFIX.'mushroom_1';
    public const MUSHROOM_2 = self::PREFIX.'mushroom_2';
    public const MUSHROOM_3 = self::PREFIX.'mushroom_3';
    public const MUSHROOM_4 = self::PREFIX.'mushroom_4';
    public const MUSHROOM_5 = self::PREFIX.'mushroom_5';
    public const MUSHROOM_6 = self::PREFIX.'mushroom_6';
    public const MUSHROOM_7 = self::PREFIX.'mushroom_7';
    public const MUSHROOM_8 = self::PREFIX.'mushroom_8';
    public const MUSHROOM_9 = self::PREFIX.'mushroom_9';
    public const MUSHROOM_10 = self::PREFIX.'mushroom_10';
    public const MUSHROOM_11 = self::PREFIX.'mushroom_11';

    public const NETHER_WART_1 = self::PREFIX.'nether_wart_1';
    public const NETHER_WART_2 = self::PREFIX.'nether_wart_2';
    public const NETHER_WART_3 = self::PREFIX.'nether_wart_3';
    public const NETHER_WART_4 = self::PREFIX.'nether_wart_4';
    public const NETHER_WART_5 = self::PREFIX.'nether_wart_5';
    public const NETHER_WART_6 = self::PREFIX.'nether_wart_6';
    public const NETHER_WART_7 = self::PREFIX.'nether_wart_7';
    public const NETHER_WART_8 = self::PREFIX.'nether_wart_8';
    public const NETHER_WART_9 = self::PREFIX.'nether_wart_9';
    public const NETHER_WART_10 = self::PREFIX.'nether_wart_10';
    public const NETHER_WART_11 = self::PREFIX.'nether_wart_11';

    public const OAK_1 = self::PREFIX.'oak_1';
    public const OAK_2 = self::PREFIX.'oak_2';
    public const OAK_3 = self::PREFIX.'oak_3';
    public const OAK_4 = self::PREFIX.'oak_4';
    public const OAK_5 = self::PREFIX.'oak_5';
    public const OAK_6 = self::PREFIX.'oak_6';
    public const OAK_7 = self::PREFIX.'oak_7';
    public const OAK_8 = self::PREFIX.'oak_8';
    public const OAK_9 = self::PREFIX.'oak_9';
    public const OAK_10 = self::PREFIX.'oak_10';
    public const OAK_11 = self::PREFIX.'oak_11';

    public const OBSIDIAN_1 = self::PREFIX.'obsidian_1';
    public const OBSIDIAN_2 = self::PREFIX.'obsidian_2';
    public const OBSIDIAN_3 = self::PREFIX.'obsidian_3';
    public const OBSIDIAN_4 = self::PREFIX.'obsidian_4';
    public const OBSIDIAN_5 = self::PREFIX.'obsidian_5';
    public const OBSIDIAN_6 = self::PREFIX.'obsidian_6';
    public const OBSIDIAN_7 = self::PREFIX.'obsidian_7';
    public const OBSIDIAN_8 = self::PREFIX.'obsidian_8';
    public const OBSIDIAN_9 = self::PREFIX.'obsidian_9';
    public const OBSIDIAN_10 = self::PREFIX.'obsidian_10';
    public const OBSIDIAN_11 = self::PREFIX.'obsidian_11';

    public const PIG_1 = self::PREFIX.'pig_1';
    public const PIG_2 = self::PREFIX.'pig_2';
    public const PIG_3 = self::PREFIX.'pig_3';
    public const PIG_4 = self::PREFIX.'pig_4';
    public const PIG_5 = self::PREFIX.'pig_5';
    public const PIG_6 = self::PREFIX.'pig_6';
    public const PIG_7 = self::PREFIX.'pig_7';
    public const PIG_8 = self::PREFIX.'pig_8';
    public const PIG_9 = self::PREFIX.'pig_9';
    public const PIG_10 = self::PREFIX.'pig_10';
    public const PIG_11 = self::PREFIX.'pig_11';

    public const POTATO_1 = self::PREFIX.'potato_1';
    public const POTATO_2 = self::PREFIX.'potato_2';
    public const POTATO_3 = self::PREFIX.'potato_3';
    public const POTATO_4 = self::PREFIX.'potato_4';
    public const POTATO_5 = self::PREFIX.'potato_5';
    public const POTATO_6 = self::PREFIX.'potato_6';
    public const POTATO_7 = self::PREFIX.'potato_7';
    public const POTATO_8 = self::PREFIX.'potato_8';
    public const POTATO_9 = self::PREFIX.'potato_9';
    public const POTATO_10 = self::PREFIX.'potato_10';
    public const POTATO_11 = self::PREFIX.'potato_11';

    public const PUMPKIN_1 = self::PREFIX.'pumpkin_1';
    public const PUMPKIN_2 = self::PREFIX.'pumpkin_2';
    public const PUMPKIN_3 = self::PREFIX.'pumpkin_3';
    public const PUMPKIN_4 = self::PREFIX.'pumpkin_4';
    public const PUMPKIN_5 = self::PREFIX.'pumpkin_5';
    public const PUMPKIN_6 = self::PREFIX.'pumpkin_6';
    public const PUMPKIN_7 = self::PREFIX.'pumpkin_7';
    public const PUMPKIN_8 = self::PREFIX.'pumpkin_8';
    public const PUMPKIN_9 = self::PREFIX.'pumpkin_9';
    public const PUMPKIN_10 = self::PREFIX.'pumpkin_10';
    public const PUMPKIN_11 = self::PREFIX.'pumpkin_11';

    public const QUARTZ_1 = self::PREFIX.'quartz_1';
    public const QUARTZ_2 = self::PREFIX.'quartz_2';
    public const QUARTZ_3 = self::PREFIX.'quartz_3';
    public const QUARTZ_4 = self::PREFIX.'quartz_4';
    public const QUARTZ_5 = self::PREFIX.'quartz_5';
    public const QUARTZ_6 = self::PREFIX.'quartz_6';
    public const QUARTZ_7 = self::PREFIX.'quartz_7';
    public const QUARTZ_8 = self::PREFIX.'quartz_8';
    public const QUARTZ_9 = self::PREFIX.'quartz_9';
    public const QUARTZ_10 = self::PREFIX.'quartz_10';
    public const QUARTZ_11 = self::PREFIX.'quartz_11';

    public const RABBIT_1 = self::PREFIX.'rabbit_1';
    public const RABBIT_2 = self::PREFIX.'rabbit_2';
    public const RABBIT_3 = self::PREFIX.'rabbit_3';
    public const RABBIT_4 = self::PREFIX.'rabbit_4';
    public const RABBIT_5 = self::PREFIX.'rabbit_5';
    public const RABBIT_6 = self::PREFIX.'rabbit_6';
    public const RABBIT_7 = self::PREFIX.'rabbit_7';
    public const RABBIT_8 = self::PREFIX.'rabbit_8';
    public const RABBIT_9 = self::PREFIX.'rabbit_9';
    public const RABBIT_10 = self::PREFIX.'rabbit_10';
    public const RABBIT_11 = self::PREFIX.'rabbit_11';

    public const REDSTONE_1 = self::PREFIX.'redstone_1';
    public const REDSTONE_2 = self::PREFIX.'redstone_2';
    public const REDSTONE_3 = self::PREFIX.'redstone_3';
    public const REDSTONE_4 = self::PREFIX.'redstone_4';
    public const REDSTONE_5 = self::PREFIX.'redstone_5';
    public const REDSTONE_6 = self::PREFIX.'redstone_6';
    public const REDSTONE_7 = self::PREFIX.'redstone_7';
    public const REDSTONE_8 = self::PREFIX.'redstone_8';
    public const REDSTONE_9 = self::PREFIX.'redstone_9';
    public const REDSTONE_10 = self::PREFIX.'redstone_10';
    public const REDSTONE_11 = self::PREFIX.'redstone_11';

    public const SAND_1 = self::PREFIX.'sand_1';
    public const SAND_2 = self::PREFIX.'sand_2';
    public const SAND_3 = self::PREFIX.'sand_3';
    public const SAND_4 = self::PREFIX.'sand_4';
    public const SAND_5 = self::PREFIX.'sand_5';
    public const SAND_6 = self::PREFIX.'sand_6';
    public const SAND_7 = self::PREFIX.'sand_7';
    public const SAND_8 = self::PREFIX.'sand_8';
    public const SAND_9 = self::PREFIX.'sand_9';
    public const SAND_10 = self::PREFIX.'sand_10';
    public const SAND_11 = self::PREFIX.'sand_11';

    public const SHEEP_1 = self::PREFIX.'sheep_1';
    public const SHEEP_2 = self::PREFIX.'sheep_2';
    public const SHEEP_3 = self::PREFIX.'sheep_3';
    public const SHEEP_4 = self::PREFIX.'sheep_4';
    public const SHEEP_5 = self::PREFIX.'sheep_5';
    public const SHEEP_6 = self::PREFIX.'sheep_6';
    public const SHEEP_7 = self::PREFIX.'sheep_7';
    public const SHEEP_8 = self::PREFIX.'sheep_8';
    public const SHEEP_9 = self::PREFIX.'sheep_9';
    public const SHEEP_10 = self::PREFIX.'sheep_10';
    public const SHEEP_11 = self::PREFIX.'sheep_11';

    public const SKELETON_1 = self::PREFIX.'skeleton_1';
    public const SKELETON_2 = self::PREFIX.'skeleton_2';
    public const SKELETON_3 = self::PREFIX.'skeleton_3';
    public const SKELETON_4 = self::PREFIX.'skeleton_4';
    public const SKELETON_5 = self::PREFIX.'skeleton_5';
    public const SKELETON_6 = self::PREFIX.'skeleton_6';
    public const SKELETON_7 = self::PREFIX.'skeleton_7';
    public const SKELETON_8 = self::PREFIX.'skeleton_8';
    public const SKELETON_9 = self::PREFIX.'skeleton_9';
    public const SKELETON_10 = self::PREFIX.'skeleton_10';
    public const SKELETON_11 = self::PREFIX.'skeleton_11';

    public const SLIME_1 = self::PREFIX.'slime_1';
    public const SLIME_2 = self::PREFIX.'slime_2';
    public const SLIME_3 = self::PREFIX.'slime_3';
    public const SLIME_4 = self::PREFIX.'slime_4';
    public const SLIME_5 = self::PREFIX.'slime_5';
    public const SLIME_6 = self::PREFIX.'slime_6';
    public const SLIME_7 = self::PREFIX.'slime_7';
    public const SLIME_8 = self::PREFIX.'slime_8';
    public const SLIME_9 = self::PREFIX.'slime_9';
    public const SLIME_10 = self::PREFIX.'slime_10';
    public const SLIME_11 = self::PREFIX.'slime_11';

    public const SPIDER_1 = self::PREFIX.'spider_1';
    public const SPIDER_2 = self::PREFIX.'spider_2';
    public const SPIDER_3 = self::PREFIX.'spider_3';
    public const SPIDER_4 = self::PREFIX.'spider_4';
    public const SPIDER_5 = self::PREFIX.'spider_5';
    public const SPIDER_6 = self::PREFIX.'spider_6';
    public const SPIDER_7 = self::PREFIX.'spider_7';
    public const SPIDER_8 = self::PREFIX.'spider_8';
    public const SPIDER_9 = self::PREFIX.'spider_9';
    public const SPIDER_10 = self::PREFIX.'spider_10';
    public const SPIDER_11 = self::PREFIX.'spider_11';

    public const SPRUCE_1 = self::PREFIX.'spruce_1';
    public const SPRUCE_2 = self::PREFIX.'spruce_2';
    public const SPRUCE_3 = self::PREFIX.'spruce_3';
    public const SPRUCE_4 = self::PREFIX.'spruce_4';
    public const SPRUCE_5 = self::PREFIX.'spruce_5';
    public const SPRUCE_6 = self::PREFIX.'spruce_6';
    public const SPRUCE_7 = self::PREFIX.'spruce_7';
    public const SPRUCE_8 = self::PREFIX.'spruce_8';
    public const SPRUCE_9 = self::PREFIX.'spruce_9';
    public const SPRUCE_10 = self::PREFIX.'spruce_10';
    public const SPRUCE_11 = self::PREFIX.'spruce_11';

    public const SUGAR_CANE_1 = self::PREFIX.'sugar_cane_1';
    public const SUGAR_CANE_2 = self::PREFIX.'sugar_cane_2';
    public const SUGAR_CANE_3 = self::PREFIX.'sugar_cane_3';
    public const SUGAR_CANE_4 = self::PREFIX.'sugar_cane_4';
    public const SUGAR_CANE_5 = self::PREFIX.'sugar_cane_5';
    public const SUGAR_CANE_6 = self::PREFIX.'sugar_cane_6';
    public const SUGAR_CANE_7 = self::PREFIX.'sugar_cane_7';
    public const SUGAR_CANE_8 = self::PREFIX.'sugar_cane_8';
    public const SUGAR_CANE_9 = self::PREFIX.'sugar_cane_9';
    public const SUGAR_CANE_10 = self::PREFIX.'sugar_cane_10';
    public const SUGAR_CANE_11 = self::PREFIX.'sugar_cane_11';

    public const WHEAT_1 = self::PREFIX.'wheat_1';
    public const WHEAT_2 = self::PREFIX.'wheat_2';
    public const WHEAT_3 = self::PREFIX.'wheat_3';
    public const WHEAT_4 = self::PREFIX.'wheat_4';
    public const WHEAT_5 = self::PREFIX.'wheat_5';
    public const WHEAT_6 = self::PREFIX.'wheat_6';
    public const WHEAT_7 = self::PREFIX.'wheat_7';
    public const WHEAT_8 = self::PREFIX.'wheat_8';
    public const WHEAT_9 = self::PREFIX.'wheat_9';
    public const WHEAT_10 = self::PREFIX.'wheat_10';
    public const WHEAT_11 = self::PREFIX.'wheat_11';

    public const ZOMBIE_1 = self::PREFIX.'zombie_1';
    public const ZOMBIE_2 = self::PREFIX.'zombie_2';
    public const ZOMBIE_3 = self::PREFIX.'zombie_3';
    public const ZOMBIE_4 = self::PREFIX.'zombie_4';
    public const ZOMBIE_5 = self::PREFIX.'zombie_5';
    public const ZOMBIE_6 = self::PREFIX.'zombie_6';
    public const ZOMBIE_7 = self::PREFIX.'zombie_7';
    public const ZOMBIE_8 = self::PREFIX.'zombie_8';
    public const ZOMBIE_9 = self::PREFIX.'zombie_9';
    public const ZOMBIE_10 = self::PREFIX.'zombie_10';
    public const ZOMBIE_11 = self::PREFIX.'zombie_11';

    public function getName(string $id)
    {
        return str_replace(self::PREFIX, '', $id);
    }
}
