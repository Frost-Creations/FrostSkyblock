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
 * A utility class for generating random positions for entitities to hover towards.
 */
class HoverPositionGenerator
{
    /**
     * @param PathfinderMob $entity     the entity for which to generate the position
     * @param int           $xzRadius   the maximum distance from the entity in the horizontal plane
     * @param int           $yRadius    the maximum distance from the entity in the vertical axis
     * @param float         $directionX the x component of the direction towards which the position is generated
     * @param float         $directionZ the z component of the direction towards which the position is generated
     * @param float         $angle      the angle spread, in radians
     * @param int           $minHeight  the minimum height above the ground for the generated position
     * @param int           $maxHeight  The maximum height above the ground for the generated position.
     *
     * Returns a random position towards a given direction, or null if none could be generated.
     */
    public static function getPos(PathfinderMob $entity, int $xzRadius, int $yRadius, float $directionX, float $directionZ, float $angle, int $minHeight, int $maxHeight): ?Vector3
    {
        $isRestricted = PositionGenerator::isRestricted($entity, $xzRadius);

        return PositionGenerator::generateRandomPosForEntity($entity, static function () use ($entity, $xzRadius, $yRadius, $directionX, $directionZ, $angle, $minHeight, $maxHeight, $isRestricted): ?Vector3 {
            $direction = PositionGenerator::generateRandomDirectionWithinRadians(
                $entity->getRandom(),
                $xzRadius,
                $yRadius,
                0,
                $directionX,
                $directionZ,
                $angle
            );
            if (null === $direction) {
                return null;
            }

            $pos = LandPositionGenerator::generateRandomPosTowardDirection($entity, $xzRadius, $isRestricted, $direction);
            if (null === $pos) {
                return null;
            }

            $world = $entity->getWorld();
            $pos = PositionGenerator::moveUpToAboveSolid(
                $pos,
                $entity->getRandom()->nextBoundedInt($maxHeight - $minHeight + 1) + $minHeight,
                $entity->getWorld()->getMaxY(),
                static fn ($position): bool => $world->getBlock($position)->isSolid()
            );

            return (!$world->getBlock($pos) instanceof Water
                && 0.0 === $entity->getPathfindingMalus(WalkNodeEvaluator::getBlockPathTypeStatic(new SyncBlockGetter($world), (int) $pos->x, (int) $pos->y, (int) $pos->z))
            ) ? $pos : null;
        });
    }
}
