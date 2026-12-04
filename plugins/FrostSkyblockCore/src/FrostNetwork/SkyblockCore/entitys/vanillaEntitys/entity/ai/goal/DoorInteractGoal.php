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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\navigation\GroundPathNavigation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\Door;
use pocketmine\math\Vector3;

abstract class DoorInteractGoal extends Goal
{
    protected Vector3 $doorPosition;

    protected bool $isValidDoor = false;
    protected bool $shouldStop = false;

    private float $initialXOffset = 0.0;
    private float $initialZOffset = 0.0;

    public function __construct(protected PathfinderMob $entity)
    {
        if (!$entity->getNavigation() instanceof GroundPathNavigation) {
            throw new \InvalidArgumentException('This entity type does not support path navigation');
        }
    }

    public function canUse(): bool
    {
        if (!$this->entity->getNavigation() instanceof GroundPathNavigation) {
            return false;
        }
        if (!$this->entity->isCollidedHorizontally) {
            return false;
        }

        $path = $this->entity->getNavigation()->getPath();
        if (null === $path || $path->isDone()) {
            return false;
        }

        $length = \min($path->getNodeCount(), $path->getNextNodeIndex() + 2);
        for ($i = 0; $i < $length; ++$i) {
            $node = $path->getNode($i);
            $doorPos = new Vector3((int) $node->x, (int) $node->y + 1, (int) $node->z);
            if ($this->entity->getPosition()->distanceSquared($doorPos) <= 2.25) {
                $block = $this->entity->getWorld()->getBlock($doorPos);
                if ($block instanceof Door && BlockTypeIds::IRON_DOOR !== $block->getTypeId()) {
                    $this->doorPosition = $doorPos;
                    $this->isValidDoor = true;

                    return true;
                }
            }
        }

        $doorPos = $this->entity->getPosition()->add(0, 1, 0);
        $block = $this->entity->getWorld()->getBlock($doorPos);
        if ($block instanceof Door && BlockTypeIds::IRON_DOOR !== $block->getTypeId()) {
            $this->doorPosition = $doorPos;
            $this->isValidDoor = true;

            return true;
        }

        return false;
    }

    public function canContinueToUse(): bool
    {
        return !$this->shouldStop;
    }

    public function start(): void
    {
        $this->shouldStop = false;
        $this->initialXOffset = $this->doorPosition->x + 0.5 - $this->entity->getPosition()->x;
        $this->initialZOffset = $this->doorPosition->z + 0.5 - $this->entity->getPosition()->z;
    }

    public function tick(): void
    {
        $currentXOffset = $this->doorPosition->x + 0.5 - $this->entity->getPosition()->x;
        $currentZOffset = $this->doorPosition->z + 0.5 - $this->entity->getPosition()->z;
        $dot = $this->initialXOffset * $currentXOffset + $this->initialZOffset * $currentZOffset;

        if ($dot < 0.0) {
            $this->shouldStop = true;
        }
    }

    public function stop(): void
    {
        unset($this->doorPosition);
    }

    public function requiresUpdateEveryTick(): bool
    {
        return true;
    }

    protected function isDoorOpen(): bool
    {
        if (!$this->isValidDoor) {
            return false;
        }

        $block = $this->entity->getWorld()->getBlock($this->doorPosition);
        if (!$block instanceof Door) {
            $this->isValidDoor = false;

            return false;
        }

        return $block->isOpen();
    }

    protected function setDoorOpen(bool $open): void
    {
        if (!$this->isValidDoor) {
            return;
        }

        $world = $this->entity->getWorld();
        $block = $world->getBlock($this->doorPosition);
        if ($block instanceof Door) {
            $world->setBlock($this->doorPosition, $block->setOpen($open));
        }
    }
}
