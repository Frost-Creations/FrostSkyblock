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

namespace FrostNetwork\SkyblockCore\tasks;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\scheduler\Task;

class StatsRegenTask extends Task
{
    private FrostPlayer $player;

    public function __construct(FrostPlayer $player)
    {
        $this->player = $player;
    }

    public function onRun(): void
    {
        $this->regenerateHealth($this->player);
        $this->regenerateIntelligence($this->player);
    }

    private function regenerateHealth(FrostPlayer $player): void
    {
        $maxHealth = $player->getSession()->getMaxHealth();
        $currentHealth = $player->getSession()->getHealth();

        if ($currentHealth > $maxHealth) {
            $player->getSession()->setHealth($maxHealth);
        }

        if ($currentHealth < $maxHealth) {
            $gainedHealth = (($maxHealth * 0.01) + 1.5) * 1;
            $player->getSession()->setHealth(min($currentHealth + $gainedHealth, $maxHealth));
        }
    }

    private function regenerateIntelligence(FrostPlayer $player): void
    {
        $maxIntelligence = $player->getSession()->getMaxIntelligence();
        $currentIntelligence = $player->getSession()->getIntelligence();

        if ($currentIntelligence > $maxIntelligence) {
            $player->getSession()->setIntelligence($maxIntelligence);
        }

        if ($currentIntelligence < $maxIntelligence) {
            $regenIntelligence = $maxIntelligence * 0.04;
            $player->getSession()->setIntelligence(min($currentIntelligence + $regenIntelligence, $maxIntelligence));
        }
    }
}
