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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\utils;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;
use IvanCraft623\Pathfinder\evaluator\WalkNodeEvaluator;
use IvanCraft623\Pathfinder\world\SyncBlockGetter;
use pocketmine\block\Water;
use pocketmine\math\Vector3;
use pocketmine\utils\Random;
use pocketmine\world\Position;

/**
 * A utility class for generating random positions in air and water for entities.
 */
class AirAndWaterPositionGenerator
{
    /**
     * @param PathfinderMob $entity          the entity for which the position is generated
     * @param int           $horizontalRange the maximum horizontal distance from the entity
     * @param int           $verticalRange   the maximum vertical distance from the entity
     * @param int           $yCenter         the center y coordinate for the position
     * @param float         $directionX      the x component of the direction towards which the position is generated
     * @param float         $directionZ      the z component of the direction towards which the position is generated
     * @param float         $maxAngle        the maximum angle, in radians, between the generated position and the direction
     *
     * Returns a random position in air or water towards the specified direction, or null if no position could be generated
     */
    public static function getPos(PathfinderMob $entity, int $horizontalRange, int $verticalRange, int $yCenter, float $directionX, float $directionZ, float $maxAngle): ?Vector3
    {
        $isRestricted = PositionGenerator::isRestricted($entity, $horizontalRange);

        return PositionGenerator::generateRandomPosForEntity(
            $entity,
            fn (): ?Vector3 => static::generateRandomPos($entity, $horizontalRange, $verticalRange, $yCenter, $directionX, $directionZ, $maxAngle, $isRestricted)
        );
    }

    /**
     * @param PathfinderMob $entity          the entity for which the position is generated
     * @param int           $horizontalRange the maximum horizontal distance from the entity
     * @param int           $verticalRange   the maximum vertical distance from the entity
     * @param int           $yCenter         the center y coordinate for the position
     * @param float         $directionX      the x component of the direction towards which the position is generated
     * @param float         $directionZ      the z component of the direction towards which the position is generated
     * @param float         $maxAngle        the maximum angle, in radians, between the generated position and the direction
     * @param bool          $isRestricted    whether the entity is restricted from moving to certain positions
     *
     * Returns a random position air or water towards the specified direction, or null if no position could be generated
     */
    public static function generateRandomPos(PathfinderMob $entity, int $horizontalRange, int $verticalRange, int $yCenter, float $directionX, float $directionZ, float $maxAngle, bool $isRestricted): ?Vector3
    {
        $direction = PositionGenerator::generateRandomDirectionWithinRadians($entity->getRandom(), $horizontalRange, $verticalRange, $yCenter, $directionX, $directionZ, $maxAngle);
        if (null === $direction) {
            return null;
        }

        $pos = PositionGenerator::generateRandomPosTowardDirection($entity, $horizontalRange, $entity->getRandom(), $direction);
        $world = $entity->getWorld();

        if ($world->isInWorld((int) $pos->x, (int) $pos->y, (int) $pos->z)
            && !($isRestricted && $entity->isWithinRestriction($pos))
        ) {
            $pos = PositionGenerator::moveUpOutOfSolid(
                $pos,
                $world->getMaxY(),
                static fn ($position): bool => $world->getBlock($position)->isSolid()
            );

            return (0.0 === $entity->getPathfindingMalus(WalkNodeEvaluator::getBlockPathTypeStatic(new SyncBlockGetter($world), (int) $pos->x, (int) $pos->y, (int) $pos->z))
            ) ? $pos : null;
        }

        return null;
    }
}
