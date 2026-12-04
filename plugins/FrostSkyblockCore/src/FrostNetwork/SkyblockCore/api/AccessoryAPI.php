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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Skeleton;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\math\AxisAlignedBB;
use pocketmine\world\World;

class AccessoryAPI extends BaseAPI
{
    public static array $accessoryEffects = [];
    public static array $playerRegion = [];

    public static function getFinalDamage(FrostPlayer $player, int $damage, Mob $entity): int
    {
        $finalDamage = $damage;

        if ($player->getSession()->hasAccessory(API::getItem(CustomItemIds::ZOMBIE_TALISMAN)) && $entity instanceof Zombie) {
            $percent = (5 / 100) * $finalDamage;

            return (int) ($finalDamage -= $percent);
        }

        if ($player->getSession()->hasAccessory(API::getItem(CustomItemIds::SKELETON_TALISMAN)) && $entity instanceof Skeleton) {
            $percent = (5 / 100) * $finalDamage;

            return (int) ($finalDamage -= $percent);
        }

        return $finalDamage;
    }

    public static function affinityAccessory(FrostPlayer $player): void
    {
        $name = $player->getName();
        $pos = $player->getPosition();

        $regions = [
            'farming' => new AxisAlignedBB(7.00, (float) World::Y_MIN, 204.00, 159.00, (float) World::Y_MAX, 373.00),
            'forest' => new AxisAlignedBB(-481.00, (float) World::Y_MIN, -493.00, -225.00, (float) World::Y_MAX, -113.00),
            'mine' => new AxisAlignedBB(244.00, (float) World::Y_MIN, -22.00, 476.00, (float) World::Y_MAX, 276.00),
            'graveyard' => new AxisAlignedBB(-441.00, (float) World::Y_MIN, -64.00, -269.00, (float) World::Y_MAX, 82.00),
        ];

        $currentRegion = self::$playerRegion[$name] ?? null;
        $newRegion = 'village';

        foreach ($regions as $regionName => $bb) {
            if ($bb->isVectorInXZ($pos)) {
                $newRegion = $regionName;

                break;
            }
        }

        if ($currentRegion === $newRegion) {
            return;
        }

        self::$playerRegion[$name] = $newRegion;

        self::remove($player, $name);

        $session = $player->getSession();

        if ('village' === $newRegion && $session->hasAccessory(API::getItem(CustomItemIds::VILLAGE_AFFINITY_TALISMAN))) {
            $player->getSession()->setSpeed($session->getSpeed() + 10);
            self::$accessoryEffects[$name]['village_affinity'] = true;
        }

        if ('mine' === $newRegion && $session->hasAccessory(API::getItem(CustomItemIds::MINE_AFFINITY_TALISMAN))) {
            $player->getSession()->setSpeed($session->getSpeed() + 25);
            self::$accessoryEffects[$name]['mine_affinity'] = true;
        }
    }

    public static function remove(FrostPlayer $player, string $name): void
    {
        if (isset(self::$accessoryEffects[$name]['village_affinity'])) {
            unset(self::$accessoryEffects[$name]['village_affinity']);
            $player->getSession()->setSpeed($player->getSession()->getSpeed() - 10);
        }

        if (isset(self::$accessoryEffects[$name]['mine_affinity'])) {
            unset(self::$accessoryEffects[$name]['mine_affinity']);
            $player->getSession()->setSpeed($player->getSession()->getSpeed() - 25);
        }
    }
}
