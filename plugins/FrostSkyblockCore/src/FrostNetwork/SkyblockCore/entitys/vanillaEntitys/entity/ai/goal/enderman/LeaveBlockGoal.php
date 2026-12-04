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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\enderman;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\Goal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Enderman;
use pocketmine\math\Vector3;

class LeaveBlockGoal extends Goal
{
    public function __construct(
        protected Enderman $entity
    ) {}

    public function canUse(): bool
    {
        if (null === $this->entity->getCarriedBlock()) {
            return false;
        }

        if (!$this->entity->getSettings()->isMobGriefingEnabled()) {
            return false;
        }

        return 0 === $this->entity->getRandom()->nextBoundedInt($this->reducedTickDelay(2000));
    }

    public function start(): void
    {
        $this->entity->getNavigation()->stop();
    }

    public function tick(): void
    {
        $carriedBlock = $this->entity->getCarriedBlock();
        if (null === $carriedBlock) {
            return;
        }

        $world = $this->entity->getWorld();
        $entityPos = $this->entity->getPosition();

        $random = $this->entity->getRandom();
        $pos = new Vector3(
            \floor($entityPos->getX() - 1 + $random->nextFloat() * 2),
            \floor($entityPos->getY() + $random->nextFloat() * 2),
            \floor($entityPos->getZ() - 1 + $random->nextFloat() * 2)
        );

        if ($this->entity->placeBlock($pos)) {
            $this->entity->setCarriedBlock(null);
        }
    }
}
