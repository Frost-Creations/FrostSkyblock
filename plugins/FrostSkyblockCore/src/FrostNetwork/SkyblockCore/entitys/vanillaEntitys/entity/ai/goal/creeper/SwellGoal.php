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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\creeper;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\Goal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;

class SwellGoal extends Goal
{
    public const DEFAULT_START_DISTANCE = 2.5;
    public const DEFAULT_STOP_DISTANCE = 6;

    public function __construct(
        protected Creeper $entity,
        protected float $startDistance = self::DEFAULT_START_DISTANCE,
        protected float $stopDistance = self::DEFAULT_STOP_DISTANCE
    ) {
        $this->setFlags(Goal::FLAG_MOVE);
    }

    public function canUse(): bool
    {
        if ($this->entity->isIgnited()) {
            return false; // Creeper is forced to explode.
        }

        $target = $this->entity->getTargetEntity();

        return $this->entity->isSwelling()
            || (null !== $target && $this->entity->getPosition()->distanceSquared($target->getPosition()) < ($this->startDistance ** 2));
    }

    public function start(): void
    {
        $this->entity->getNavigation()->stop();
    }

    public function requiresUpdateEveryTick(): bool
    {
        return true;
    }

    public function tick(): void
    {
        $target = $this->entity->getTargetEntity();

        if (null === $target
            || $this->entity->getPosition()->distanceSquared($target->getPosition()) > ($this->stopDistance ** 2)
            || !$this->entity->getSensing()->canSee($target)
        ) {
            $this->entity->setSwelling(false);
        } else {
            $this->entity->setSwelling();
        }
    }
}
