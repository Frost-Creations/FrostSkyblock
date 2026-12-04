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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\TargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting\TargetingConditions;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Enderman;
use pocketmine\entity\Entity;
use pocketmine\math\AxisAlignedBB;
use pocketmine\player\Player;

class LookForStaringPlayerGoal extends TargetGoal
{
    protected int $aggroCooldownTicks = 0;

    protected TargetingConditions $startAggroTargetConditions;

    public function __construct(
        protected Enderman $enderman,
        ?TargetingConditions $startAggroTargetConditions = null
    ) {
        parent::__construct($enderman, false, false);

        $this->startAggroTargetConditions = $startAggroTargetConditions ?? (new TargetingConditions())
            ->allowUnseeable()
            ->testInvisible(false)
            ->setRange($this->getFollowDistance())
        ;
    }

    public function canUse(): bool
    {
        if ($this->aggroCooldownTicks > 0) {
            --$this->aggroCooldownTicks;

            return false;
        }

        $this->findTarget();

        return null !== $this->target;
    }

    public function getTargetSearchArea(float $range): AxisAlignedBB
    {
        return $this->enderman->getBoundingBox()->expandedCopy($range, $range, $range);
    }

    public function isAngerTriggering(Player $player): bool
    {
        return $this->enderman->isLookingAtMe($player);
    }

    public function start(): void
    {
        $this->aggroCooldownTicks = $this->adjustedTickDelay(100);
        $this->enderman->setTargetEntity($this->target);
        $this->enderman->onBeingStaredAt();

        parent::start();
    }

    protected function findTarget(): void
    {
        $pos = $this->enderman->getLocation();
        $this->target = \array_reduce(
            $this->enderman->getWorld()->getCollidingEntities($this->getTargetSearchArea($this->getFollowDistance()), $this->enderman),
            function (?Player $carry, Entity $current) use ($pos): ?Player {
                if (!$current instanceof Player
                    || !$this->isAngerTriggering($current)
                    || !$this->canAttack($current, $this->startAggroTargetConditions)
                ) {
                    return $carry;
                }

                return (null !== $carry
                    && $carry->getPosition()->distanceSquared($pos) < $current->getPosition()->distanceSquared($pos)
                ) ? $carry : $current;
            },
            null
        );
    }
}
