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
use pocketmine\entity\Living;

class SlimeAttackGoal extends Goal
{
    public const DEFAULT_ATTACK_COOLDOWN = 10;

    protected int $growTiredTimer;

    protected int $attackTimer = 0;

    public function __construct(protected Slime $mob, protected int $attackCooldown = self::DEFAULT_ATTACK_COOLDOWN)
    {
        $this->setFlags(Goal::FLAG_LOOK);
    }

    public function canUse(): bool
    {
        $target = $this->mob->getTargetEntity();
        if (!$target instanceof Living) {
            return false;
        }

        return $this->mob->canAttack($target);
    }

    public function start(): void
    {
        $this->growTiredTimer = $this->reducedTickDelay(300);

        parent::start();
    }

    public function canContinueToUse(): bool
    {
        $target = $this->mob->getTargetEntity();
        if (!$target instanceof Living) {
            return false;
        }

        if (!$this->mob->canAttack($target)) {
            return false;
        }

        return --$this->growTiredTimer > 0;
    }

    public function requiresUpdateEveryTick(): bool
    {
        return true;
    }

    public function tick(): void
    {
        --$this->attackTimer;

        $target = $this->mob->getTargetEntity();
        if (null !== $target) {
            $this->mob->getLookControl()->setLookAt($target, 10, 10);

            if ($this->attackTimer <= 0
                && $this->mob->getAttackDamage() > 0
                && ($bb = $this->mob->getBoundingBox())->intersectsWith($target->getBoundingBox())
            ) {
                $attackValidator = $this->mob->getAttackableValidator();
                foreach ($this->mob->getWorld()->getCollidingEntities($bb, $this->mob) as $entity) {
                    if ($entity instanceof Living && $attackValidator($entity)) {
                        $this->mob->attackEntity($entity);
                    }
                }

                $this->attackTimer = $this->attackCooldown;
            }
        }

        $this->mob->getMoveControl()->setDirection($this->mob->getLocation()->getYaw(), true);
    }
}
