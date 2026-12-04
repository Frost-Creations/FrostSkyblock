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
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\math\Vector3;
use pocketmine\math\VoxelRayTrace;

class TakeBlockGoal extends Goal
{
    public function __construct(
        protected Enderman $entity
    ) {}

    public function canUse(): bool
    {
        if (null !== $this->entity->getCarriedBlock()) {
            return false;
        }

        if (!$this->entity->getSettings()->isMobGriefingEnabled()) {
            return false;
        }

        return 0 === $this->entity->getRandom()->nextBoundedInt($this->reducedTickDelay(20));
    }

    public function start(): void
    {
        $this->entity->getNavigation()->stop();
    }

    public function tick(): void
    {
        $world = $this->entity->getWorld();
        $entityPos = $this->entity->getPosition();

        $random = $this->entity->getRandom();
        $targetPos = new Vector3(
            \floor($entityPos->getX() - 2 + $random->nextFloat() * 4),
            \floor($entityPos->getY() + $random->nextFloat() * 3),
            \floor($entityPos->getZ() - 2 + $random->nextFloat() * 4)
        );

        $targetBlock = $world->getBlock($targetPos);
        if (!Enderman::isHoldableBlock($targetBlock)) {
            return;
        }

        foreach (VoxelRayTrace::betweenPoints($this->entity->getEyePos(), $targetPos->add(0.5, 0.5, 0.5)) as $vector3) {
            if ($vector3->equals($targetPos)) {
                break;
            }
            $block = $world->getBlockAt((int) $vector3->x, (int) $vector3->y, (int) $vector3->z);
            if (BlockTypeIds::AIR !== $block->getTypeId()) {
                return;
            }
        }

        $world->setBlock($targetPos, VanillaBlocks::AIR());
        $this->entity->setCarriedBlock($targetBlock);
    }
}
