<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\tasks;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\ZombieVillager;
use pocketmine\block\BlockTypeIds;
use pocketmine\entity\Location;
use pocketmine\math\Vector3;
use pocketmine\scheduler\Task;
use pocketmine\Server;

class SlayerMobSpawnTask extends Task
{
    private const MAX_MOBS_PER_ZONE = 50;
    private const RESUME_THRESHOLD_RATIO = 0.4; // Resume spawning when <= 40% capacity (20 mobs)

    /** @var array<string, bool> */
    private static array $paused = [];

    public function onRun(): void
    {
        if (!API::isHubServer()) {
            return;
        }

        $server = Server::getInstance();
        if ($server->getTicksPerSecond() < 15.0) {
            return;
        }

        $zones = ZoneAPI::getZones();
        if (empty($zones)) {
            return;
        }

        $worldManager = $server->getWorldManager();

        foreach ($zones as $zone) {
            $world = $worldManager->getWorldByName($zone->world);
            if (null === $world || !$world->isLoaded()) {
                continue;
            }

            // Check if any player is online in this world to avoid spawning in empty worlds
            $hasPlayers = false;
            foreach ($world->getPlayers() as $player) {
                if ($player->isOnline()) {
                    $hasPlayers = true;
                    break;
                }
            }
            if (!$hasPlayers) {
                continue;
            }

            $zoneKey = strtolower($zone->name);
            if (!isset(self::$paused[$zoneKey])) {
                self::$paused[$zoneKey] = false;
            }

            // 1. Count active mobs inside zone and enforce strict max cap / boundary rules
            $mobsInZone = 0;
            $excessEntities = [];

            foreach ($world->getEntities() as $entity) {
                if ($entity->isClosed() || $entity->isFlaggedForDespawn()) {
                    continue;
                }

                // Exclude Slayer bosses/minibosses from regular zone mob counting & despawning
                if ($entity instanceof SlayerZombieEntity) {
                    continue;
                }

                if ($entity instanceof Zombie || $entity instanceof ZombieVillager) {
                    $pos = $entity->getPosition();
                    if ($zone->bb->isVectorInXZ($pos)) {
                        ++$mobsInZone;
                        if ($mobsInZone > self::MAX_MOBS_PER_ZONE) {
                            $excessEntities[] = $entity;
                        }
                    } else {
                        // Despawn if wandered outside zone (+15 block buffer)
                        if (!$zone->bb->expandedCopy(15, 15, 15)->isVectorInXZ($pos)) {
                            $entity->flagForDespawn();
                        }
                    }
                }
            }

            // Instantly despawn excess mobs exceeding the hard limit
            foreach ($excessEntities as $excess) {
                if (!$excess->isClosed() && !$excess->isFlaggedForDespawn()) {
                    $excess->flagForDespawn();
                }
            }

            // 2. Check maximum capacity & threshold rules
            if ($mobsInZone >= self::MAX_MOBS_PER_ZONE) {
                self::$paused[$zoneKey] = true;
            }

            if (self::$paused[$zoneKey]) {
                $resumeLimit = (int) (self::MAX_MOBS_PER_ZONE * self::RESUME_THRESHOLD_RATIO);
                if ($mobsInZone <= $resumeLimit) {
                    self::$paused[$zoneKey] = false;
                } else {
                    continue; // Spawning is paused until mobs are cleared
                }
            }

            // 3. Spawn a mob if under max cap with exact stats and safety checks
            $minX = (int) $zone->bb->minX;
            $maxX = (int) $zone->bb->maxX;
            $minZ = (int) $zone->bb->minZ;
            $maxZ = (int) $zone->bb->maxZ;

            $rx = mt_rand($minX, $maxX);
            $rz = mt_rand($minZ, $maxZ);

            // Ensure the chunk containing the spawn coordinates is loaded before querying blocks
            if (!$world->isChunkLoaded($rx >> 4, $rz >> 4)) {
                continue;
            }

            $groundY = $world->getHighestBlockAt($rx, $rz);
            $minY = (int) $zone->bb->minY;
            $maxY = (int) $zone->bb->maxY;

            if ($groundY < $minY || $groundY > $maxY) {
                $groundY = $minY;
            }

            $pos = new Vector3($rx + 0.5, $groundY + 1, $rz + 0.5);
            $below = new Vector3($rx + 0.5, $groundY, $rz + 0.5);

            if (BlockTypeIds::AIR === $world->getBlock($pos)->getTypeId() && BlockTypeIds::AIR !== $world->getBlock($below)->getTypeId()) {
                $entityClass = Zombie::class;
                $zoneNameLower = strtolower($zone->name);
                $level = 1;
                $hp = 100.0;
                $damage = 10.0;

                if ('graveyard' === $zoneNameLower) {
                    $entityClass = (mt_rand(1, 2) === 1) ? ZombieVillager::class : Zombie::class;
                    $level = mt_rand(1, 2);
                    $hp = 100.0;
                    $damage = 10.0;
                } elseif ('crypts' === $zoneNameLower) {
                    $level = (mt_rand(1, 2) === 1) ? 60 : 30; // Golden Ghoul (60) or Crypt Ghoul (30)
                    $hp = ($level === 60) ? 20000.0 : 2000.0;
                    $damage = ($level === 60) ? 120.0 : 40.0;
                } elseif ('deep caverns' === $zoneNameLower) {
                    $level = [7, 15, 20][array_rand([7, 15, 20])];
                    $hp = match ($level) {
                        7 => 150.0,
                        15 => 300.0,
                        20 => 450.0,
                        default => 200.0,
                    };
                    $damage = match ($level) {
                        7 => 15.0,
                        15 => 25.0,
                        20 => 35.0,
                        default => 20.0,
                    };
                } elseif ('jungle' === $zoneNameLower) {
                    $level = 100;
                    $hp = 50000.0;
                    $damage = 300.0;
                }

                $location = Location::fromObject($pos, $world);
                $mob = new $entityClass($location);
                $mob->setLevel($level);
                $mob->setMaxHealth((int) $hp);
                $mob->setHealth($hp);
                $mob->setAttackDamage($damage);
                $mob->spawnToAll();
            }
        }
    }
}
