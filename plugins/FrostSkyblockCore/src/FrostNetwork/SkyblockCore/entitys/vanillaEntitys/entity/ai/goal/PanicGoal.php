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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\utils\DefaultPositionGenerator;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\block\BlockTypeIds;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;

class PanicGoal extends Goal
{
    public const WATER_CHECK_VERTICAL_DISTANCE = 1;

    protected Vector3 $target;

    protected bool $isRunning;

    public function __construct(
        protected PathfinderMob $entity,
        protected float $speedModifier
    ) {
        $this->setFlags(Goal::FLAG_MOVE);
    }

    public function canUse(): bool
    {
        if (!$this->shouldPanic()) {
            return false;
        }

        // Actually this behavior only happens in java, but it's a cool feature B)
        if ($this->entity->isOnFire()) {
            $target = $this->lookForWater($this->entity, 5);
            if (null !== $target) {
                $this->target = $target;

                return true;
            }
        }

        $target = $this->findRandomPosition();
        if (null !== $target) {
            $this->target = $target;

            return true;
        }

        return false;
    }

    public function isRunning(): bool
    {
        return $this->isRunning;
    }

    public function start(): void
    {
        $this->entity->getNavigation()->moveToXYZ($this->target->x, $this->target->y, $this->target->z, $this->speedModifier);
    }

    public function stop(): void
    {
        $this->isRunning = false;
    }

    public function canContinueToUse(): bool
    {
        return !$this->entity->getNavigation()->isDone();
    }

    protected function shouldPanic(): bool
    {
        // TODO: check if it is freezing
        return null !== $this->entity->getExpirableLastDamageByEntity() || $this->entity->isOnFire();
    }

    protected function findRandomPosition(): ?Vector3
    {
        return DefaultPositionGenerator::getPos($this->entity, 5, 4);
    }

    protected function lookForWater(Entity $entity, int $horizontalRange): ?Vector3
    {
        $world = $this->entity->getWorld();
        $ePosition = $entity->getPosition()->floor();

        if (\count($world->getBlock($ePosition)->getCollisionBoxes()) > 0) {
            return null;
        }

        foreach (EntityUtils::getAdjacentPositions($ePosition, $horizontalRange, 1, $horizontalRange) as $pos) {
            if ($pos instanceof Vector3) {
                if (BlockTypeIds::WATER === $world->getBlock($pos)->getTypeId()) {
                    return $pos;
                }
            }
        }

        return null;
    }
}
