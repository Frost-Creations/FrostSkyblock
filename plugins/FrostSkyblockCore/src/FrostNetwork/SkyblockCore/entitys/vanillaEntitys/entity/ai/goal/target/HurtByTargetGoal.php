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
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\math\AxisAlignedBB;

class HurtByTargetGoal extends TargetGoal
{
    public const ALERT_RANGE_Y = 10;

    private TargetingConditions $targetingConditions;

    private bool $alertSameType = false;

    private int $lastDamageTick = -1;

    /** @phpstan-var class-string<Living>[] */
    private array $ignoredDamagers = [];

    /** @phpstan-var class-string<Living>[] */
    private array $ignoredAlert = [];

    /**
     * @phpstan-param class-string<Living> $ignoredDamagers
     */
    public function __construct(Mob $entity, string ...$ignoredDamagers)
    {
        parent::__construct($entity, true);

        $this->ignoredDamagers = $ignoredDamagers;
        $this->targetingConditions = self::HURT_BY_TARGETING();

        $this->setFlags(Goal::FLAG_TARGET);
    }

    public static function HURT_BY_TARGETING(): TargetingConditions
    {
        return (new TargetingConditions())
            ->allowUnseeable()
            ->testInvisible(false)
        ;
    }

    /**
     * @phpstan-param class-string<Living> $ignoredAlert
     *
     * @return $this
     */
    public function setAlertOthers(string ...$ignoredAlert): self
    {
        $this->alertSameType = true;
        $this->ignoredAlert = $ignoredAlert;

        return $this;
    }

    public function canUse(): bool
    {
        $lastDamageTick = $this->entity->getLastDamageByEntityTick();
        $lastDamage = $this->entity->getLastDamageByEntity();
        if ($lastDamageTick !== $this->lastDamageTick && null !== $lastDamage) {
            $damager = $lastDamage->getDamager();
            if (!$damager instanceof Living) {
                return false;
            }

            foreach ($this->ignoredDamagers as $ignoredDamager) {
                if ($damager instanceof $ignoredDamager) {
                    return false;
                }
            }

            return $this->canAttack($damager, $this->targetingConditions);
        }

        return false;
    }

    public function start(): void
    {
        /** @var EntityDamageByEntityEvent $lastDamage */
        $lastDamage = $this->entity->getLastDamageByEntity();

        /** @var Living $target */
        $target = $lastDamage->getDamager();

        $this->entity->setTargetEntity($target);
        $this->target = $target;
        $this->lastDamageTick = $this->entity->getLastDamageByEntityTick();
        $this->unseenMemoryTicks = 300;

        if ($this->alertSameType) {
            $this->alertOthers($target);
        }

        parent::start();
    }

    public function getAlertOthersArea(float $range): AxisAlignedBB
    {
        return $this->entity->getBoundingBox()->expandedCopy($range, self::ALERT_RANGE_Y, $range);
    }

    protected function alertOthers(Living $target): void
    {
        foreach ($this->entity->getWorld()->getCollidingEntities($this->getAlertOthersArea($this->getFollowDistance()), $this->entity) as $other) {
            if ($other instanceof $this->entity
                && null === $other->getTargetEntityId()
                && !$this->shouldIgnoreAlert($other)
            ) { // TODO: Tamable entities check if this and other entities are not from the same owner
                $this->alertOther($other, $target);
            }
        }
    }

    protected function alertOther(Mob $entity, Living $target): void
    {
        $entity->setTargetEntity($target);
    }

    private function shouldIgnoreAlert(Mob $entity): bool
    {
        foreach ($this->ignoredAlert as $ignored) {
            if ($entity instanceof $ignored) {
                return true;
            }
        }

        return false;
    }
}
