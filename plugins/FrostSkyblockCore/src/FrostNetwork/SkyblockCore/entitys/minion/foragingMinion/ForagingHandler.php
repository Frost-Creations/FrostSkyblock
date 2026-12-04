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

namespace FrostNetwork\SkyblockCore\entitys\minion\foragingMinion;

use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;

class ForagingHandler
{
    private static array $blockSpeeds = [];
    private static array $updateItems = [];
    private static array $armorColor = [];

    public static function init(): void
    {
        self::registerOak();
        self::registerDarkOak();
        self::registerAcacia();
        self::registerJungle();
        self::registerSpruce();
        self::registerBirch();
    }

    public static function registerOak(): void
    {
        $item = VanillaBlocks::OAK_LOG();

        self::registerForagerLevel($item, 1, 48, VanillaBlocks::OAK_LOG()->asItem()->setCount(10), new Color(255, 204, 51));
        self::registerForagerLevel($item, 2, 48, VanillaBlocks::OAK_LOG()->asItem()->setCount(20));
        self::registerForagerLevel($item, 3, 45, VanillaBlocks::OAK_LOG()->asItem()->setCount(40));
        self::registerForagerLevel($item, 4, 45, VanillaBlocks::OAK_LOG()->asItem()->setCount(64));
        self::registerForagerLevel($item, 5, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log')));
        self::registerForagerLevel($item, 6, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log'))->setCount(2));
        self::registerForagerLevel($item, 7, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log'))->setCount(4));
        self::registerForagerLevel($item, 8, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log'))->setCount(8));
        self::registerForagerLevel($item, 9, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log'))->setCount(16));
        self::registerForagerLevel($item, 10, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log'))->setCount(32));
        self::registerForagerLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('oak_log'))->setCount(64));
    }

    public static function registerBirch(): void
    {
        $item = VanillaBlocks::BIRCH_LOG();

        self::registerForagerLevel($item, 1, 48, VanillaBlocks::BIRCH_LOG()->asItem()->setCount(10), new Color(255, 251, 235));
        self::registerForagerLevel($item, 2, 48, VanillaBlocks::BIRCH_LOG()->asItem()->setCount(20));
        self::registerForagerLevel($item, 3, 45, VanillaBlocks::BIRCH_LOG()->asItem()->setCount(40));
        self::registerForagerLevel($item, 4, 45, VanillaBlocks::BIRCH_LOG()->asItem()->setCount(64));
        self::registerForagerLevel($item, 5, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log')));
        self::registerForagerLevel($item, 6, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log'))->setCount(2));
        self::registerForagerLevel($item, 7, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log'))->setCount(4));
        self::registerForagerLevel($item, 8, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log'))->setCount(8));
        self::registerForagerLevel($item, 9, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log'))->setCount(16));
        self::registerForagerLevel($item, 10, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log'))->setCount(32));
        self::registerForagerLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('birch_log'))->setCount(64));
    }

    public static function registerAcacia(): void
    {
        $item = VanillaBlocks::ACACIA_LOG();

        self::registerForagerLevel($item, 1, 48, VanillaBlocks::ACACIA_LOG()->asItem()->setCount(10), new Color(255, 102, 255));
        self::registerForagerLevel($item, 2, 48, VanillaBlocks::ACACIA_LOG()->asItem()->setCount(20));
        self::registerForagerLevel($item, 3, 45, VanillaBlocks::ACACIA_LOG()->asItem()->setCount(40));
        self::registerForagerLevel($item, 4, 45, VanillaBlocks::ACACIA_LOG()->asItem()->setCount(64));
        self::registerForagerLevel($item, 5, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log')));
        self::registerForagerLevel($item, 6, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log'))->setCount(2));
        self::registerForagerLevel($item, 7, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log'))->setCount(4));
        self::registerForagerLevel($item, 8, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log'))->setCount(8));
        self::registerForagerLevel($item, 9, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log'))->setCount(16));
        self::registerForagerLevel($item, 10, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log'))->setCount(32));
        self::registerForagerLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('acacia_log'))->setCount(64));
    }

    public static function registerJungle(): void
    {
        $item = VanillaBlocks::JUNGLE_LOG();

        self::registerForagerLevel($item, 1, 48, VanillaBlocks::JUNGLE_LOG()->asItem()->setCount(10), new Color(9, 255, 0));
        self::registerForagerLevel($item, 2, 48, VanillaBlocks::JUNGLE_LOG()->asItem()->setCount(20));
        self::registerForagerLevel($item, 3, 45, VanillaBlocks::JUNGLE_LOG()->asItem()->setCount(40));
        self::registerForagerLevel($item, 4, 45, VanillaBlocks::JUNGLE_LOG()->asItem()->setCount(64));
        self::registerForagerLevel($item, 5, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log')));
        self::registerForagerLevel($item, 6, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log'))->setCount(2));
        self::registerForagerLevel($item, 7, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log'))->setCount(4));
        self::registerForagerLevel($item, 8, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log'))->setCount(8));
        self::registerForagerLevel($item, 9, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log'))->setCount(16));
        self::registerForagerLevel($item, 10, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log'))->setCount(32));
        self::registerForagerLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('jungle_log'))->setCount(64));
    }

    public static function registerSpruce(): void
    {
        $item = VanillaBlocks::SPRUCE_LOG();

        self::registerForagerLevel($item, 1, 48, VanillaBlocks::SPRUCE_LOG()->asItem()->setCount(10), new Color(0, 204, 255));
        self::registerForagerLevel($item, 2, 48, VanillaBlocks::SPRUCE_LOG()->asItem()->setCount(20));
        self::registerForagerLevel($item, 3, 45, VanillaBlocks::SPRUCE_LOG()->asItem()->setCount(40));
        self::registerForagerLevel($item, 4, 45, VanillaBlocks::SPRUCE_LOG()->asItem()->setCount(64));
        self::registerForagerLevel($item, 5, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log')));
        self::registerForagerLevel($item, 6, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log'))->setCount(2));
        self::registerForagerLevel($item, 7, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log'))->setCount(4));
        self::registerForagerLevel($item, 8, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log'))->setCount(8));
        self::registerForagerLevel($item, 9, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log'))->setCount(16));
        self::registerForagerLevel($item, 10, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log'))->setCount(32));
        self::registerForagerLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('spruce_log'))->setCount(64));
    }

    public static function registerDarkOak(): void
    {
        $item = VanillaBlocks::DARK_OAK_LOG();

        self::registerForagerLevel($item, 1, 48, VanillaBlocks::DARK_OAK_LOG()->asItem()->setCount(10), new Color(255, 0, 102));
        self::registerForagerLevel($item, 2, 48, VanillaBlocks::DARK_OAK_LOG()->asItem()->setCount(20));
        self::registerForagerLevel($item, 3, 45, VanillaBlocks::DARK_OAK_LOG()->asItem()->setCount(40));
        self::registerForagerLevel($item, 4, 45, VanillaBlocks::DARK_OAK_LOG()->asItem()->setCount(64));
        self::registerForagerLevel($item, 5, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log')));
        self::registerForagerLevel($item, 6, 42, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log'))->setCount(2));
        self::registerForagerLevel($item, 7, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log'))->setCount(4));
        self::registerForagerLevel($item, 8, 39, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log'))->setCount(8));
        self::registerForagerLevel($item, 9, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log'))->setCount(16));
        self::registerForagerLevel($item, 10, 36, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log'))->setCount(32));
        self::registerForagerLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('dark_oak_log'))->setCount(64));
    }

    public static function registerForagerLevel(Block $block, int $level, int $baseSpeed, Item $items, ?Color $color = null): void
    {
        self::registerSpeed($block, $level, $baseSpeed);
        self::registerItems($block, $level, $items);
        self::registerColor($block, $level, $color);
    }

    public static function registerSpeed(Block $block, int $level, int $baseSpeed): void
    {
        $name = $block->getName();
        self::$blockSpeeds[$name][$level] = $baseSpeed;
    }

    public static function registerColor(Block $block, $level, $color): void
    {
        $name = $block->getName();
        self::$armorColor[$name][$level] = $color;
    }

    public static function registerItems(Block $block, int $level, Item $item): void
    {
        $name = $block->getName();
        self::$updateItems[$name][$level] = $item;
    }

    /**
     * @param mixed $name
     */
    public static function getSpeed($name, int $level): int
    {
        return self::$blockSpeeds[$name][$level];
    }

    /**
     * @param mixed $name
     * @param mixed $level
     */
    public static function getColor($name, $level): Color
    {
        return self::$armorColor[$name][$level];
    }

    /**
     * @param mixed $name
     *
     * @return Item
     */
    public static function getItems($name, int $level)
    {
        return clone self::$updateItems[$name][$level];
    }
}
