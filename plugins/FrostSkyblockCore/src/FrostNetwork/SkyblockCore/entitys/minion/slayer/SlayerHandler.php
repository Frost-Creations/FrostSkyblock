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

namespace FrostNetwork\SkyblockCore\entitys\minion\slayer;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Chicken;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Cow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Pig;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Sheep;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\CaveSpider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Skeleton;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Slime;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Spider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\color\Color;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;

class SlayerHandler
{
    private static array $classSpeeds = [];
    private static array $updateItems = [];
    private static array $armorColor = [];

    public static function init(): void
    {
        self::registerSlime();
        self::registerSkeleton();
        self::registerZombie();
        self::registerSpider();
        self::registerCaveSpider();
        self::registerCreeper();

        self::registerSheep();
        self::registerChicken();
        self::registerPig();
        self::registerCow();
    }

    public static function registerChicken(): void
    {
        $item = Chicken::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::RAW_CHICKEN()->setCount(10), new Color(235, 235, 235));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::RAW_CHICKEN()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::RAW_CHICKEN()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::RAW_CHICKEN()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(2));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(4));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(8));
        self::registerSlayerLevel($item, 9, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(16));
        self::registerSlayerLevel($item, 10, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(32));
        self::registerSlayerLevel($item, 11, 15, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_chicken'))->setCount(64));
    }

    public static function registerCreeper(): void
    {
        $item = Creeper::class;

        self::registerSlayerLevel($item, 1, 27, VanillaItems::GUNPOWDER()->setCount(10), new Color(13, 255, 4));
        self::registerSlayerLevel($item, 2, 27, VanillaItems::GUNPOWDER()->setCount(20));
        self::registerSlayerLevel($item, 3, 25, VanillaItems::GUNPOWDER()->setCount(40));
        self::registerSlayerLevel($item, 4, 25, VanillaItems::GUNPOWDER()->setCount(64));
        self::registerSlayerLevel($item, 5, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(1));
        self::registerSlayerLevel($item, 6, 23, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(4));
        self::registerSlayerLevel($item, 7, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(8));
        self::registerSlayerLevel($item, 8, 21, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(16));
        self::registerSlayerLevel($item, 9, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(32));
        self::registerSlayerLevel($item, 10, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(48));
        self::registerSlayerLevel($item, 11, 14, EnchantedItem::get(StringToItemParser::getInstance()->parse('gunpowder'))->setCount(64));
    }

    public static function registerCow(): void
    {
        $item = Cow::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::RAW_BEEF()->setCount(10), new Color(51, 25, 0));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::RAW_BEEF()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::RAW_BEEF()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::RAW_BEEF()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_beef'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_beef'))->setCount(4));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_beef'))->setCount(8));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_beef'))->setCount(16));
        self::registerSlayerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_beef'))->setCount(32));
        self::registerSlayerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_beef'))->setCount(64));
        self::registerSlayerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('leather'))->setCount(32));
    }

    public static function registerPig(): void
    {
        $item = Pig::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::RAW_PORKCHOP()->setCount(10), new Color(255, 0, 255));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::RAW_PORKCHOP()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::RAW_PORKCHOP()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::RAW_PORKCHOP()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_porkchop'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_porkchop'))->setCount(3));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_porkchop'))->setCount(8));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_porkchop'))->setCount(16));
        self::registerSlayerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_porkchop'))->setCount(32));
        self::registerSlayerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_porkchop'))->setCount(64));
        self::registerSlayerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('cooked_porkchop'))->setCount(1));
    }

    public static function registerSheep(): void
    {
        $item = Sheep::class;

        self::registerSlayerLevel($item, 1, 24, VanillaItems::RAW_MUTTON()->setCount(10), new Color(0, 204, 204));
        self::registerSlayerLevel($item, 2, 24, VanillaItems::RAW_MUTTON()->setCount(20));
        self::registerSlayerLevel($item, 3, 22, VanillaItems::RAW_MUTTON()->setCount(40));
        self::registerSlayerLevel($item, 4, 22, VanillaItems::RAW_MUTTON()->setCount(64));
        self::registerSlayerLevel($item, 5, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_mutton'))->setCount(1));
        self::registerSlayerLevel($item, 6, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_mutton'))->setCount(3));
        self::registerSlayerLevel($item, 7, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_mutton'))->setCount(8));
        self::registerSlayerLevel($item, 8, 18, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_mutton'))->setCount(16));
        self::registerSlayerLevel($item, 9, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_mutton'))->setCount(32));
        self::registerSlayerLevel($item, 10, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('raw_mutton'))->setCount(64));
        self::registerSlayerLevel($item, 11, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('cooked_mutton'))->setCount(1));
    }

    public static function registerSkeleton(): void
    {
        $item = Skeleton::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::BONE()->setCount(10), new Color(192, 192, 192));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::BONE()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::BONE()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::BONE()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(2));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(4));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(8));
        self::registerSlayerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(16));
        self::registerSlayerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(32));
        self::registerSlayerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('bone'))->setCount(64));
    }

    public static function registerSpider(): void
    {
        $item = Spider::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::STRING()->setCount(10), new Color(51, 51, 0));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::STRING()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::STRING()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::STRING()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(2));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(4));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(8));
        self::registerSlayerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(16));
        self::registerSlayerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(32));
        self::registerSlayerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('string'))->setCount(64));
    }

    public static function registerCaveSpider(): void
    {
        $item = CaveSpider::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::SPIDER_EYE()->setCount(10), new Color(51, 51, 0));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::SPIDER_EYE()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::SPIDER_EYE()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::SPIDER_EYE()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('spider_eye'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('spider_eye'))->setCount(3));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('spider_eye'))->setCount(8));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('spider_eye'))->setCount(16));
        self::registerSlayerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('spider_eye'))->setCount(32));
        self::registerSlayerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('spider_eye'))->setCount(64));
        self::registerSlayerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('fermented_spider_eye'))->setCount(2));
    }

    public static function registerZombie(): void
    {
        $item = Zombie::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::ROTTEN_FLESH()->setCount(10), new Color(0, 255, 0));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::ROTTEN_FLESH()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::ROTTEN_FLESH()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::ROTTEN_FLESH()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(2));
        self::registerSlayerLevel($item, 7, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(4));
        self::registerSlayerLevel($item, 8, 20, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(8));
        self::registerSlayerLevel($item, 9, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(16));
        self::registerSlayerLevel($item, 10, 17, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(32));
        self::registerSlayerLevel($item, 11, 13, EnchantedItem::get(StringToItemParser::getInstance()->parse('rotten_flesh'))->setCount(64));
    }

    public static function registerSlime(): void
    {
        $item = Slime::class;

        self::registerSlayerLevel($item, 1, 26, VanillaItems::SLIMEBALL()->setCount(10), new Color(0, 255, 0));
        self::registerSlayerLevel($item, 2, 26, VanillaItems::SLIMEBALL()->setCount(20));
        self::registerSlayerLevel($item, 3, 24, VanillaItems::SLIMEBALL()->setCount(40));
        self::registerSlayerLevel($item, 4, 24, VanillaItems::SLIMEBALL()->setCount(64));
        self::registerSlayerLevel($item, 5, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('slimeball'))->setCount(1));
        self::registerSlayerLevel($item, 6, 22, EnchantedItem::get(StringToItemParser::getInstance()->parse('slimeball'))->setCount(3));
        self::registerSlayerLevel($item, 7, 19, EnchantedItem::get(StringToItemParser::getInstance()->parse('slimeball'))->setCount(8));
        self::registerSlayerLevel($item, 8, 19, EnchantedItem::get(StringToItemParser::getInstance()->parse('slimeball'))->setCount(16));
        self::registerSlayerLevel($item, 9, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('slimeball'))->setCount(32));
        self::registerSlayerLevel($item, 10, 16, EnchantedItem::get(StringToItemParser::getInstance()->parse('slimeball'))->setCount(64));
        self::registerSlayerLevel($item, 11, 12, EnchantedItem::get(StringToItemParser::getInstance()->parse('slime_block'))->setCount(1));
    }

    public static function registerSlayerLevel($class, int $level, int $baseSpeed, Item $items, ?Color $color = null): void
    {
        self::registerSpeed($class, $level, $baseSpeed);
        self::registerItems($class, $level, $items);
        self::registerColor($class, $level, $color);
    }

    public static function registerSpeed($class, int $level, int $baseSpeed): void
    {
        self::$classSpeeds[$class][$level] = $baseSpeed;
    }

    public static function registerColor($class, $level, $color): void
    {
        self::$armorColor[$class][$level] = $color;
    }

    public static function registerItems($class, int $level, Item $item): void
    {
        self::$updateItems[$class][$level] = $item;
    }

    /**
     * @param mixed $class
     */
    public static function getSpeed($class, int $level): int
    {
        return self::$classSpeeds[$class][$level];
    }

    /**
     * @param mixed $class
     * @param mixed $level
     */
    public static function getColor($class, $level): Color
    {
        return self::$armorColor[$class][$level];
    }

    /**
     * @param mixed $class
     *
     * @return Item
     */
    public static function getItems($class, int $level)
    {
        return clone self::$updateItems[$class][$level];
    }
}
