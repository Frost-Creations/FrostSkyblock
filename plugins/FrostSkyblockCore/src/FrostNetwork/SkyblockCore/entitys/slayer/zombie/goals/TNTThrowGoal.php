<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\entitys\slayer\zombie\goals;

use FrostNetwork\SkyblockCore\entitys\slayer\zombie\SlayerZombieEntity;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\Goal;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\entity\Location;
use pocketmine\entity\object\PrimedTNT;
use pocketmine\math\Vector3;

class TNTThrowGoal extends Goal
{
    private int $ticks = 0;

    public function __construct(
        private readonly SlayerZombieEntity $boss
    ) {}

    public function canUse(): bool
    {
        return $this->boss->isAlive();
    }

    public function tick(): void
    {
        ++$this->ticks;

        // Enhanced stage: throw twice as fast under 1/3 HP (40 ticks base, 20 ticks under 1/3 HP)
        $threshold = ($this->boss->getHealth() <= ($this->boss->getMaxHealth() / 3)) ? 20 : 40;

        if (0 !== $this->ticks % $threshold) {
            return;
        }

        $target = $this->boss->getTargetEntity();
        if (!$target instanceof FrostPlayer || !$target->isAlive() || $target->isCreative()) {
            return;
        }

        $pos = $this->boss->getPosition()->add(0, 1.5, 0);

        // Spawn visual PrimedTNT entity and set owner/fuse properly
        $location = Location::fromObject($pos, $this->boss->getWorld());
        $tnt = new PrimedTNT($location, null);
        $tnt->setFuse(30); // 1.5 seconds fuse
        $tnt->setOwningEntity($this->boss);

        $targetPos = $target->getPosition();
        $dx = $targetPos->x - $pos->x;
        $dz = $targetPos->z - $pos->z;
        $dist = sqrt($dx * $dx + $dz * $dz);

        $motionX = ($dx / max(1.0, $dist)) * 0.7;
        $motionZ = ($dz / max(1.0, $dist)) * 0.7;
        $motionY = 0.5 + ($targetPos->y - $pos->y) * 0.03;

        $tnt->setMotion(new Vector3($motionX, $motionY, $motionZ));
        $tnt->spawnToAll();
    }
}
