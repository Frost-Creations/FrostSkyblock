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
use pocketmine\math\Vector3;
use pocketmine\utils\Random;
use pocketmine\world\Position;

/**
 * A utility class for generating random positions where entities can move to.
 */
class DefaultPositionGenerator
{
    /**
     * Generates a random position within the specified range for the given entity to move to.
     * The entity may be constrained by its movement properties.
     *
     * @param PathfinderMob $entity          the entity for which to generate a random position
     * @param int           $horizontalRange the maximum horizontal range from the entity's current position
     * @param int           $verticalRange   The maximum vertical range from the entity's current position.
     *
     * Returns a Vector3 representing the random position, or null if none was found.
     */
    public static function getPos(PathfinderMob $entity, int $horizontalRange, int $verticalRange): ?Vector3
    {
        $isRestricted = PositionGenerator::isRestricted($entity, $horizontalRange);

        return PositionGenerator::generateRandomPosForEntity(
            $entity,
            static function () use ($entity, $horizontalRange, $verticalRange, $isRestricted): ?Vector3 {
                $pos = PositionGenerator::generateRandomDirection($entity->getRandom(), $horizontalRange, $verticalRange);

                return self::generateRandomPosTowardDirection($entity, $horizontalRange, $isRestricted, $pos);
            }
        );
    }

    /**
     * Generates a random position towards the specified target within the specified range for the given entity to move to.
     * The entity may be constrained by its movement properties.
     *
     * @param PathfinderMob $entity          the entity for which to generate a random position
     * @param int           $horizontalRange the maximum horizontal range from the entity's current position
     * @param int           $verticalRange   the maximum vertical range from the entity's current position
     * @param Vector3       $target          the target towards which the entity should move
     * @param float         $maxAngle        The maximum angle between the entity's current direction and the direction towards the target.
     *
     * Returns a Vector3 representing the random position, or null if none was found.
     */
    public static function getPosTowards(PathfinderMob $entity, int $horizontalRange, int $verticalRange, Vector3 $target, float $maxAngle): ?Vector3
    {
        $diff = $target->subtractVector($entity->getPosition());
        $isRestricted = PositionGenerator::isRestricted($entity, $horizontalRange);

        return PositionGenerator::generateRandomPosForEntity(
            $entity,
            static function () use ($entity, $horizontalRange, $verticalRange, $maxAngle, $diff, $isRestricted): ?Vector3 {
                $direction = PositionGenerator::generateRandomDirectionWithinRadians($entity->getRandom(), $horizontalRange, $verticalRange, 0, $diff->x, $diff->z, $maxAngle);

                return null === $direction ? null : self::generateRandomPosTowardDirection($entity, $horizontalRange, $isRestricted, $direction);
            }
        );
    }

    /**
     * Generates a random position away from the specified location within the specified range for the given entity to move to.
     * The entity may be constrained by its movement properties.
     *
     * @param PathfinderMob $entity          the entity for which to generate a random position
     * @param int           $horizontalRange the maximum horizontal range from the entity's current position
     * @param int           $verticalRange   the maximum vertical range from the entity's current position
     * @param Vector3       $awayFrom        The location from which the entity should move away.
     *
     * Returns a Vector3 representing the random position, or null if none was found.
     */
    public static function getPosAway(PathfinderMob $entity, int $horizontalRange, int $verticalRange, Vector3 $awayFrom): ?Vector3
    {
        $diff = $entity->getPosition()->subtractVector($awayFrom);
        $isRestricted = PositionGenerator::isRestricted($entity, $horizontalRange);

        return PositionGenerator::generateRandomPosForEntity(
            $entity,
            static function () use ($entity, $horizontalRange, $verticalRange, $diff, $isRestricted): ?Vector3 {
                $direction = PositionGenerator::generateRandomDirectionWithinRadians($entity->getRandom(), $horizontalRange, $verticalRange, 0, $diff->x, $diff->z, \M_PI_2);

                return null === $direction ? null : self::generateRandomPosTowardDirection($entity, $horizontalRange, $isRestricted, $direction);
            }
        );
    }

    /**
     * Generates a random position towards the specified direction for the given entity to move to.
     * The entity may be constrained by its movement properties.
     *
     * @param PathfinderMob $entity          the entity for which to generate a random position
     * @param int           $horizontalRange the maximum horizontal range from the entity's current position
     * @param bool          $isConstrained   whether the entity is constrained by its movement goals
     * @param Vector3       $direction       The direction towards which the entity should move.
     *
     * Returns Vector3 representing the random position, or null if none was found.
     */
    private static function generateRandomPosTowardDirection(PathfinderMob $entity, int $horizontalRange, bool $isConstrained, Vector3 $direction): ?Vector3
    {
        $pos = PositionGenerator::generateRandomPosTowardDirection($entity, $horizontalRange, $entity->getRandom(), $direction);

        return ($entity->getWorld()->isInWorld((int) $pos->x, (int) $pos->y, (int) $pos->z)
            && !($isConstrained && $entity->isWithinRestriction($pos))
            && $entity->getNavigation()->isStableDestination($pos)
            && 0.0 === $entity->getPathfindingMalus(WalkNodeEvaluator::getBlockPathTypeStatic(new SyncBlockGetter($entity->getWorld()), (int) $pos->x, (int) $pos->y, (int) $pos->z))
        ) ? $pos : null;
    }
}
