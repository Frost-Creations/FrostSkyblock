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
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\color\Color;
use pocketmine\world\particle\DustParticle;

class LifeDrainGoal extends Goal
{
    private int $ticks = 0;

    public function __construct(
        private readonly SlayerZombieEntity $boss,
        private readonly float $drainAmount = 15.0,
        private readonly float $healRatio = 0.5
    ) {}

    public function canUse(): bool
    {
        return $this->boss->isAlive();
    }

    public function tick(): void
    {
        ++$this->ticks;
        if (0 !== $this->ticks % 30) { // Every 1.5 seconds
            return;
        }

        $target = $this->boss->getTargetEntity();
        if (!$target instanceof FrostPlayer || !$target->isAlive() || $target->isCreative()) {
            foreach ($this->boss->getWorld()->getNearbyEntities($this->boss->getBoundingBox()->expandedCopy(8, 8, 8), $this->boss) as $nearby) {
                if ($nearby instanceof FrostPlayer && $nearby->isAlive() && !$nearby->isCreative()) {
                    $target = $nearby;

                    break;
                }
            }
        }

        if (!$target instanceof FrostPlayer || !$target->isAlive() || $target->isCreative()) {
            return;
        }

        if ($this->boss->getPosition()->distanceSquared($target->getPosition()) <= 64.0) { // 8 blocks
            $defense = $target->getSession()->getDefense();
            $reduceDamage = $defense / ($defense + 100);
            $finalDamage = max(1, (int) ($this->drainAmount * (1 - $reduceDamage)));

            $target->damagePlayer($finalDamage);
            Utils::playSound($target, 'mob.wither.shoot', 0.8, 1.2);

            $heal = $this->drainAmount * $this->healRatio;
            $this->boss->setHealth(min($this->boss->getMaxHealth(), $this->boss->getHealth() + $heal));

            // Red particle effect at player
            $world = $this->boss->getWorld();
            for ($i = 0; $i < 4; ++$i) {
                $world->addParticle($target->getPosition()->add(mt_rand(-5, 5) / 10, mt_rand(0, 15) / 10, mt_rand(-5, 5) / 10), new DustParticle(new Color(255, 0, 0)));
            }
        }
    }
}
