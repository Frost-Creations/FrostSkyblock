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

namespace FrostNetwork\SkyblockCore\entitys\minion\minerMinion;

use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;

class MinerHandler
{
    private static array $blockSpeeds = [];
    private static array $updateItems = [];
    private static array $armorColor = [];

    public static function init(): void
    {
        self::registerCoal();
        self::registerCobblestone();
        self::registerDiamond();
        self::registerEmerald();
        self::registerGold();
        self::registerIron();
        self::registerLapis();
        self::registerRedstone();
        self::registerObby();
        self::registerClay();
        self::registerGravel();
    }

    // this is a minion for the fishing collection
    public static function registerClay(): void
    {
        $item = VanillaBlocks::CLAY();

        self::registerMinerLevel($item, 1, 29, VanillaItems::CLAY()->setCount(10), new Color(255, 196, 0));
        self::registerMinerLevel($item, 2, 29, VanillaItems::CLAY()->setCount(20));
        self::registerMinerLevel($item, 3, 27, VanillaItems::CLAY()->setCount(40));
        self::registerMinerLevel($item, 4, 27, VanillaItems::CLAY()->setCount(64));
        self::registerMinerLevel($item, 5, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(1));
        self::registerMinerLevel($item, 6, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(2));
        self::registerMinerLevel($item, 7, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(4));
        self::registerMinerLevel($item, 8, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(8));
        self::registerMinerLevel($item, 9, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(16));
        self::registerMinerLevel($item, 10, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(32));
        self::registerMinerLevel($item, 11, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('clay'))->setCount(64));
    }

    public static function registerGravel(): void
    {
        $item = VanillaBlocks::GRAVEL();

        self::registerMinerLevel($item, 1, 29, VanillaBlocks::GRAVEL()->asItem()->setCount(10), new Color(0, 0, 0));
        self::registerMinerLevel($item, 2, 29, VanillaBlocks::GRAVEL()->asItem()->setCount(20));
        self::registerMinerLevel($item, 3, 27, VanillaBlocks::GRAVEL()->asItem()->setCount(40));
        self::registerMinerLevel($item, 4, 27, VanillaBlocks::GRAVEL()->asItem()->setCount(64));
        self::registerMinerLevel($item, 5, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(1));
        self::registerMinerLevel($item, 6, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(2));
        self::registerMinerLevel($item, 7, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(4));
        self::registerMinerLevel($item, 8, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(8));
        self::registerMinerLevel($item, 9, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(16));
        self::registerMinerLevel($item, 10, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(32));
        self::registerMinerLevel($item, 11, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('flint'))->setCount(64));
    }

    public static function registerRedstone(): void
    {
        $item = VanillaBlocks::REDSTONE_ORE();

        self::registerMinerLevel($item, 1, 29, VanillaItems::REDSTONE_DUST()->setCount(32), new Color(255, 87, 3));
        self::registerMinerLevel($item, 2, 29, VanillaItems::REDSTONE_DUST()->setCount(64));
        self::registerMinerLevel($item, 3, 27, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_dust'))->setCount(1));
        self::registerMinerLevel($item, 4, 27, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_dust'))->setCount(3));
        self::registerMinerLevel($item, 5, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_dust'))->setCount(8));
        self::registerMinerLevel($item, 6, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_dust'))->setCount(16));
        self::registerMinerLevel($item, 7, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_dust'))->setCount(32));
        self::registerMinerLevel($item, 8, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_dust'))->setCount(64));
        self::registerMinerLevel($item, 9, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_block'))->setCount(1));
        self::registerMinerLevel($item, 10, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_block'))->setCount(2));
        self::registerMinerLevel($item, 11, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('redstone_block'))->setCount(4));
    }

    public static function registerLapis(): void
    {
        $item = VanillaBlocks::LAPIS_LAZULI_ORE();

        self::registerMinerLevel($item, 1, 29, VanillaItems::LAPIS_LAZULI()->setCount(32), new Color(3, 87, 255));
        self::registerMinerLevel($item, 2, 29, VanillaItems::LAPIS_LAZULI()->setCount(64));
        self::registerMinerLevel($item, 3, 27, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(1));
        self::registerMinerLevel($item, 4, 27, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(3));
        self::registerMinerLevel($item, 5, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(8));
        self::registerMinerLevel($item, 6, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(16));
        self::registerMinerLevel($item, 7, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(32));
        self::registerMinerLevel($item, 8, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(64));
        self::registerMinerLevel($item, 9, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli'))->setCount(1));
        self::registerMinerLevel($item, 10, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli_block'))->setCount(2));
        self::registerMinerLevel($item, 11, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('lapis_lazuli_block'))->setCount(4));
    }

    public static function registerCoal(): void
    {
        $item = VanillaBlocks::COAL_ORE();

        self::registerMinerLevel($item, 1, 15, VanillaItems::COAL()->setCount(10), new Color(0, 0, 0));
        self::registerMinerLevel($item, 2, 15, VanillaItems::COAL()->setCount(20));
        self::registerMinerLevel($item, 3, 13, VanillaItems::COAL()->setCount(40));
        self::registerMinerLevel($item, 4, 13, VanillaItems::COAL()->setCount(64));
        self::registerMinerLevel($item, 5, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal')));
        self::registerMinerLevel($item, 6, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal'))->setCount(3));
        self::registerMinerLevel($item, 7, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal'))->setCount(8));
        self::registerMinerLevel($item, 8, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal'))->setCount(16));
        self::registerMinerLevel($item, 9, 9, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal'))->setCount(32));
        self::registerMinerLevel($item, 10, 9, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal'))->setCount(64));
        self::registerMinerLevel($item, 11, 7, EnchantedItem::get(StringToItemParser::getInstance()->parse('coal_block')));
    }

    public static function registerIron(): void
    {
        $item = VanillaBlocks::IRON_ORE();

        self::registerMinerLevel($item, 1, 17, VanillaItems::IRON_INGOT()->setCount(10), new Color(235, 235, 235));
        self::registerMinerLevel($item, 2, 17, VanillaItems::IRON_INGOT()->setCount(20));
        self::registerMinerLevel($item, 3, 15, VanillaItems::IRON_INGOT()->setCount(40));
        self::registerMinerLevel($item, 4, 15, VanillaItems::IRON_INGOT()->setCount(64));
        self::registerMinerLevel($item, 5, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_ingot')));
        self::registerMinerLevel($item, 6, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_ingot'))->setCount(3));
        self::registerMinerLevel($item, 7, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_ingot'))->setCount(8));
        self::registerMinerLevel($item, 8, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_ingot'))->setCount(16));
        self::registerMinerLevel($item, 9, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_ingot'))->setCount(32));
        self::registerMinerLevel($item, 10, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_ingot'))->setCount(64));
        self::registerMinerLevel($item, 11, 8, EnchantedItem::get(StringToItemParser::getInstance()->parse('iron_block')));
    }

    public static function registerObby(): void
    {
        $item = VanillaBlocks::OBSIDIAN();

        self::registerMinerLevel($item, 1, 45, VanillaBlocks::OBSIDIAN()->asItem()->setCount(10), new Color(65, 36, 82));
        self::registerMinerLevel($item, 2, 45, VanillaBlocks::OBSIDIAN()->asItem()->setCount(20));
        self::registerMinerLevel($item, 3, 42, VanillaBlocks::OBSIDIAN()->asItem()->setCount(40));
        self::registerMinerLevel($item, 4, 42, VanillaBlocks::OBSIDIAN()->asItem()->setCount(64));
        self::registerMinerLevel($item, 5, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(1));
        self::registerMinerLevel($item, 6, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(2));
        self::registerMinerLevel($item, 7, 35, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(4));
        self::registerMinerLevel($item, 8, 35, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(8));
        self::registerMinerLevel($item, 9, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(16));
        self::registerMinerLevel($item, 10, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(32));
        self::registerMinerLevel($item, 11, 24, EnchantedItem::get(StringToItemParser::getInstance()->parse('obsidian'))->setCount(64));
    }

    public static function registerDiamond(): void
    {
        $item = VanillaBlocks::DIAMOND_ORE();

        self::registerMinerLevel($item, 1, 29, VanillaItems::DIAMOND()->setCount(10), new Color(0, 255, 196));
        self::registerMinerLevel($item, 2, 29, VanillaItems::DIAMOND()->setCount(20));
        self::registerMinerLevel($item, 3, 27, VanillaItems::DIAMOND()->setCount(40));
        self::registerMinerLevel($item, 4, 27, VanillaItems::DIAMOND()->setCount(64));
        self::registerMinerLevel($item, 5, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond')));
        self::registerMinerLevel($item, 6, 25, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond'))->setCount(3));
        self::registerMinerLevel($item, 7, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond'))->setCount(8));
        self::registerMinerLevel($item, 8, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond'))->setCount(16));
        self::registerMinerLevel($item, 9, 19, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond'))->setCount(32));
        self::registerMinerLevel($item, 10, 19, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond'))->setCount(64));
        self::registerMinerLevel($item, 11, 15, EnchantedItem::get(StringToItemParser::getInstance()->parse('diamond_block')));
    }

    public static function registerEmerald(): void
    {
        $item = VanillaBlocks::EMERALD_ORE();

        self::registerMinerLevel($item, 1, 28, VanillaItems::EMERALD()->setCount(10), new Color(0, 255, 0));
        self::registerMinerLevel($item, 2, 28, VanillaItems::EMERALD()->setCount(20));
        self::registerMinerLevel($item, 3, 26, VanillaItems::EMERALD()->setCount(40));
        self::registerMinerLevel($item, 4, 26, VanillaItems::EMERALD()->setCount(64));
        self::registerMinerLevel($item, 5, 24, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald')));
        self::registerMinerLevel($item, 6, 24, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald'))->setCount(3));
        self::registerMinerLevel($item, 7, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald'))->setCount(8));
        self::registerMinerLevel($item, 8, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald'))->setCount(16));
        self::registerMinerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald'))->setCount(32));
        self::registerMinerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald'))->setCount(64));
        self::registerMinerLevel($item, 11, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('emerald_block')));
    }

    public static function registerGold(): void
    {
        $item = VanillaBlocks::GOLD_ORE();

        self::registerMinerLevel($item, 1, 22, VanillaItems::GOLD_INGOT()->setCount(10), new Color(213, 255, 0));
        self::registerMinerLevel($item, 2, 22, VanillaItems::GOLD_INGOT()->setCount(20));
        self::registerMinerLevel($item, 3, 20, VanillaItems::GOLD_INGOT()->setCount(40));
        self::registerMinerLevel($item, 4, 20, VanillaItems::GOLD_INGOT()->setCount(64));
        self::registerMinerLevel($item, 5, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_ingot')));
        self::registerMinerLevel($item, 6, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_ingot'))->setCount(3));
        self::registerMinerLevel($item, 7, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_ingot'))->setCount(8));
        self::registerMinerLevel($item, 8, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_ingot'))->setCount(16));
        self::registerMinerLevel($item, 9, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_ingot'))->setCount(32));
        self::registerMinerLevel($item, 10, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_ingot'))->setCount(64));
        self::registerMinerLevel($item, 11, 11, EnchantedItem::get(StringToItemParser::getInstance()->parse('gold_block')));
    }

    public static function registerCobblestone(): void
    {
        $item = VanillaBlocks::COBBLESTONE();

        self::registerMinerLevel($item, 1, 15, VanillaBlocks::COBBLESTONE()->asItem()->setCount(10), new Color(64, 64, 64));
        self::registerMinerLevel($item, 2, 15, VanillaBlocks::COBBLESTONE()->asItem()->setCount(20));
        self::registerMinerLevel($item, 3, 13, VanillaBlocks::COBBLESTONE()->asItem()->setCount(40));
        self::registerMinerLevel($item, 4, 13, VanillaBlocks::COBBLESTONE()->asItem()->setCount(64));
        self::registerMinerLevel($item, 5, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone')));
        self::registerMinerLevel($item, 6, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone'))->setCount(2));
        self::registerMinerLevel($item, 7, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone'))->setCount(4));
        self::registerMinerLevel($item, 8, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone'))->setCount(8));
        self::registerMinerLevel($item, 9, 9, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone'))->setCount(16));
        self::registerMinerLevel($item, 10, 9, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone'))->setCount(32));
        self::registerMinerLevel($item, 11, 7, EnchantedItem::get(StringToItemParser::getInstance()->parse('cobblestone'))->setCount(64));
    }

    public static function registerMinerLevel(Block $block, int $level, int $baseSpeed, Item $items, ?Color $color = null): void
    {
        self::registerSpeed($block, $level, $baseSpeed);
        self::registerItems($block, $level, $items);
        self::registerColor($block, $level, $color);
    }

    public static function registerSpeed(Block $block, int $level, int $baseSpeed): void
    {
        $name = $block->asItem()->getName();
        self::$blockSpeeds[$name][$level] = $baseSpeed;
    }

    public static function registerColor(Block $block, int $level, ?Color $color): void
    {
        $name = $block->asItem()->getName();
        self::$armorColor[$name][$level] = $color;
    }

    public static function registerItems(Block $block, int $level, Item $item): void
    {
        $name = $block->asItem()->getName();
        self::$updateItems[$name][$level] = $item;
    }

    public static function getSpeed(string $name, int $level): int
    {
        return self::$blockSpeeds[$name][$level];
    }

    public static function getColor(string $name, int $level): Color
    {
        return self::$armorColor[$name][$level];
    }

    /**
     * @return Item
     */
    public static function getItems(string $name, int $level): mixed
    {
        return clone self::$updateItems[$name][$level];
    }
}
