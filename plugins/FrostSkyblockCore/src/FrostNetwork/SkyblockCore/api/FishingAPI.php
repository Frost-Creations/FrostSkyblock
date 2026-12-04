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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\api\skills\FishingSkill;
use FrostNetwork\SkyblockCore\entitys\projectile\FishingHook;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\utils\WeightedRandom;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Location;
use pocketmine\entity\object\ItemEntity;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\world\Position;

class FishingAPI extends BaseAPI
{
    public static array $hooks = [];

    public static array $fishingtime = [];

    public static array $bubbletime = [];

    public static array $x = [];
    public static array $y = [];
    public static array $z = [];

    public static int $max_waiting_time = 80;
    private static array $fishing = [];

    private static WeightedRandom $randomNormal;
    private static WeightedRandom $randomGood;
    private static WeightedRandom $randomGreat;

    public static function init(): void
    {
        self::$randomNormal = new WeightedRandom();
        self::$randomGood = new WeightedRandom();
        self::$randomGreat = new WeightedRandom();

        self::setupNormalCatch();
        self::setupGreatCatch();
        self::setupGoodCatch();

        self::$randomGreat->setup();
        self::$randomGood->setup();
        self::$randomNormal->setup();
    }

    public static function getRandomGood(): WeightedRandom
    {
        return self::$randomGood;
    }

    public static function getRandomGreat(): WeightedRandom
    {
        return self::$randomGreat;
    }

    public static function getRandomNormal(): WeightedRandom
    {
        return self::$randomNormal;
    }

    public static function getLootedWeightedRandom(int $fishingLevel): WeightedRandom
    {
        $treasureChance = self::getTreasureChance($fishingLevel);

        if (mt_rand(1, 10000) <= ($treasureChance * 100)) {
            if (1 === mt_rand(1, 10)) {
                return self::getRandomGreat();
            }

            return self::getRandomGood();
        }

        return self::getRandomNormal();
    }

    public static function getTargetPosition(FrostPlayer $player, float $distance = 6.0): Vector3
    {
        return $player->getEyePos()->addVector($player->getDirectionVector()->multiply($distance));
    }

    public static function handleFishingDrop(FrostPlayer $player): void
    {
        $playerName = $player->getName();

        if (!isset(self::$bubbletime[$playerName])) {
            return;
        }

        if (isset(self::$x[$playerName], self::$y[$playerName], self::$z[$playerName])) {
            $pos = new Position(self::$x[$playerName], self::$y[$playerName], self::$z[$playerName], $player->getWorld());

            $item_drop = null;
            $level = $player->getSession()->getSkillLevel('Fishing');
            foreach (self::getLootedWeightedRandom($level)->generate(1) as $v) {
                $item_drop = $v;
            }

            $item_drop_entity = clone $item_drop[0];
            $item_drop_entity->setLore(['fishing_animation_item']);
            $item_drop_entity->setCount(1);

            $itemEntity = new ItemEntity(Location::fromObject($pos->asVector3()->add(0, 2, 0), $player->getWorld(), lcg_value() * 360, 0), $item_drop_entity);
            $itemEntity->setPickupDelay(300);
            $itemEntity->setDespawnDelay(60);
            $itemEntity->setNameTagVisible();
            $itemEntity->setNameTagAlwaysVisible();
            $itemEntity->setHasGravity(false);
            $itemEntity->spawnToAll();

            API::giveItemsToPlayer($player, $item_drop[0]);
            $player->sendTitle($item_drop[2]);
            $player->getSession()->increaseSkillXp(FishingSkill::id(), $item_drop[1]);
        }

        unset(self::$bubbletime[$playerName]);
    }

    public static function isFishing(FrostPlayer $player): bool
    {
        return isset(self::$fishing[$player->getPlayerInfo()->getUsername()]);
    }

    public static function unsetFishing(FrostPlayer $player): void
    {
        if (self::isFishing($player)) {
            unset(self::$fishing[$player->getPlayerInfo()->getUsername()]);
        }
    }

    public static function setFishing(FrostPlayer $player, FishingHook $hook): void
    {
        if (!self::isFishing($player)) {
            self::$fishing[$player->getPlayerInfo()->getUsername()] = $hook;
        }
    }

    public static function getFishingHook(FrostPlayer $player): ?FishingHook
    {
        return self::$fishing[$player->getPlayerInfo()->getUsername()];
    }

    private static function setupNormalCatch(): void
    {
        self::$randomNormal->add([VanillaItems::RAW_FISH(), 25, '§rNormal Catch!'], 60);
        self::$randomNormal->add([VanillaItems::RAW_SALMON(), 35, '§rNormal Catch!'], 25);
        self::$randomNormal->add([VanillaItems::PUFFERFISH(), 50, '§rNormal Catch!'], 13);
        self::$randomNormal->add([VanillaItems::CLOWNFISH(), 100, '§rNormal Catch!'], 4);
        self::$randomNormal->add([VanillaItems::CLAY(), 30, '§rNormal Catch!'], 15);
    }

    private static function setupGoodCatch(): void
    {
        self::$randomGood->add([VanillaBlocks::SPONGE()->asItem(), 160, '§eGood Catch!'], 5);
        self::$randomGood->add([VanillaBlocks::SEA_LANTERN()->asItem(), 160, '§eGood Catch!'], 8);
        self::$randomGood->add([VanillaItems::PRISMARINE_CRYSTALS(), 50, '§eGood Catch!'], 5);
        self::$randomGood->add([VanillaItems::PRISMARINE_SHARD(), 50, '§eGood Catch!'], 5);
    }

    private static function setupGreatCatch(): void
    {
        self::$randomGreat->add([EnchantedItem::get(VanillaItems::CLAY()), 300, '§5Great Catch!'], 160);
        self::$randomGreat->add([EnchantedItem::get(VanillaItems::IRON_INGOT()), 300, '§5Great Catch!'], 240);
        self::$randomGreat->add([EnchantedItem::get(VanillaItems::GOLD_INGOT()), 300, '§5Great Catch!'], 160);
        self::$randomGreat->add([EnchantedItem::get(VanillaItems::DIAMOND()), 300, '§5Great Catch!'], 160);
    }

    private static function getTreasureChance(int $fishingLevel): float
    {
        return $fishingLevel * 0.4;
    }
}
