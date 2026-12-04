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
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;

class LeapAtTargetGoal extends Goal
{
    protected Entity $target;

    public function __construct(
        protected Mob $mob,
        protected float $yMotion
    ) {
        $this->setFlags(Goal::FLAG_JUMP, Goal::FLAG_MOVE);
    }

    public function canUse(): bool
    {
        // TODO: Check there is no passanger controlling movement

        if (!$this->mob->isOnGround()) {
            return false;
        }

        $target = $this->mob->getTargetEntity();
        if (null === $target) {
            return false;
        }

        $distanceSquared = $this->mob->getLocation()->distanceSquared($target->getLocation());
        if ($distanceSquared < 2 ** 2 || $distanceSquared > 4 ** 2) {
            return false;
        }

        if (0 === $this->mob->getRandom()->nextBoundedInt($this->reducedTickDelay(5))) {
            $this->target = $target;

            return true;
        }

        return false;
    }

    public function canContinueToUse(): bool
    {
        return !$this->mob->isOnGround();
    }

    public function start(): void
    {
        $position = $this->mob->getLocation();
        $targetPosition = $this->target->getLocation();

        $leap = new Vector3($targetPosition->x - $position->x, 0.0, $targetPosition->z - $position->z);
        if ($leap->lengthSquared() > 0.0000001) {
            $leap = $leap->normalize()->multiply(0.4)->addVector($this->mob->getMotion()->multiply(0.2));
        }
        $leap->y = $this->yMotion;

        $this->mob->setMotion($leap);
    }

    public function stop(): void
    {
        unset($this->target);
    }
}
