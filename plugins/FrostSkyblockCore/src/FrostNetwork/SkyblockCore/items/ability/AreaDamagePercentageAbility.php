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

namespace FrostNetwork\SkyblockCore\items\ability;

use FrostNetwork\SkyblockCore\entitys\objects\HealthEntity;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Monster;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\item\Item;

class AreaDamagePercentageAbility extends ItemAbility
{
    /**
     * @param float $percentage range 0-inf
     */
    public function __construct(private int $range, private float $percentage, private playerAttackEntity $event, string $abilityName, int $manaCost, int $cooldown)
    {
        parent::__construct($abilityName, $manaCost, $cooldown);
    }

    protected function execute(FrostPlayer $player, Item $item): bool
    {
        $e = $this->event->getEntity();

        $found = false;
        foreach ($e->getWorld()->getNearbyEntities($e->getBoundingBox()->expandedCopy($this->range, $this->range, $this->range)) as $v) {
            if ($v instanceof Monster && !$v instanceof HealthEntity && $v->getId() !== $e->getId() && $v->isAlive()) {
                $event = (new playerAttackEntity($player, $v, $this->event->getFinalDamage() * ($this->percentage * 0.1)));
                $event->setCause($this);
                $event->call();
                $found = true;
            }
        }

        return $found;
    }
}
