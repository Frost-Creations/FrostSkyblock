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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\item;

use pocketmine\item\ItemTypeIds;

/**
 * Every item in {@link ExtraVanillaItems} has a corresponding constant in this class. These constants can be used to
 * identify and compare item types efficiently using {@link Item::getTypeId()}.
 *
 * @method static int BAT_SPAWN_EGG()
 * @method static int CAVE_SPIDER_SPAWN_EGG()
 * @method static int CHICKEN_SPAWN_EGG()
 * @method static int COW_SPAWN_EGG()
 * @method static int CREEPER_SPAWN_EGG()
 * @method static int ENDERMAN_SPAWN_EGG()
 * @method static int ENDERMITE_SPAWN_EGG()
 * @method static int IRON_GOLEM_SPAWN_EGG()
 * @method static int MOOSHROOM_SPAWN_EGG()
 * @method static int PIG_SPAWN_EGG()
 * @method static int SHEEP_SPAWN_EGG()
 * @method static int SLIME_SPAWN_EGG()
 * @method static int SNOW_GOLEM_SPAWN_EGG()
 * @method static int SPIDER_SPAWN_EGG()
 */
final class ExtraItemTypeIds
{
    /**
     * @var int[]
     *
     * @phpstan-var array<string, int>
     */
    private static $members;

    /**
     * @param string  $name
     * @param mixed[] $arguments
     *
     * @phpstan-param list<mixed> $arguments
     *
     * @return int
     */
    public static function __callStatic($name, $arguments)
    {
        if (\count($arguments) > 0) {
            throw new \ArgumentCountError('Expected exactly 0 arguments, '.\count($arguments).' passed');
        }

        try {
            return self::_registryFromString($name);
        } catch (\InvalidArgumentException $e) {
            throw new \Error($e->getMessage(), 0, $e);
        }
    }

    private static function setup(): void
    {
        self::register('endermite_spawn_egg');
        self::register('mooshroom_spawn_egg');
        self::register('cow_spawn_egg');
        self::register('sheep_spawn_egg');
        self::register('creeper_spawn_egg');
        self::register('chicken_spawn_egg');
        self::register('pig_spawn_egg');
        self::register('bat_spawn_egg');
        self::register('slime_spawn_egg');
        self::register('enderman_spawn_egg');
        self::register('spider_spawn_egg');
        self::register('cave_spider_spawn_egg');
        self::register('iron_golem_spawn_egg');
        self::register('snow_golem_spawn_egg');
    }

    private static function verifyName(string $name): void
    {
        if (0 === \preg_match('/^(?!\d)[A-Za-z\d_]+$/u', $name)) {
            throw new \InvalidArgumentException("Invalid member name \"{$name}\", should only contain letters, numbers and underscores, and must not start with a number");
        }
    }

    /**
     * Adds the given typeId to the registry.
     *
     * @throws \InvalidArgumentException
     */
    private static function register(string $name): void
    {
        self::verifyName($name);
        $upperName = \mb_strtoupper($name);
        if (isset(self::$members[$upperName])) {
            throw new \InvalidArgumentException("\"{$upperName}\" is already reserved");
        }
        self::$members[$upperName] = ItemTypeIds::newId();
    }

    /**
     * @internal lazy-inits the enum if necessary
     *
     * @throws \InvalidArgumentException
     */
    private static function checkInit(): void
    {
        if (null === self::$members) {
            self::$members = [];
            self::setup();
        }
    }

    /**
     * @throws \InvalidArgumentException
     */
    private static function _registryFromString(string $name): int
    {
        self::checkInit();
        $upperName = \mb_strtoupper($name);
        if (!isset(self::$members[$upperName])) {
            throw new \InvalidArgumentException('No such registry member: '.self::class.'::'.$upperName);
        }

        return self::$members[$upperName];
    }
}
