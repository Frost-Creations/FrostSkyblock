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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting\TargetingConditions;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Animal;
use pocketmine\entity\Living;
use pocketmine\math\AxisAlignedBB;

class BreedGoal extends Goal
{
    public const PARTNER_SEARCH_RANGE = 8;

    protected TargetingConditions $partnerConditions;

    protected Animal $partner;

    protected int $loveTicks = 0;

    /**
     * @phpstan-param ?class-string<Animal> $partnerClass
     */
    public function __construct(
        protected Animal $entity,
        protected float $speedModifier,
        ?string $partnerClass = null
    ) {
        $partnerClass ??= $entity::class;
        $this->partnerConditions = self::PARTNER_TARGETING()->setValidator(function (Living $target) use ($partnerClass) {
            return $target instanceof $partnerClass && $this->entity->canMate($target);
        });

        $this->setFlags(Goal::FLAG_MOVE, Goal::FLAG_LOOK);
    }

    public static function PARTNER_TARGETING(): TargetingConditions
    {
        return (new TargetingConditions())
            ->setRange(self::PARTNER_SEARCH_RANGE)
            ->allowNonAttackable()
            ->allowUnseeable()
        ;
    }

    public function canUse(): bool
    {
        if (!$this->entity->isInLove()) {
            return false;
        }

        if (($partner = $this->getFreePartner()) !== null) {
            $this->partner = $partner;

            return true;
        }

        return false;
    }

    public function canContinueToUse(): bool
    {
        return $this->partner->isAlive() && $this->partner->isInLove() && $this->loveTicks < 60;
    }

    public function stop(): void
    {
        unset($this->partner);
        $this->loveTicks = 0;
    }

    public function tick(): void
    {
        $this->entity->getLookControl()->setLookAt($this->partner, 10);
        $this->entity->getNavigation()->moveToEntity($this->partner, $this->speedModifier);

        ++$this->loveTicks;
        if ($this->loveTicks >= 60 && $this->entity->getLocation()->distanceSquared($this->partner->getLocation()) < 9) {
            $this->bread();
        }
    }

    public function getPartnerSearchArea(float $range = self::PARTNER_SEARCH_RANGE): AxisAlignedBB
    {
        return $this->entity->getBoundingBox()->expandedCopy($range, $range, $range);
    }

    public function getFreePartner(): ?Animal
    {
        $nearest = null;
        $bestDistance = \INF;

        $position = $this->entity->getPosition();
        foreach ($this->entity->getWorld()->getCollidingEntities($this->getPartnerSearchArea(), $this->entity) as $other) {
            if (!$other instanceof Animal || !$this->partnerConditions->test($this->entity, $other)) {
                continue;
            }

            if (($distanceSquared = $position->distanceSquared($other->getPosition())) < $bestDistance) {
                $nearest = $other;
                $bestDistance = $distanceSquared;
            }
        }

        return $nearest;
    }

    public function bread(): void
    {
        $this->entity->spawnChildFromBreeding($this->partner);
    }
}
