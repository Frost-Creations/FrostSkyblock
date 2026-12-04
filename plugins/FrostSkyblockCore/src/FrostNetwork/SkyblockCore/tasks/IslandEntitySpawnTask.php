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

namespace FrostNetwork\SkyblockCore\tasks;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use pocketmine\block\BlockTypeIds;
use pocketmine\entity\Location;
use pocketmine\math\Vector3;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use pocketmine\world\World;

class IslandEntitySpawnTask extends Task
{
    private const DEFAULT_MAX_ENTITIES_PER_TYPE = 5;
    private const DEFAULT_MAX_ATTEMPTS = 20;
    private const MIN_DISTANCE = 15;
    private const SPAWN_RADIUS = 35;
    private const LIGHT_THRESHOLD = 8;
    private const MAX_Y_CHECK_RANGE = 6;

    private int $tickCount = 0;
    private int $spawnIntervalTicks;
    private int $maxEntitiesPerType;
    private int $maxAttempts;
    private array $entityClasses;

    /**
     * IslandEntitySpawnTask constructor.
     *
     * @param int   $spawnIntervalTicks Interval ticks for running spawn logic
     * @param array $entityClasses      List of entity class names to spawn
     * @param int   $maxEntitiesPerType Max entities per type allowed
     * @param int   $maxAttempts        Max attempts to find spawn location per entity spawn
     */
    public function __construct(
        int $spawnIntervalTicks = 600,
        array $entityClasses = [],
        int $maxEntitiesPerType = self::DEFAULT_MAX_ENTITIES_PER_TYPE,
        int $maxAttempts = self::DEFAULT_MAX_ATTEMPTS
    ) {
        $this->spawnIntervalTicks = $spawnIntervalTicks;
        $this->entityClasses = $entityClasses;
        $this->maxEntitiesPerType = $maxEntitiesPerType;
        $this->maxAttempts = $maxAttempts;
    }

    /**
     * Runs the spawn task periodically.
     */
    public function onRun(): void
    {
        ++$this->tickCount;

        if ($this->tickCount < $this->spawnIntervalTicks) {
            return;
        }

        $this->tickCount = 0;

        $server = Server::getInstance();

        if ($server->getTicksPerSecond() < 14.0) {
            $server->getLogger()->warning('IslandEntitySpawnTask skipped due to low TPS.');

            return;
        }

        foreach ($server->getWorldManager()->getWorlds() as $world) {
            $worldName = $world->getFolderName();

            if ($worldName === Server::getInstance()->getWorldManager()->getDefaultWorld()->getFolderName()) {
                continue;
            }

            $spawnPos = $world->getSpawnLocation();

            foreach ($this->entityClasses as $entityClass) {
                if (!class_exists($entityClass)) {
                    $server->getLogger()->error("IslandEntitySpawnTask: Entity class not found: {$entityClass}");

                    continue;
                }

                $existingEntities = array_filter($world->getEntities(), fn ($e) => $e instanceof $entityClass);
                if (count($existingEntities) >= $this->maxEntitiesPerType) {
                    continue;
                }

                $pos = $this->getValidSpawnPosition($spawnPos, $world, $entityClass);
                if (null === $pos) {
                    $server->getLogger()->debug("No valid spawn position found for entity: {$entityClass} in world {$worldName}");

                    continue;
                }

                try {
                    $location = Location::fromObject($pos, $world);
                    $entity = new $entityClass($location);

                    if ($entity instanceof Living && !$entity->isClosed()) {
                        $entity->spawnToAll();
                    }
                } catch (\Throwable $e) {
                    $server->getLogger()->error("❌ Failed to spawn {$entityClass}: ".$e->getMessage()."\nTraceback: ".$e->getTraceAsString());
                }
            }
        }
    }

    /**
     * Attempts to find a valid spawn position near a center position.
     *
     * @param Vector3 $center      Center spawn position
     * @param World   $world       Current world
     * @param string  $entityClass Entity class to spawn
     *
     * @return null|Vector3 Valid spawn position or null if none found
     */
    private function getValidSpawnPosition(Vector3 $center, World $world, string $entityClass): ?Vector3
    {
        for ($i = 0; $i < $this->maxAttempts; ++$i) {
            $x = $center->getX() + mt_rand(-self::SPAWN_RADIUS, self::SPAWN_RADIUS);
            $z = $center->getZ() + mt_rand(-self::SPAWN_RADIUS, self::SPAWN_RADIUS);

            $distance = sqrt(($x - $center->getX()) ** 2 + ($z - $center->getZ()) ** 2);
            if ($distance < self::MIN_DISTANCE) {
                continue;
            }

            $startY = (int) $world->getSpawnLocation()->getY();
            $maxY = $startY + self::MAX_Y_CHECK_RANGE;
            $minY = max($startY - self::MAX_Y_CHECK_RANGE, 1);

            for ($y = $maxY; $y >= $minY; --$y) {
                $pos = new Vector3($x + 0.5, $y + 1, $z + 0.5);
                $below = new Vector3($x + 0.5, $y, $z + 0.5);

                if (!$this->isAirAboveSolid($world, $pos, $below)) {
                    continue;
                }

                if ($this->isSuitableForEntity($world, $below, $pos, $entityClass)) {
                    return $pos;
                }
            }
        }

        return null;
    }

    /**
     * Checks if the position is air above solid block.
     *
     * @param Vector3 $pos   Air block position
     * @param Vector3 $below Block position below
     */
    private function isAirAboveSolid(World $world, Vector3 $pos, Vector3 $below): bool
    {
        $blockAbove = $world->getBlock($pos);
        $blockBelow = $world->getBlock($below);

        return BlockTypeIds::AIR === $blockAbove->getTypeId() && BlockTypeIds::AIR !== $blockBelow->getTypeId();
    }

    /**
     * Checks if the spawn position is suitable for given entity.
     */
    private function isSuitableForEntity(World $world, Vector3 $below, Vector3 $pos, string $entityClass): bool
    {
        $shortName = basename(str_replace('\\', '/', $entityClass));

        if (in_array($shortName, ['Sheep', 'Pig', 'Cow', 'Chicken'], true)) {
            return in_array($world->getBlock($below)->getTypeId(), [
                BlockTypeIds::GRASS,
                BlockTypeIds::DIRT,
                BlockTypeIds::GRASS_PATH,
            ], true) && $this->isDayTime($world);
        }

        if (in_array($shortName, ['Zombie', 'Skeleton', 'Spider', 'Creeper'], true)) {
            return !$this->isDayTime($world) || $this->getLightLevel($world, $pos) <= self::LIGHT_THRESHOLD;
        }

        return true;
    }

    /**
     * Checks if it is daytime in the world.
     */
    private function isDayTime(World $world): bool
    {
        $angle = $world->getSunAngleDegrees();

        return $angle < 90 || $angle > 270;
    }

    /**
     * Gets the light level at given position.
     */
    private function getLightLevel(World $world, Vector3 $pos): int
    {
        return $world->getFullLightAt($pos->getFloorX(), $pos->getFloorY(), $pos->getFloorZ());
    }
}
