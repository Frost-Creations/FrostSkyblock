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
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\utils\ItemSet;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\entity\Human;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\player\Player;

class TemptGoal extends Goal
{
    public const TEMP_RANGE = 16;

    private TargetingConditions $targetingConditions;

    private Player $player;

    private Location $lastPlayerLocation;

    private int $calmDown = 0;

    private bool $isRunning = false;

    public function __construct(
        protected PathfinderMob $entity,
        protected float $speedModifier,
        protected ItemSet $items,
        protected bool $canScare
    ) {
        $this->targetingConditions = static::TEMP_TARGETING()->setValidator(\Closure::fromCallable([$this, 'shouldFollow']));

        $this->setFlags(Goal::FLAG_MOVE, Goal::FLAG_LOOK);
    }

    public static function TEMP_TARGETING(): TargetingConditions
    {
        return (new TargetingConditions())
            ->setRange(self::TEMP_RANGE)
            ->allowNonAttackable()
            ->allowInvulnerable()
            ->allowUnseeable()
        ;
    }

    public function canUse(): bool
    {
        if ($this->calmDown > 0) {
            --$this->calmDown;

            return false;
        }

        $player = EntityUtils::getNearestPlayer($this->entity, self::TEMP_RANGE, $this->targetingConditions);
        if (null !== $player) {
            $this->player = $player;

            return true;
        }

        return false;
    }

    public function canContinueToUse(): bool
    {
        if ($this->canScare()) {
            $pLocation = $this->player->getLocation();
            if ($this->entity->getPosition()->distanceSquared($pLocation) < 36) {
                if ($pLocation->distanceSquared($this->lastPlayerLocation) > 0.01) {
                    return false;
                }

                if (\abs($pLocation->yaw - $this->lastPlayerLocation->yaw) > 5
                    || \abs($pLocation->pitch - $this->lastPlayerLocation->pitch) > 5
                ) {
                    return false;
                }
            } else {
                $this->lastPlayerLocation = $pLocation;
            }

            $this->lastPlayerLocation->yaw = $pLocation->yaw;
            $this->lastPlayerLocation->pitch = $pLocation->pitch;
        }

        return $this->canUse();
    }

    public function start(): void
    {
        $this->lastPlayerLocation = $this->player->getLocation();

        $this->isRunning = true;
    }

    public function stop(): void
    {
        unset($this->player, $this->lastPlayerLocation);

        $this->entity->getNavigation()->stop();
        $this->calmDown = $this->reducedTickDelay(100);

        $this->isRunning = false;
    }

    public function tick(): void
    {
        $this->entity->getLookControl()->setLookAt($this->player, $this->entity->getMaxYawRot() + 20);
        if ($this->entity->getPosition()->distanceSquared($this->player->getPosition()) < 6.25) {
            $this->entity->getNavigation()->stop();
        } else {
            $this->entity->getNavigation()->moveToEntity($this->player, $this->speedModifier);
        }
    }

    public function isRunning(): bool
    {
        return $this->isRunning;
    }

    protected function canScare(): bool
    {
        return $this->canScare;
    }

    private function shouldFollow(Living $entity): bool
    {
        return $entity instanceof Human && (
            $this->items->contains($entity->getInventory()->getItemInHand())
            || $this->items->contains($entity->getOffHandInventory()->getItem(0))
        );
    }
}
