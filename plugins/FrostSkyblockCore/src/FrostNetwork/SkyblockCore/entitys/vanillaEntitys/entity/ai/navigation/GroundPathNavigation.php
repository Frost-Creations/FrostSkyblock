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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\navigation;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use IvanCraft623\Pathfinder\BlockPathType;
use IvanCraft623\Pathfinder\evaluator\WalkNodeEvaluator;
use IvanCraft623\Pathfinder\Path;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\Water;
use pocketmine\math\Vector3;
use pocketmine\promise\Promise;
use pocketmine\world\World;

class GroundPathNavigation extends PathNavigation
{
    private bool $avoidSun = false;

    public function canUpdatePath(): bool
    {
        return $this->mob->isOnGround() || $this->isInLiquid()/* || $this->mob->isPassenger() */;
    }

    public function getTempMobPosition(): Vector3
    {
        $mobPosition = $this->mob->getPosition();

        return new Vector3($mobPosition->getX(), $this->getSurfaceY(), $mobPosition->getZ());
    }

    /**
     * @phpstan-return Promise<Path>
     */
    public function createPathToPosition(Vector3 $position, int $maxVisitedNodes, ?float $range = null): Promise
    {
        $world = $this->getWorld();
        if (BlockTypeIds::AIR === $world->getBlock($position)->getTypeId()) {
            $currentPos = $position->down();

            while ($currentPos->y > World::Y_MIN && BlockTypeIds::AIR === $world->getBlock($currentPos)->getTypeId()) {
                $currentPos = $currentPos->down();
            }

            if ($currentPos->getY() > World::Y_MIN) {
                return parent::createPathToPosition($currentPos->up(), $maxVisitedNodes, $range);
            }

            while ($currentPos->getY() < World::Y_MAX && BlockTypeIds::AIR === $world->getBlock($currentPos)->getTypeId()) {
                $currentPos = $currentPos->up();
            }

            $position = $currentPos;
        }

        if (!$world->getBlock($position)->isSolid()) {
            return parent::createPathToPosition($position, $maxVisitedNodes, $range);
        }

        $currentPos = $position->up();

        while ($currentPos->getY() < World::Y_MAX && $world->getBlock($currentPos)->isSolid()) {
            $currentPos = $currentPos->up();
        }

        return parent::createPathToPosition($currentPos, $maxVisitedNodes, $range);
    }

    public function getSurfaceY(): int
    {
        $mobPos = $this->mob->getPosition();
        if ($this->mob->isInWater() && $this->canFloat()) {
            $y = (int) $mobPos->getY();
            $world = $this->getWorld();
            $block = $world->getBlock($mobPos);
            $distDiff = 0;

            while ($block instanceof Water) {
                $block = $world->getBlockAt((int) \floor($mobPos->x), ++$y, (int) \floor($mobPos->z));
                if (++$distDiff > 16) {
                    return (int) $mobPos->getY();
                }
            }

            return $y;
        }

        return (int) \floor($mobPos->y + 0.5);
    }

    public function hasValidPathType(BlockPathType $pathType): bool
    {
        if ($pathType->equals(BlockPathType::WATER) || $pathType->equals(BlockPathType::LAVA)) {
            return false;
        }

        return !$pathType->equals(BlockPathType::OPEN);
    }

    public function setCanOpenDoors(bool $value = true): void
    {
        $this->nodeEvaluator->setCanOpenDoors($value);
    }

    public function canOpenDoors(): bool
    {
        return $this->nodeEvaluator->canOpenDoors();
    }

    public function setCanPassDoors(bool $value = true): void
    {
        $this->nodeEvaluator->setCanPassDoors($value);
    }

    public function canPassDoors(): bool
    {
        return $this->nodeEvaluator->canPassDoors();
    }

    public function setAvoidSun(bool $value = true): void
    {
        $this->avoidSun = $value;
    }

    public function avoidSun(): bool
    {
        return $this->avoidSun;
    }

    public function setCanWalkOverFences(bool $value = true): void
    {
        $this->nodeEvaluator->setCanWalkOverFences($value);
    }

    public function canWalkOverFences(): bool
    {
        return $this->nodeEvaluator->canWalkOverFences();
    }

    protected function createPathFinder(): void
    {
        $this->nodeEvaluator = new WalkNodeEvaluator($this->mob->getPathTypeCostMap());
        $this->nodeEvaluator->setCanPassDoors();
    }

    protected function trimPath(): void
    {
        parent::trimPath();

        if (null === $this->path) {
            return;
        }

        if ($this->avoidSun) {
            $mobPos = $this->mob->getPosition();
            $world = $this->getWorld();
            if ($world->getRealBlockSkyLightAt((int) \floor($mobPos->x), (int) \floor($mobPos->y + 0.5), (int) \floor($mobPos->z)) >= 15) {
                return;
            }

            for ($i = 0; $i < $this->path->getNodeCount(); ++$i) {
                $node = $this->path->getNode($i);
                if ($world->getRealBlockSkyLightAt($node->x(), $node->y(), $node->z()) >= 15) {
                    $this->path->truncateNodes($i);

                    return;
                }
            }
        }
    }
}
