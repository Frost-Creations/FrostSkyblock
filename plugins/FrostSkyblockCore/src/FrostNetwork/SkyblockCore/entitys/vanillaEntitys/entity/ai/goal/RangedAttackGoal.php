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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\entity\Entity;

class RangedAttackGoal extends Goal
{
    protected Entity $target;

    protected float $attackRadiusSquared;

    protected int $seeTime = 0;
    protected int $attackTime = -1;

    public function __construct(
        protected Mob $mob,
        protected float $speedModifier,
        protected int $minAttackInterval,
        protected int $maxAttackInterval,
        protected float $attackRadius
    ) {
        $this->attackRadiusSquared = $attackRadius ** 2;

        $this->setFlags(Goal::FLAG_MOVE, Goal::FLAG_LOOK);
    }

    public function canUse(): bool
    {
        $target = $this->mob->getTargetEntity();
        if (null === $target) {
            return false;
        }
        if (!$target->isAlive()) {
            return false;
        }

        $this->target = $target;

        return true;
    }

    public function canContinueToUse(): bool
    {
        return $this->canUse() || $this->target->isAlive() && !$this->mob->getNavigation()->isDone();
    }

    public function stop(): void
    {
        unset($this->target);

        $this->seeTime = 0;
        $this->attackTime = -1;
    }

    public function requiresUpdateEveryTick(): bool
    {
        return true;
    }

    public function tick(): void
    {
        $distanceSqr = $this->mob->getPosition()->distanceSquared($this->target->getPosition());
        $canSee = $this->mob->getSensing()->canSee($this->target);
        if ($canSee) {
            ++$this->seeTime;
        } else {
            $this->seeTime = 0;
        }

        if (!($distanceSqr > $this->attackRadiusSquared) && $this->seeTime >= 5) {
            $this->mob->getNavigation()->stop();
        } else {
            $this->mob->getNavigation()->moveToEntity($this->target, $this->speedModifier);
        }

        $this->mob->getLookControl()->setLookAt($this->target, 30, 30);

        if (0 === --$this->attackTime) {
            if (!$canSee) {
                return;
            }

            $distancePercentage = \sqrt($distanceSqr) / $this->attackRadius;
            $this->mob->performRangedAttack($this->target, EntityUtils::clamp($distancePercentage, 0.1, 1));

            $this->attackTime = (int) \floor($distancePercentage * ($this->maxAttackInterval - $this->minAttackInterval) + $this->minAttackInterval);
        } elseif ($this->attackTime < 0) {
            $this->attackTime = (int) \floor(EntityUtils::lerp(
                \sqrt($distanceSqr) / $this->attackRadius,
                $this->minAttackInterval,
                $this->maxAttackInterval
            ));
        }
    }
}
