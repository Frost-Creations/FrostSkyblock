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

namespace FrostNetwork\SkyblockCore\api\trades;

use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

// TODO: implement unlocking/locking this
class TradesAPI
{
    /** @var Trade[] */
    private static array $trades = [];

    public static function init(): void
    {
        self::register('Birch Leaves', VanillaBlocks::BIRCH_SAPLING()->asItem(), VanillaBlocks::BIRCH_LEAVES()->asItem());
        self::register('Jungle Oak Leaves', VanillaBlocks::JUNGLE_SAPLING()->asItem(), VanillaBlocks::JUNGLE_LEAVES()->asItem());
        self::register('Dark Oak Leaves', VanillaBlocks::DARK_OAK_SAPLING()->asItem(), VanillaBlocks::DARK_OAK_LEAVES()->asItem());
        self::register('Oak Leaves', VanillaBlocks::OAK_SAPLING()->asItem(), VanillaBlocks::OAK_LEAVES()->asItem());
        self::register('Spruce Leaves', VanillaBlocks::SPRUCE_SAPLING()->asItem(), VanillaBlocks::SPRUCE_LEAVES()->asItem());
        self::register('Acacia Leaves', VanillaBlocks::ACACIA_SAPLING()->asItem(), VanillaBlocks::ACACIA_LEAVES()->asItem());
        self::register('Vines', VanillaBlocks::JUNGLE_LEAVES()->asItem()->setCount(5), VanillaBlocks::VINES()->asItem());
        self::register('Water Bucket', VanillaItems::CLOWNFISH()->setCount(1), VanillaItems::WATER_BUCKET()->setCount(1));
    }

    public static function register(string $name, Item $input, Item $output): void
    {
        self::$trades[strtolower($name)] = new Trade(strtolower($name), $input, $output);
    }

    public static function getAll(): array
    {
        return self::$trades;
    }

    public static function getById(string $id): ?Trade
    {
        return self::$trades[strtolower($id)] ?? null;
    }

    public static function getByOutput(Item $i): ?Trade
    {
        foreach (self::$trades as $trade) {
            if ($trade->getOutput()->equals($i)) {
                return $trade;
            }
        }

        return null;
    }
}
