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

namespace FrostNetwork\SkyblockCore\utils;

use DateTime;
use FrostNetwork\SkyblockCore\entitys\objects\HealthEntity;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting\TargetingConditions;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\item\Bow;
use pocketmine\item\Item;
use pocketmine\item\Releasable;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\particle\BlockBreakParticle;
use pocketmine\world\Position;
use pocketmine\world\World;

class EntityUtils
{
    public static function spawnHealthEntity(Location $location, string $text, int $despawnAfterInSeconds = 5, array $viewers = []): HealthEntity
    {
        $e = new HealthEntity($location);
        $e->setDespawnAfter($despawnAfterInSeconds * 20);
        $e->setText($text);

        if (empty($viewers)) {
            $e->spawnToAll();
        } else {
            foreach ($viewers as $viewer) {
                $e->spawnTo($viewer);
            }
        }

        return $e;
    }

    public static function clamp(float $value, float $minValue, float $maxValue): float
    {
        return \max($minValue, \min($maxValue, $value));
    }

    public static function wrapDegrees(float $degrees): float
    {
        $result = \fmod($degrees, 360);
        if ($result >= 180) {
            $result -= 360;
        }
        if ($result < -180) {
            $result += 360;
        }

        return $result;
    }

    public static function degreesDifference(float $degrees1, float $degrees2): float
    {
        return self::wrapDegrees($degrees2 - $degrees1);
    }

    public static function getDefaultProjectileRange(Releasable $item): int
    {
        if ($item instanceof Bow) {
            return 15;
        }

        return 8;
    }

    public static function rotateIfNecessary(float $currentDegrees, float $targetDegrees, float $maxDifference): float
    {
        return $targetDegrees - self::clamp(self::degreesDifference($currentDegrees, $targetDegrees), -$maxDifference, $maxDifference);
    }

    public static function arrayContains(object $needle, array $array): bool
    {
        $useEquals = \method_exists($needle, 'equals');
        foreach ($array as $value) {
            if (!$value instanceof $needle) {
                continue;
            }
            if ($useEquals) {
                if ($needle->equals($value)) {
                    return true;
                }
            } elseif ($needle === $value) {
                return true;
            }
        }

        return false;
    }

    public static function getNearestPlayer(Living $entity, float $maxDistance = -1, ?TargetingConditions $conditions = null): ?Player
    {
        $pos = $entity->getPosition();

        return \array_reduce($pos->getWorld()->getPlayers(), function (?Player $carry, Player $current) use ($entity, $pos, $maxDistance, $conditions): ?Player {
            if (null !== $conditions && !$conditions->test($entity, $current)) {
                return $carry;
            }

            $distanceSquared = $current->getPosition()->distanceSquared($pos);
            if ($maxDistance > 0 && $distanceSquared > ($maxDistance ** 2)) {
                return $carry;
            }

            if (null === $carry) {
                return $current;
            }

            return $carry->getPosition()->distanceSquared($pos) < $distanceSquared ? $carry : $current;
        }, null);
    }

    public static function movementInputToMotion(Vector3 $movementInput, float $yaw, float $speed): Vector3
    {
        $length = $movementInput->lengthSquared();
        if ($length < 1.0E-7) {
            return Vector3::zero();
        }

        $vec3 = (($length > 1) ? $movementInput->normalize() : $movementInput)->multiply($speed);
        $f = \sin($yaw * (\M_PI / 180));
        $g = \cos($yaw * (\M_PI / 180));

        return new Vector3(
            $vec3->x * $g - $vec3->z * $f,
            $vec3->y,
            $vec3->z * $g + $vec3->x * $f
        );
    }

    public static function popItemInHand(Player $player, int $amount = 1): void
    {
        if ($player->hasFiniteResources()) {
            $item = $player->getInventory()->getItemInHand();
            $item->pop($amount);

            if ($item->isNull()) {
                $item = VanillaItems::AIR();
            }

            $player->getInventory()->setItemInHand($item);
        }
    }

    public static function transformItemInHand(Player $player, Item $result): void
    {
        if ($player->hasFiniteResources()) {
            $item = $player->getInventory()->getItemInHand();
            $item->pop($result->getCount());

            if ($item->isNull()) {
                $player->getInventory()->setItemInHand($result);

                return;
            }

            $player->getInventory()->setItemInHand($item);
        }

        $player->getInventory()->addItem($result);
    }

    /**
     * Basic logic of World::useBreakOn() but without player-specific logic and drops.
     */
    public static function destroyBlock(World $world, Vector3 $postiion, bool $createParticles = true): void
    {
        $item = VanillaItems::AIR();
        $destroyedBlock = $world->getBlock($postiion);

        if ($createParticles) {
            $world->addParticle($postiion->add(0.5, 0.5, 0.5), new BlockBreakParticle($destroyedBlock));
        }

        foreach ($destroyedBlock->getAffectedBlocks() as $b) {
            $b->onBreak($item);

            $tile = $world->getTile($b->getPosition());
            if (null !== $tile) {
                $tile->onBlockDestroyed();
            }
        }
    }

    /**
     * Generate adjacent positions in a sphere around the given starting position within specified maximum distances in each axis.
     *
     * The function uses a generator to efficiently compute and yield adjacent positions in a sphere shape
     * around the starting position. It calculates positions within the maximum distances specified along the X, Y, and Z axes.
     *
     * @param Vector3 $startingPosition the starting position around which the adjacent positions are generated
     * @param int     $maxDistanceX     the maximum distance in the X-axis from the starting position
     * @param int     $maxDistanceY     the maximum distance in the Y-axis from the starting position
     * @param int     $maxDistanceZ     the maximum distance in the Z-axis from the starting position
     *
     * @return \Generator|Vector[] the function returns a generator that yields Vector3 objects representing
     *                             adjacent positions within the specified sphere shape around the starting position
     *
     * @phpstan-return \Generator<int, Vector3, void, void>
     */
    public static function getAdjacentPositions(Vector3 $startingPosition, int $maxDistanceX, int $maxDistanceY, int $maxDistanceZ): \Generator
    {
        $totalDistance = $maxDistanceX + $maxDistanceY + $maxDistanceZ;
        $startX = $startingPosition->getX();
        $startY = $startingPosition->getY();
        $startZ = $startingPosition->getZ();

        $cursor = Vector3::zero();
        $currentDistance = 0;
        $maxX = 0;
        $maxY = 0;
        $x = 0;
        $y = 0;
        $zMirror = false;

        while (true) {
            if ($zMirror) {
                $zMirror = false;
                $cursor->z = ($startZ - ($cursor->getZ() - $startZ));

                yield from clone $cursor;
            } else {
                $generatedPosition = null;
                while (null === $generatedPosition) {
                    if ($y > $maxY) {
                        ++$x;
                        if ($x > $maxX) {
                            ++$currentDistance;
                            if ($currentDistance > $totalDistance) {
                                return;
                            }

                            $maxX = \min($maxDistanceX, $currentDistance);
                            $x = -$maxX;
                        }

                        $maxY = \min($maxDistanceY, $currentDistance - \abs($x));
                        $y = -$maxY;
                    }

                    $currentX = $x;
                    $currentY = $y;
                    $currentZ = $currentDistance - \abs($currentX) - \abs($currentY);

                    if ($currentZ <= $maxDistanceZ) {
                        $zMirror = 0 !== $currentZ;
                        $generatedPosition = $cursor = new Vector3($startX + $currentX, $startY + $currentY, $startZ + $currentZ);
                    }
                    ++$y;
                }

                yield from clone $generatedPosition;
            }
        }
    }

    public static function getLightLevelDependentMagicValue(Position $pos): float
    {
        $lightPercentage = $pos->getWorld()->getFullLight($pos) / 15;

        $ambientLight = 0;

        return (float) self::lerp($ambientLight, $lightPercentage / (4 - 3 * $lightPercentage), 1);
    }

    public static function signum(float|int $i): int
    {
        return $i <=> 0;
    }

    public static function lerp(float|int $start, float|int $end, float|int $t): float|int
    {
        return $end + $start * ($t - $end);
    }

    public static function getEntityNameFromId(string $id): string
    {
        return \ucwords(\strtolower(\str_replace(['_', 'minecraft:'], [' ', ''], \trim($id))));
    }

    public static function isHalloween(?\DateTime $date = null): bool
    {
        // return ($date ?? new DateTime())->format('m-d') === '10-31';
        return true;
    }
}
