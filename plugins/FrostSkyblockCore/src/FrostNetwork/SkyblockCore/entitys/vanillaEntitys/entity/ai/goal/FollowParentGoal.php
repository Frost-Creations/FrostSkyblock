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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Animal;
use pocketmine\math\AxisAlignedBB;

class FollowParentGoal extends Goal
{
    public const HORIZONTAL_SEARCH_RANGE = 8;
    public const VERTICAL_SEARCH_RANGE = 4;

    public const DONT_FOLLOW_IF_CLOSER_THAN = 3;

    private Animal $parent;

    private int $ticksToRecalculatePath = 0;

    public function __construct(
        protected Animal $entity,
        protected float $speedModifier
    ) {
        $this->setFlags(Goal::FLAG_MOVE);
    }

    public function getParentSearchArea(): AxisAlignedBB
    {
        return $this->entity->getBoundingBox()->expandedCopy(self::HORIZONTAL_SEARCH_RANGE, self::VERTICAL_SEARCH_RANGE, self::HORIZONTAL_SEARCH_RANGE);
    }

    public function canUse(): bool
    {
        if (!$this->entity->isBaby()) {
            return false;
        }

        $parent = null;
        $bestDistanceSquared = \INF;

        foreach ($this->entity->getWorld()->getCollidingEntities($this->getParentSearchArea(), $this->entity) as $entity) {
            if ($this->entity::class !== $entity::class) {
                continue;
            }

            /** @var Animal $entity */
            if ($entity->isBaby()) {
                continue;
            }

            $distanceSquared = $entity->getPosition()->distanceSquared($this->entity->getPosition());
            if ($distanceSquared < (self::DONT_FOLLOW_IF_CLOSER_THAN ** 2)) {
                continue;
            }

            if ($distanceSquared < $bestDistanceSquared) {
                $parent = $entity;
                $bestDistanceSquared = $distanceSquared;
            }
        }

        if (null !== $parent) {
            $this->parent = $parent;

            return true;
        }

        return false;
    }

    public function canContinueToUse(): bool
    {
        if (!$this->entity->isBaby()) {
            return false;
        }
        if (!$this->parent->isAlive() || $this->parent->isClosed()) {
            return false;
        }

        $distanceSquared = $this->entity->getPosition()->distanceSquared($this->parent->getPosition());
        if ($distanceSquared < (self::DONT_FOLLOW_IF_CLOSER_THAN ** 2)) {
            return false;
        }
        if ($distanceSquared > ($this->entity->getFollowRange() ** 2)) {
            return false;
        }

        return true;
    }

    public function start(): void
    {
        $this->ticksToRecalculatePath = 0;
    }

    public function stop(): void
    {
        unset($this->parent);
    }

    public function tick(): void
    {
        if (--$this->ticksToRecalculatePath) {
            $this->ticksToRecalculatePath = $this->adjustedTickDelay(10);
            $this->entity->getNavigation()->moveToEntity($this->parent, $this->speedModifier);
        }
    }
}
