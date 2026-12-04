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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\Goal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting\TargetingConditions;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use pocketmine\entity\Living;

abstract class TargetGoal extends Goal
{
    protected ?Living $target = null;

    protected bool $canReachCache;
    protected int $reachCheckTime = 0;

    protected int $unseenMemoryTicks = 60;

    private int $unseenTicks = 0;

    public function __construct(
        protected Mob $entity,
        protected bool $mustSee,
        protected bool $mustReach = false
    ) {}

    public function canContinueToUse(): bool
    {
        $target = $this->entity->getTargetEntity() ?? $this->target;
        if (!$target instanceof Living || $target->isClosed() || !$this->entity->canAttack($target)) {
            return false;
        }

        $entityPos = $this->entity->getPosition();
        $targetPos = $target->getPosition();
        if ($entityPos->world !== $targetPos->world
            || $entityPos->distanceSquared($targetPos) > $this->getFollowDistance() ** 2
        ) {
            return false;
        }

        if ($this->mustSee) {
            if ($this->entity->getSensing()->canSee($target)) {
                $this->unseenTicks = 0;
            } elseif (++$this->unseenTicks > $this->reducedTickDelay($this->unseenMemoryTicks)) {
                return false;
            }
        }

        $this->entity->setTargetEntity($target);

        return true;
    }

    public function getFollowDistance(): float
    {
        return $this->entity->getFollowRange();
    }

    public function start(): void
    {
        unset($this->canReachCache);
        $this->reachCheckTime = 0;
        $this->unseenTicks = 0;
    }

    public function stop(): void
    {
        $this->target = null;
        $this->entity->setTargetEntity(null);
    }

    public function canAttack(?Living $victim, TargetingConditions $conditions): bool
    {
        if (null === $victim
            || !$conditions->test($this->entity, $victim)
            || !$this->entity->isWithinRestriction($victim->getPosition())
        ) {
            return false;
        }

        return true;
    }

    public function setUnseenMemoryTicks(int $ticks): self
    {
        $this->unseenMemoryTicks = $ticks;

        return $this;
    }
}
