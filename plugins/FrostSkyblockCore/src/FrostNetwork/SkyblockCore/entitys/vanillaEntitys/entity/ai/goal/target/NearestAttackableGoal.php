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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\Goal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting\TargetingConditions;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use pocketmine\entity\Entity;
use pocketmine\entity\Living;
use pocketmine\math\AxisAlignedBB;
use pocketmine\utils\Utils;

class NearestAttackableGoal extends TargetGoal
{
    public const DEFAULT_RANDOM_INTERVAL = 10;

    protected int $randomInterval;

    protected TargetingConditions $targetingConditions;

    /**
     * @phpstan-param class-string<Living> $targetType
     */
    public function __construct(
        Mob $entity,
        protected string $targetType,
        int $interval = self::DEFAULT_RANDOM_INTERVAL,
        bool $mustSee = true,
        bool $mustReach = false,
        ?\Closure $targetValidator = null
    ) {
        if (Living::class !== $targetType) {
            Utils::testValidInstance($targetType, Living::class);
        }

        parent::__construct($entity, $mustSee, $mustReach);

        $this->randomInterval = $this->reducedTickDelay($interval);
        $this->targetingConditions = (new TargetingConditions())
            ->setRange($this->getFollowDistance())
            ->setValidator($targetValidator)
        ;

        $this->setFlags(Goal::FLAG_TARGET);
    }

    public function canUse(): bool
    {
        if ($this->randomInterval > 0 && 0 !== $this->entity->getRandom()->nextBoundedInt($this->randomInterval)) {
            return false;
        }

        $this->findTarget();

        return null !== $this->target;
    }

    public function getTargetSearchArea(float $range): AxisAlignedBB
    {
        return $this->entity->getBoundingBox()->expandedCopy($range, 0.4, $range);
    }

    public function start(): void
    {
        $this->entity->setTargetEntity($this->target);
        parent::start();
    }

    public function setTarget(?Living $target): void
    {
        $this->target = $target;
    }

    protected function findTarget(): void
    {
        $pos = $this->entity->getEyePos();
        $this->target = \array_reduce(
            $this->entity->getWorld()->getCollidingEntities($this->getTargetSearchArea($this->getFollowDistance()), $this->entity),
            function (?Living $carry, Entity $current) use ($pos): ?Living {
                if (!$current instanceof $this->targetType || !$this->targetingConditions->test($this->entity, $current)) {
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
