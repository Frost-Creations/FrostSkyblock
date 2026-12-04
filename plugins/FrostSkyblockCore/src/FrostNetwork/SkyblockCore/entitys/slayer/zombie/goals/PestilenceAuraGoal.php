<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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
use pocketmine\color\Color;
use pocketmine\world\particle\DustParticle;

class PestilenceAuraGoal extends Goal
{
    private int $ticks = 0;

    public function __construct(
        private readonly SlayerZombieEntity $boss,
        private readonly float $damagePerSecond = 25.0,
        private readonly float $radius = 5.0
    ) {}

    public function canUse(): bool
    {
        return $this->boss->isAlive();
    }

    public function tick(): void
    {
        ++$this->ticks;
        if (0 !== $this->ticks % 20) {
            return;
        }

        $world = $this->boss->getWorld();
        $bb = $this->boss->getBoundingBox()->expandedCopy($this->radius, $this->radius, $this->radius);

        foreach ($world->getNearbyEntities($bb, $this->boss) as $entity) {
            if ($entity instanceof FrostPlayer && $entity->isAlive() && !$entity->isCreative()) {
                $defense = $entity->getSession()->getDefense();
                $reduceDamage = $defense / ($defense + 100);
                $finalDamage = max(1, (int) ($this->damagePerSecond * (1 - $reduceDamage)));

                $entity->damagePlayer($finalDamage);

                // Dark purple pestilence particle effect
                for ($i = 0; $i < 5; ++$i) {
                    $world->addParticle(
                        $entity->getPosition()->add(mt_rand(-10, 10) / 10, mt_rand(0, 20) / 10, mt_rand(-10, 10) / 10),
                        new DustParticle(new Color(80, 0, 80))
                    );
                }
            }
        }
    }
}
