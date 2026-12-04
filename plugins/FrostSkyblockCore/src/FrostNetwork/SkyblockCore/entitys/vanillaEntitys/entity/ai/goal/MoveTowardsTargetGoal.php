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
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;

class MoveTowardsTargetGoal extends Goal
{
    private ?Entity $target = null;

    private Vector3 $wantedPos;

    public function __construct(
        protected PathfinderMob $mob,
        protected float $speedModifier,
        protected float $within
    ) {
        $this->setFlags(Goal::FLAG_MOVE);
    }

    public function canUse(): bool
    {
        $target = $this->mob->getTargetEntity();
        if (null === $target) {
            return false;
        }
        $this->target = $target;

        $targetPos = $target->getPosition();
        if ($targetPos->distanceSquared($this->mob->getPosition()) > $this->within ** 2) {
            return false;
        }

        $randomPos = DefaultPositionGenerator::getPosTowards($this->mob, 16, 7, $targetPos, \M_PI_2);
        if (null === $randomPos) {
            return false;
        }

        $this->wantedPos = $randomPos;

        return true;
    }

    public function canContinueToUse(): bool
    {
        return null !== $this->target
            && !$this->mob->getNavigation()->isDone()
            && $this->target->isAlive()
            && $this->target->getPosition()->distanceSquared($this->mob->getPosition()) < $this->within ** 2;
    }

    public function start(): void
    {
        $this->mob->getNavigation()->moveToXYZ($this->wantedPos->x, $this->wantedPos->y, $this->wantedPos->z, $this->speedModifier);
    }

    public function stop(): void
    {
        $this->target = null;
    }
}
