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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting;

use Closure;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\entity\Living as PMLiving;
use pocketmine\player\Player;

class TargetingConditions
{
    /**
     * @phpstan-param null|Closure(PMLiving) : bool $validator
     */
    public function __construct(
        protected float $range = -1,
        protected bool $allowInvulnerable = false,
        protected bool $allowUnseeable = false,
        protected bool $allowNonAttackable = false,
        protected bool $testInvisible = true,
        protected ?\Closure $validator = null
    ) {}

    public function setRange(float $range): self
    {
        $this->range = $range;

        return $this;
    }

    /**
     * @phpstan-param null|Closure(PMLiving) : bool $validator
     */
    public function setValidator(?\Closure $validator): self
    {
        $this->validator = $validator;

        return $this;
    }

    public function allowInvulnerable(bool $value = true): self
    {
        $this->allowInvulnerable = $value;

        return $this;
    }

    public function allowUnseeable(bool $value = true): self
    {
        $this->allowUnseeable = $value;

        return $this;
    }

    public function allowNonAttackable(bool $value = true): self
    {
        $this->allowNonAttackable = $value;

        return $this;
    }

    public function testInvisible(bool $value = true): self
    {
        $this->testInvisible = $value;

        return $this;
    }

    public function test(?Mob $entity, PMLiving $target): bool
    {
        if ($entity === $target) {
            return false;
        }

        if ($target instanceof Player && $target->isSpectator()) {
            return false;
        }

        if (!$target->isAlive()) {
            return false;
        }

        if (!$this->allowInvulnerable && ($target instanceof Player && $target->isCreative())) {
            return false;
        }

        if ($target instanceof FrostPlayer) {
            if (!API::isHubServer()) {
                if ($target->getCurrentProfileID() !== $target->getWorld()->getFolderName()) {
                    return false;
                }
            }

            if ($target->getSession()->hasAccessory(API::getItem(CustomItemIds::INTIMIDATION_TALISMAN)) && 1 === $entity->getLevel()) {
                return false;
            }
        }

        if (null !== $this->validator && !($this->validator)($target)) {
            return false;
        }
        if (null !== $entity) {
            if (!$this->allowNonAttackable) {
                if ($entity instanceof Living && !$entity->canAttack($target)) {
                    return false;
                }
            }
            if ($this->range > 0) {
                $percent = $this->testInvisible ? TargetingUtils::getVisibilityPercent($target, $entity) : 1.0;
                $visibility = \max($this->range * $percent, 2.0);
                $distanceSquare = $entity->getLocation()->distanceSquared($target->getLocation());
                if ($distanceSquare > $visibility * $visibility) {
                    return false;
                }
            }
            if (!$this->allowUnseeable && $entity instanceof Mob && !$entity->getSensing()->canSee($target)) {
                return false;
            }
        }

        return true;
    }
}
