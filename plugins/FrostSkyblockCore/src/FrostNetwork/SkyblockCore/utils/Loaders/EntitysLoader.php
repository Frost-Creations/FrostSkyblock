<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\utils\Loaders;

use customiesdevs\customies\entity\CustomiesEntityFactory;
use FrostNetwork\SkyblockCore\entitys\minion\farmerMinion\FarmerMinion;
use FrostNetwork\SkyblockCore\entitys\minion\fishingMinion\FishingMinion;
use FrostNetwork\SkyblockCore\entitys\minion\foragingMinion\ForagingMinion;
use FrostNetwork\SkyblockCore\entitys\minion\minerMinion\MinerMinion;
use FrostNetwork\SkyblockCore\entitys\minion\slayer\SlayerMinion;
use FrostNetwork\SkyblockCore\entitys\objects\HealthEntity;
use FrostNetwork\SkyblockCore\entitys\objects\TargetDummy;
use FrostNetwork\SkyblockCore\entitys\pet\TeddyPetEntity;
use FrostNetwork\SkyblockCore\entitys\pet\VoidCatPetEntity;
use FrostNetwork\SkyblockCore\entitys\pet\YetiPetEntity;
use FrostNetwork\SkyblockCore\entitys\projectile\FishingHook;
use FrostNetwork\SkyblockCore\entitys\projectile\FrostArrow;
use FrostNetwork\SkyblockCore\entitys\projectile\SplashHastePotionEntity;
use FrostNetwork\SkyblockCore\entitys\projectile\StonePlatformProjectile;
use FrostNetwork\SkyblockCore\items\ability\GolemFallingBlock;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\entity\Human;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

final class EntitysLoader
{
    public static function init(): void
    {
        EntityFactory::getInstance()->register(HealthEntity::class, function (World $world, CompoundTag $nbt): HealthEntity {
            return new HealthEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ['entity:heeathentity', 'HealthEntity']);

        EntityFactory::getInstance()->register(MinerMinion::class, function (World $world, CompoundTag $nbt): MinerMinion {
            return new MinerMinion(EntityDataHelper::parseLocation($nbt, $world), Human::parseSkinNBT($nbt), $nbt);
        }, ['entity:miner', 'miner']);

        EntityFactory::getInstance()->register(FarmerMinion::class, function (World $world, CompoundTag $nbt): FarmerMinion {
            return new FarmerMinion(EntityDataHelper::parseLocation($nbt, $world), Human::parseSkinNBT($nbt), $nbt);
        }, ['entity:farmer', 'farmer']);

        EntityFactory::getInstance()->register(ForagingMinion::class, function (World $world, CompoundTag $nbt): ForagingMinion {
            return new ForagingMinion(EntityDataHelper::parseLocation($nbt, $world), Human::parseSkinNBT($nbt), $nbt);
        }, ['entity:foraging', 'forgaing']);

        EntityFactory::getInstance()->register(FishingMinion::class, function (World $world, CompoundTag $nbt): FishingMinion {
            return new FishingMinion(EntityDataHelper::parseLocation($nbt, $world), Human::parseSkinNBT($nbt), $nbt);
        }, ['entity:fishing', 'fishing']);

        EntityFactory::getInstance()->register(SlayerMinion::class, function (World $world, CompoundTag $nbt): SlayerMinion {
            return new SlayerMinion(EntityDataHelper::parseLocation($nbt, $world), Human::parseSkinNBT($nbt), $nbt);
        }, ['entity:slayer', 'slayer']);

        EntityFactory::getInstance()->register(FishingHook::class, function (World $world, CompoundTag $nbt): FishingHook {
            return new FishingHook(EntityDataHelper::parseLocation($nbt, $world), null, $nbt);
        }, ['FishingHook']);

        EntityFactory::getInstance()->register(StonePlatformProjectile::class, function (World $world, CompoundTag $nbt): StonePlatformProjectile {
            return new StonePlatformProjectile(EntityDataHelper::parseLocation($nbt, $world), null, $nbt);
        }, ['StonePlatformProjectile']);

        EntityFactory::getInstance()->register(SplashHastePotionEntity::class, function (World $world, CompoundTag $nbt): SplashHastePotionEntity {
            return new SplashHastePotionEntity(EntityDataHelper::parseLocation($nbt, $world), null, 1, 180, $nbt);
        }, ['SplashHastePotionEntity', 'frost:splash_haste_potion_entity']);

        EntityFactory::getInstance()->register(FrostArrow::class, function (World $world, CompoundTag $nbt): FrostArrow {
            return new FrostArrow(EntityDataHelper::parseLocation($nbt, $world), null, $nbt);
        }, ['FrostArrow', 'frost:arrow']);

        EntityFactory::getInstance()->register(\FrostNetwork\SkyblockCore\entitys\slayer\zombie\RevenantHorror::class, function (World $world, CompoundTag $nbt): \FrostNetwork\SkyblockCore\entitys\slayer\zombie\RevenantHorror {
            return new \FrostNetwork\SkyblockCore\entitys\slayer\zombie\RevenantHorror(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ['RevenantHorror', 'slayer:revenant_horror']);

        EntityFactory::getInstance()->register(\FrostNetwork\SkyblockCore\entitys\slayer\zombie\AtonedHorror::class, function (World $world, CompoundTag $nbt): \FrostNetwork\SkyblockCore\entitys\slayer\zombie\AtonedHorror {
            return new \FrostNetwork\SkyblockCore\entitys\slayer\zombie\AtonedHorror(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ['AtonedHorror', 'slayer:atoned_horror']);

        EntityFactory::getInstance()->register(\FrostNetwork\SkyblockCore\entitys\slayer\zombie\MinibossEntity::class, function (World $world, CompoundTag $nbt): \FrostNetwork\SkyblockCore\entitys\slayer\zombie\MinibossEntity {
            return new \FrostNetwork\SkyblockCore\entitys\slayer\zombie\MinibossEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ['MinibossEntity', 'slayer:miniboss']);

        EntityFactory::getInstance()->register(GolemFallingBlock::class, function (World $world, CompoundTag $nbt): GolemFallingBlock {
            return new GolemFallingBlock(EntityDataHelper::parseLocation($nbt, $world), GolemFallingBlock::parseBlockNBT(RuntimeBlockStateRegistry::getInstance(), $nbt), $nbt);
        }, ['GolemFallingBlock', 'frost:golem_falling_block']);

        CustomiesEntityFactory::getInstance()->registerEntity(TargetDummy::class, 'targetdummy:target_dummy');
        CustomiesEntityFactory::getInstance()->registerEntity(YetiPetEntity::class, 'frost:yeti_pet');
        CustomiesEntityFactory::getInstance()->registerEntity(TeddyPetEntity::class, 'frost:teddy_pet');
        CustomiesEntityFactory::getInstance()->registerEntity(VoidCatPetEntity::class, 'frost:void_cat');
    }
}
