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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ambient\Bat;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Chicken;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Cow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\MooshroomCow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Pig;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Sheep;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\golem\IronGolem;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\golem\SnowGolem;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\CaveSpider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Enderman;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Endermite;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Slime;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Spider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\item\ExtraItemTypeIds as Ids;
use pocketmine\entity\Entity;
use pocketmine\entity\Location;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier as IID;
use pocketmine\item\SpawnEgg;
use pocketmine\math\Vector3;
use pocketmine\utils\CloningRegistryTrait;
use pocketmine\world\World;

/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 *
 * @see build/generate-registry-annotations.php
 *
 * @generate-registry-docblock
 *
 * @method static \pocketmine\item\SpawnEgg BAT_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg CAVE_SPIDER_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg CHICKEN_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg COW_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg CREEPER_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg ENDERMAN_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg ENDERMITE_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg IRON_GOLEM_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg MOOSHROOM_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg PIG_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg SHEEP_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg SLIME_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg SNOW_GOLEM_SPAWN_EGG()
 * @method static \pocketmine\item\SpawnEgg SPIDER_SPAWN_EGG()
 */
final class ExtraVanillaItems
{
    use CloningRegistryTrait;

    private function __construct()
    {
        // NOOP
    }

    protected static function setup(): void
    {
        self::registerSpawnEggs();
    }

    /**
     * @return Item[]
     *
     * @phpstan-return array<string, Item>
     */
    public static function getAll(): array
    {
        // phpstan doesn't support generic traits yet :(
        // @var Item[] $result
        return self::_registryGetAll();
    }

    protected static function register(string $name, Item $item): void
    {
        self::_registryRegister($name, $item);
    }

    private static function registerSpawnEggs(): void
    {
        self::register('endermite_spawn_egg', new class(new IID(Ids::ENDERMITE_SPAWN_EGG()), 'Endermite Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Endermite(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('mooshroom_spawn_egg', new class(new IID(Ids::MOOSHROOM_SPAWN_EGG()), 'Mooshroom Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new MooshroomCow(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('cow_spawn_egg', new class(new IID(Ids::COW_SPAWN_EGG()), 'Cow Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Cow(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('sheep_spawn_egg', new class(new IID(Ids::SHEEP_SPAWN_EGG()), 'Sheep Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Sheep(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('creeper_spawn_egg', new class(new IID(Ids::CREEPER_SPAWN_EGG()), 'Creeper Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Creeper(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('chicken_spawn_egg', new class(new IID(Ids::CHICKEN_SPAWN_EGG()), 'Chicken Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Chicken(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('pig_spawn_egg', new class(new IID(Ids::PIG_SPAWN_EGG()), 'Pig Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Pig(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('bat_spawn_egg', new class(new IID(Ids::BAT_SPAWN_EGG()), 'Bat Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Bat(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('slime_spawn_egg', new class(new IID(Ids::SLIME_SPAWN_EGG()), 'Slime Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Slime(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('enderman_spawn_egg', new class(new IID(Ids::ENDERMAN_SPAWN_EGG()), 'Enderman Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Enderman(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('spider_spawn_egg', new class(new IID(Ids::SPIDER_SPAWN_EGG()), 'Spider Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new Spider(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('cave_spider_spawn_egg', new class(new IID(Ids::CAVE_SPIDER_SPAWN_EGG()), 'Cave Spider Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new CaveSpider(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('iron_golem_spawn_egg', new class(new IID(Ids::IRON_GOLEM_SPAWN_EGG()), 'Iron Golem Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new IronGolem(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });

        self::register('snow_golem_spawn_egg', new class(new IID(Ids::SNOW_GOLEM_SPAWN_EGG()), 'Snow Golem Spawn Egg') extends SpawnEgg {
            protected function createEntity(World $world, Vector3 $pos, float $yaw, float $pitch): Entity
            {
                return (new SnowGolem(Location::fromObject($pos, $world, $yaw, $pitch)))->setPersistent();
            }
        });
    }
}
