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

namespace FrostNetwork\SkyblockCore\entitys\minion\farmerMinion;

use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;

class FarmerHandler
{
    private static array $blockSpeeds = [];
    private static array $updateItems = [];
    private static array $armorColor = [];

    public static function init(): void
    {
        self::registerWheat();
        self::registerSugarcane();
        self::registerPotatoes();
        self::registerCarrots();
        self::registerMelons();
        self::registerPumpkins();
    }

    public static function registerPumpkins(): void
    {
        $item = VanillaBlocks::PUMPKIN();

        self::registerFarmerLevel($item, 1, 32, VanillaBlocks::PUMPKIN()->asItem()->setCount(10), new Color(255, 183, 11));
        self::registerFarmerLevel($item, 2, 32, VanillaBlocks::PUMPKIN()->asItem()->setCount(20));
        self::registerFarmerLevel($item, 3, 30, VanillaBlocks::PUMPKIN()->asItem()->setCount(40));
        self::registerFarmerLevel($item, 4, 30, VanillaBlocks::PUMPKIN()->asItem()->setCount(64));
        self::registerFarmerLevel($item, 5, 27, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(1));
        self::registerFarmerLevel($item, 6, 27, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(2));
        self::registerFarmerLevel($item, 7, 24, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(4));
        self::registerFarmerLevel($item, 8, 24, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(8));
        self::registerFarmerLevel($item, 9, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(16));
        self::registerFarmerLevel($item, 10, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(32));
        self::registerFarmerLevel($item, 11, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('pumpkin'))->setCount(64));
    }

    public static function registerWheat(): void
    {
        $item = VanillaBlocks::WHEAT();

        self::registerFarmerLevel($item, 1, 15, VanillaItems::WHEAT()->setCount(10), new Color(255, 199, 11));
        self::registerFarmerLevel($item, 2, 15, VanillaItems::WHEAT()->setCount(20));
        self::registerFarmerLevel($item, 3, 13, VanillaItems::WHEAT()->setCount(40));
        self::registerFarmerLevel($item, 4, 13, VanillaItems::WHEAT()->setCount(64));
        self::registerFarmerLevel($item, 5, 11, VanillaBlocks::HAY_BALE()->asItem()->setCount(12));
        self::registerFarmerLevel($item, 6, 11, VanillaBlocks::HAY_BALE()->asItem()->setCount(24));
        self::registerFarmerLevel($item, 7, 10, VanillaBlocks::HAY_BALE()->asItem()->setCount(48));
        self::registerFarmerLevel($item, 8, 10, VanillaBlocks::HAY_BALE()->asItem()->setCount(64));
        self::registerFarmerLevel($item, 9, 9, EnchantedItem::get(StringToItemParser::getInstance()->parse('hay_bale'))->setCount(1));
        self::registerFarmerLevel($item, 10, 9, EnchantedItem::get(StringToItemParser::getInstance()->parse('hay_bale'))->setCount(2));
        self::registerFarmerLevel($item, 11, 8, EnchantedItem::get(StringToItemParser::getInstance()->parse('hay_bale'))->setCount(4));
    }

    public static function registerCarrots(): void
    {
        $item = VanillaBlocks::CARROTS();

        self::registerFarmerLevel($item, 1, 20, VanillaItems::CARROT()->setCount(16), new Color(238, 207, 108));
        self::registerFarmerLevel($item, 2, 20, VanillaItems::CARROT()->setCount(32));
        self::registerFarmerLevel($item, 3, 18, VanillaItems::CARROT()->setCount(64));
        self::registerFarmerLevel($item, 4, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('carrot'))->setCount(1));
        self::registerFarmerLevel($item, 5, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('carrot'))->setCount(3));
        self::registerFarmerLevel($item, 6, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('carrot'))->setCount(8));
        self::registerFarmerLevel($item, 7, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('carrot'))->setCount(16));
        self::registerFarmerLevel($item, 8, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('carrot'))->setCount(32));
        self::registerFarmerLevel($item, 9, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('carrot'))->setCount(64));
        self::registerFarmerLevel($item, 10, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('golden_carrot'))->setCount(1));
        self::registerFarmerLevel($item, 11, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('golden_carrot'))->setCount(2));
    }

    public static function registerMelons(): void
    {
        $item = VanillaBlocks::MELON();

        self::registerFarmerLevel($item, 1, 24, VanillaItems::MELON()->setCount(32), new Color(43, 255, 0));
        self::registerFarmerLevel($item, 2, 24, VanillaItems::MELON()->setCount(64));
        self::registerFarmerLevel($item, 3, 22, VanillaBlocks::MELON()->asItem()->setCount(16));
        self::registerFarmerLevel($item, 4, 22, VanillaBlocks::MELON()->asItem()->setCount(32));
        self::registerFarmerLevel($item, 5, 21, VanillaBlocks::MELON()->asItem()->setCount(64));
        self::registerFarmerLevel($item, 6, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('melon'))->setCount(8));
        self::registerFarmerLevel($item, 7, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('melon'))->setCount(16));
        self::registerFarmerLevel($item, 8, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('melon'))->setCount(32));
        self::registerFarmerLevel($item, 9, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('melon'))->setCount(64));
        self::registerFarmerLevel($item, 10, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('melon_block'))->setCount(1));
        self::registerFarmerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('melon_block'))->setCount(2));
    }

    public static function registerSugarcane(): void
    {
        $item = VanillaBlocks::SUGARCANE();

        self::registerFarmerLevel($item, 1, 22, VanillaBlocks::SUGARCANE()->asItem()->setCount(16), new Color(84, 235, 53));
        self::registerFarmerLevel($item, 2, 22, VanillaBlocks::SUGARCANE()->asItem()->setCount(32));
        self::registerFarmerLevel($item, 3, 20, VanillaBlocks::SUGARCANE()->asItem()->setCount(64));
        self::registerFarmerLevel($item, 4, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugar'))->setCount(1));
        self::registerFarmerLevel($item, 5, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugar'))->setCount(3));
        self::registerFarmerLevel($item, 6, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugar'))->setCount(8));
        self::registerFarmerLevel($item, 7, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugar'))->setCount(16));
        self::registerFarmerLevel($item, 8, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugar'))->setCount(32));
        self::registerFarmerLevel($item, 9, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugar'))->setCount(64));
        self::registerFarmerLevel($item, 10, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugarcane'))->setCount(1));
        self::registerFarmerLevel($item, 11, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('sugarcane'))->setCount(2));
    }

    public static function registerPotatoes(): void
    {
        $item = VanillaBlocks::POTATOES();

        self::registerFarmerLevel($item, 1, 20, VanillaBlocks::POTATOES()->asItem()->setCount(16), new Color(255, 205, 0));
        self::registerFarmerLevel($item, 2, 20, VanillaBlocks::POTATOES()->asItem()->setCount(32));
        self::registerFarmerLevel($item, 3, 18, VanillaBlocks::POTATOES()->asItem()->setCount(64));
        self::registerFarmerLevel($item, 4, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(1));
        self::registerFarmerLevel($item, 5, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(3));
        self::registerFarmerLevel($item, 6, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(8));
        self::registerFarmerLevel($item, 7, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(16));
        self::registerFarmerLevel($item, 8, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(32));
        self::registerFarmerLevel($item, 9, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(64));
        self::registerFarmerLevel($item, 10, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(64));
        self::registerFarmerLevel($item, 11, 10, EnchantedItem::get(StringToItemParser::getInstance()->parse('potato'))->setCount(64));
    }

    public static function registerFarmerLevel(Block $block, int $level, int $baseSpeed, Item $items, ?Color $color = null): void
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
