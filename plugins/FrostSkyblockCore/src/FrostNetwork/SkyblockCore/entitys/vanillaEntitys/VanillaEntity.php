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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Chicken;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Cow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\MooshroomCow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Pig;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Sheep;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\CustomAttributes;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\golem\IronGolem;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\golem\SnowGolem;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\CaveSpider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Enderman;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Endermite;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Skeleton;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Slime;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Spider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\ZombieVillager;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\item\ExtraItemRegisterHelper;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\entity\AttributeFactory;
use pocketmine\entity\Entity;
use pocketmine\entity\EntityDataHelper as Helper;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\utils\Random;
use pocketmine\world\World;

class VanillaEntity
{
    public const ALL_ENTITIES = [
        Chicken::class,
        Cow::class,
        MooshroomCow::class,
        Pig::class,
        Sheep::class,
        IronGolem::class,
        SnowGolem::class,
        CaveSpider::class,
        Creeper::class,
        Enderman::class,
        Endermite::class,
        Slime::class,
        Skeleton::class,
        Spider::class,
        Zombie::class,
        ZombieVillager::class,
    ];

    private static ?Random $random = null;

    public static function init(): void
    {
        Settings::init();

        self::registerAttributes();
        self::registerEntities();

        ExtraItemRegisterHelper::init();
    }

    public static function getRandom(): Random
    {
        if (null === self::$random) {
            self::$random = new Random(\mt_rand());
        }

        return self::$random;
    }

    private static function registerAttributes(): void
    {
        $factory = AttributeFactory::getInstance();

        $factory->register(CustomAttributes::ATTACK_KNOCKBACK, 0.00, 340282346638528859811704183484516925440.00, 0.4, false);
    }

    private static function registerEntities(): void
    {
        $factory = EntityFactory::getInstance();

        foreach (self::ALL_ENTITIES as $entityClass) {
            self::registerEntity($factory, $entityClass);
        }
    }

    /**
     * @phpstan-param class-string<Entity> $entityClass
     */
    private static function registerEntity(EntityFactory $factory, string $entityClass): void
    {
        // Did you know that bedrock entity's save ids are the same as network ids?
        $entityId = $entityClass::getNetworkTypeId();

        $factory->register($entityClass, function (World $world, CompoundTag $nbt) use ($entityClass): Entity {
            return new $entityClass(Helper::parseLocation($nbt, $world), $nbt);
        }, [$entityId, EntityUtils::getEntityNameFromId($entityId)]);
    }
}
