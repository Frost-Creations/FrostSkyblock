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

use Closure;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\OfferFlowerAnimation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\WithdrawFlowerAnimation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\golem\IronGolem;
use pocketmine\entity\Entity;
use pocketmine\entity\Villager;
use pocketmine\math\AxisAlignedBB;
use pocketmine\world\World;

class OfferFlowerGoal extends Goal
{
    public const DEFAULT_FLOWER_OFFER_TICKS = 400;

    public const TARGET_SEARCH_RANGE = 6; // blocks

    /** @phpstan-var Closure(Entity) : bool */
    private \Closure $targetValidator;

    private Entity $target;

    private int $remainingTicks = 0;

    /**
     * @phpstan-param null|Closure(Entity) : bool $targetValidator
     */
    public function __construct(
        protected IronGolem $mob,
        protected int $offerFlowerTicks = self::DEFAULT_FLOWER_OFFER_TICKS,
        ?\Closure $targetValidator = null
    ) {
        $this->targetValidator = $targetValidator ?? fn (Entity $e) => $e instanceof Villager;

        $this->setFlags(Goal::FLAG_MOVE, Goal::FLAG_LOOK);
    }

    public function getTargetSearchArea(): AxisAlignedBB
    {
        return $this->mob->getBoundingBox()->expandedCopy(self::TARGET_SEARCH_RANGE, self::TARGET_SEARCH_RANGE, self::TARGET_SEARCH_RANGE);
    }

    public function canUse(): bool
    {
        $time = $this->mob->getWorld()->getTimeOfDay();
        if ($time >= World::TIME_NIGHT && $time < World::TIME_SUNRISE) { // is day check
            return false;
        }

        if (0 !== $this->mob->getRandom()->nextBoundedInt(8000)) {
            return false;
        }

        $target = null;
        $bestDistanceSquared = \INF;

        foreach ($this->mob->getWorld()->getCollidingEntities($this->getTargetSearchArea(), $this->mob) as $entity) {
            if (!($this->targetValidator)($entity)) {
                continue;
            }

            $distanceSquared = $entity->getPosition()->distanceSquared($this->mob->getPosition());
            if ($distanceSquared < $bestDistanceSquared) {
                $target = $entity;
                $bestDistanceSquared = $distanceSquared;
            }
        }

        if (null !== $target) {
            $this->target = $target;

            return true;
        }

        return false;
    }

    public function canContinueToUse(): bool
    {
        return $this->remainingTicks > 0;
    }

    public function start(): void
    {
        $this->remainingTicks = $this->adjustedTickDelay($this->offerFlowerTicks);

        $this->mob->broadcastAnimation(new OfferFlowerAnimation($this->mob, $this->offerFlowerTicks));
    }

    public function stop(): void
    {
        unset($this->target);

        $this->mob->broadcastAnimation(new WithdrawFlowerAnimation($this->mob));
    }

    public function tick(): void
    {
        $this->mob->getLookControl()->setLookAt($this->target, 30, 30);
    }
}
