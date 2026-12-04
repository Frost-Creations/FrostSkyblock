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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\DoorBumpSound;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\DoorCrashSound;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelEvent;

class BreakDoorGoal extends DoorInteractGoal
{
    public const DEFAULT_MAX_PROGRESS = 240; // in ticks

    private const SIXTEEN_BITS_INT_MAX = 65535;

    private int $breakProgress = 0;
    private int $maxProgress;

    public function __construct(
        PathfinderMob $entity,
        protected int $minDifficulty,
        int $maxProgress = self::DEFAULT_MAX_PROGRESS
    ) {
        parent::__construct($entity);
        $this->maxProgress = \min(\max(self::DEFAULT_MAX_PROGRESS, $maxProgress), self::SIXTEEN_BITS_INT_MAX);
    }

    public function canUse(): bool
    {
        if (!parent::canUse()) {
            return false;
        }

        if (!$this->entity->getSettings()->isMobGriefingEnabled()) {
            return false;
        }

        return $this->entity->getWorld()->getDifficulty() >= $this->minDifficulty && !$this->isDoorOpen();
    }

    public function start(): void
    {
        parent::start();
        $this->breakProgress = 0;

        $this->entity->getWorld()->broadcastPacketToViewers($this->doorPosition, LevelEventPacket::create(
            LevelEvent::BLOCK_START_BREAK,
            (int) (self::SIXTEEN_BITS_INT_MAX / $this->maxProgress),
            $this->doorPosition
        ));
    }

    public function stop(): void
    {
        $this->entity->getWorld()->broadcastPacketToViewers(
            $this->doorPosition,
            LevelEventPacket::create(LevelEvent::BLOCK_STOP_BREAK, 0, $this->doorPosition)
        );

        parent::stop();
    }

    public function canContinueToUse(): bool
    {
        return $this->breakProgress <= $this->maxProgress
            && !$this->isDoorOpen()
            && $this->doorPosition->distanceSquared($this->entity->getPosition()) < 4.0
            && $this->entity->getWorld()->getDifficulty() >= $this->minDifficulty;
    }

    public function tick(): void
    {
        parent::tick();

        if (0 === $this->entity->getRandom()->nextBoundedInt(20)) {
            $this->entity->getWorld()->addSound($this->doorPosition->add(0.5, 0.5, 0.5), new DoorBumpSound());
            $this->entity->doAttackAnimation();
        }

        ++$this->breakProgress;
        if ($this->breakProgress >= $this->maxProgress && $this->entity->getWorld()->getDifficulty() >= $this->minDifficulty) {
            $world = $this->entity->getWorld();
            $block = $world->getBlock($this->doorPosition);

            $this->entity->getWorld()->addSound($this->doorPosition->add(0.5, 0.5, 0.5), new DoorCrashSound());
            EntityUtils::destroyBlock($world, $this->doorPosition);
            // $world->useBreakOn(vector: $this->doorPosition, createParticles: true);
        }
    }

    public function getCurrentDebugInfo(): ?string
    {
        return 'BreakProgress: '.\round(($this->breakProgress / $this->maxProgress) * 100, 1).'%';
    }
}
