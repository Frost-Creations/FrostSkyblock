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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;
use IvanCraft623\Pathfinder\Path;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class MeleeAttackGoal extends Goal
{
    public const CAN_USE_COOLDOWN = 20;

    public const ATTACK_INTERVAL = 20;

    private bool $pathfinding = false;

    private Vector3 $lastTargetPosition;

    private ?Path $path = null;

    private int $ticksToRecalculatePath = 0;

    private int $ticksToAttack = 0;

    private int $lastCanUseCheck = 0;

    public function __construct(
        protected PathfinderMob $mob,
        protected float $speedModifier,
        protected bool $alwaysFollowTarget
    ) {
        $this->setFlags(Goal::FLAG_MOVE, Goal::FLAG_LOOK);
    }

    public function canUse(): bool
    {
        $time = $this->mob->getWorld()->getServer()->getTick();
        if ($time - $this->lastCanUseCheck < self::CAN_USE_COOLDOWN) {
            return false;
        }

        $this->lastCanUseCheck = $time;

        $target = $this->mob->getTargetEntity();
        if (null === $target || !$target->isAlive()) {
            return false;
        }

        if (null !== $this->path) {
            return true;
        }
        if (!$this->pathfinding) {
            $this->mob->getNavigation()->createPathToEntity($target, 0)->onCompletion(function (Path $path): void {
                $this->path = $path;
                $this->pathfinding = false;
            }, function () {});
            $this->pathfinding = true;
        }

        return $this->getAttackReachSquared($target) >= $this->mob->getLocation()->distanceSquared($target->getLocation());
    }

    public function canContinueToUse(): bool
    {
        $target = $this->mob->getTargetEntity();
        if (null === $target || !$target->isAlive()) {
            return false;
        }

        if (!$this->alwaysFollowTarget) {
            return !$this->mob->getNavigation()->isDone();
        }
        if (!$this->mob->isWithinRestriction($target->getPosition())) {
            return false;
        }
        if ($target instanceof Player) {
            return !$target->isCreative();
        }

        return true;
    }

    public function start(): void
    {
        $this->mob->getNavigation()->moveToPath($this->path, $this->speedModifier);
        $this->mob->setAggressive();

        $this->ticksToRecalculatePath = 0;
        $this->ticksToAttack = 0;
    }

    public function stop(): void
    {
        $target = $this->mob->getTargetEntity();
        if ($target instanceof Player && $target->isCreative()) {
            $this->mob->setTargetEntity(null);
        }

        $this->mob->setAggressive(false);
        $this->mob->getNavigation()->stop();
    }

    public function requiresUpdateEveryTick(): bool
    {
        return true;
    }

    public function tick(): void
    {
        $target = $this->mob->getTargetEntity();
        if (null === $target) {
            return;
        }

        $this->mob->getLookControl()->setLookAt($target, 30, 30);

        $distSqr = $this->mob->getPerceivedDistanceSqrForMeleeAttack($target);
        $this->ticksToRecalculatePath = \max($this->ticksToRecalculatePath - 1, 0);

        if (($this->alwaysFollowTarget || $this->mob->getSensing()->canSee($target))
            && $this->ticksToRecalculatePath <= 0
            && (
                !isset($this->lastTargetPosition)
                || $target->getPosition()->distanceSquared($this->lastTargetPosition) >= 1
                || $this->mob->getRandom()->nextFloat() < 0.05
            )
        ) {
            $this->lastTargetPosition = $target->getPosition();
            $this->ticksToRecalculatePath = 4 + $this->mob->getRandom()->nextBoundedInt(7);

            if ($distSqr > 1024) { // 32 ** 2
                $this->ticksToRecalculatePath += 10;
            } elseif ($distSqr > 256) { // 16 ** 2
                $this->ticksToRecalculatePath += 5;
            }

            $this->mob->getNavigation()->moveToEntity($target, $this->speedModifier);
            $this->ticksToRecalculatePath = $this->adjustedTickDelay($this->ticksToRecalculatePath);
        }

        $this->ticksToAttack = \max($this->ticksToAttack - 1, 0);
        $this->checkAndPerformAttack($target, $distSqr);
    }

    public function resetAttackCooldown(): void
    {
        $this->ticksToAttack = $this->getAttackInterval();
    }

    public function isTimeToAttack(): bool
    {
        return $this->ticksToAttack <= 0;
    }

    public function getTicksToAttack(): int
    {
        return $this->ticksToAttack;
    }

    public function getAttackInterval(): int
    {
        return $this->adjustedTickDelay(self::ATTACK_INTERVAL);
    }

    public function getAttackReachSquared(Entity $target): float
    {
        $entityWidth = $this->mob->getSize()->getWidth();

        return $entityWidth * 2 * $entityWidth * 2 + $target->getSize()->getWidth();
    }

    protected function checkAndPerformAttack(Entity $target, float $distanceSquared): void
    {
        if ($distanceSquared <= $this->getAttackReachSquared($target) && $this->isTimeToAttack()) {
            $this->resetAttackCooldown();
            $this->mob->attackEntity($target);
        }
    }
}
