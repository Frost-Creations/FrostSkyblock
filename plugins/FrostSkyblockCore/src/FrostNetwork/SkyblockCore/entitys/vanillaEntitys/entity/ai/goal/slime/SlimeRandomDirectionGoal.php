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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\slime;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\Goal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Slime;
use pocketmine\entity\effect\VanillaEffects;

class SlimeRandomDirectionGoal extends Goal
{
    protected float $chosenDegrees;

    protected int $nextRandomizeTime = 0;

    public function __construct(protected Slime $mob)
    {
        $this->setFlags(Goal::FLAG_LOOK);
    }

    public function canUse(): bool
    {
        return null === $this->mob->getTargetEntityId() && (
            $this->mob->isOnGround()
            || $this->mob->isInWater()
            || $this->mob->isInLava()
            || $this->mob->getEffects()->has(VanillaEffects::LEVITATION())
        );
    }

    public function tick(): void
    {
        if (--$this->nextRandomizeTime <= 0) {
            $this->nextRandomizeTime = $this->adjustedTickDelay(40 + $this->mob->getRandom()->nextBoundedInt(60));
            $this->chosenDegrees = $this->mob->getRandom()->nextBoundedInt(360);
        }

        $this->mob->getMoveControl()->setDirection($this->chosenDegrees, false);
    }
}
