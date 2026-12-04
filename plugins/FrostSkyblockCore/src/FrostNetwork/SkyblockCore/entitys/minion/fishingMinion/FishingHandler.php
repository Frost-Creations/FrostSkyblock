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

namespace FrostNetwork\SkyblockCore\entitys\minion\fishingMinion;

use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\utils\WeightedRandom;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;

class FishingHandler
{
    private static array $blockSpeeds = [];
    private static array $updateItems = [];
    private static array $armorColor = [];

    private static WeightedRandom $random;

    public static function init(): void
    {
        self::setupLoot();
        self::registerFish();
    }

    public static function setupLoot(): void
    {
        $arr = [
            50 => VanillaItems::RAW_FISH(),
            25 => VanillaItems::RAW_SALMON(),
            12 => VanillaItems::PUFFERFISH(),
            4 => VanillaItems::CLOWNFISH(),
            3 => VanillaItems::PRISMARINE_CRYSTALS(),
            3 => VanillaItems::PRISMARINE_SHARD(),
            3 => VanillaBlocks::SPONGE()->asItem(),
        ];

        self::$random = new WeightedRandom();

        foreach ($arr as $k => $v) {
            self::$random->add($v, $k);
        }

        self::$random->setup();
    }

    public static function registerFish(): void
    {
        $item = VanillaItems::RAW_FISH();

        self::registerFishingLevel($item, 1, 78, VanillaItems::RAW_FISH()->setCount(10), new Color(0, 255, 255));
        self::registerFishingLevel($item, 2, 75, VanillaItems::RAW_FISH()->setCount(20));
        self::registerFishingLevel($item, 3, 73, VanillaItems::RAW_FISH()->setCount(40));
        self::registerFishingLevel($item, 4, 72, VanillaItems::RAW_FISH()->setCount(64));
        self::registerFishingLevel($item, 5, 68, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_fish')));
        self::registerFishingLevel($item, 6, 68, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_fish'))->setCount(2));
        self::registerFishingLevel($item, 7, 62, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_fish'))->setCount(8));
        self::registerFishingLevel($item, 8, 62, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_fish'))->setCount(16));
        self::registerFishingLevel($item, 9, 53, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_fish'))->setCount(32));
        self::registerFishingLevel($item, 10, 53, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_fish'))->setCount(64));
        self::registerFishingLevel($item, 11, 30, EnchantedItem::get(StringToItemParser::getInstance()->parse('cooked_fish')));
    }

    public static function registerFishingLevel(Item $block, int $level, int $baseSpeed, Item $items, ?Color $color = null): void
    {
        self::registerSpeed($block, $level, $baseSpeed);
        self::registerItems($block, $level, $items);
        self::registerColor($block, $level, $color);
    }

    public static function registerSpeed(Item $block, int $level, int $baseSpeed): void
    {
        $name = $block->getName();
        self::$blockSpeeds[$name][$level] = $baseSpeed;
    }

    public static function registerColor(Item $block, $level, $color): void
    {
        $name = $block->getName();
        self::$armorColor[$name][$level] = $color;
    }

    public static function registerItems(Item $block, int $level, Item $item): void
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

    public static function getRandomLoottable(): WeightedRandom
    {
        return self::$random;
    }
}
