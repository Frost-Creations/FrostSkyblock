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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\MobCategory;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\PathfinderMob;

abstract class Monster extends PathfinderMob implements Enemy
{
    // TODO!

    public function getMobCategory(): MobCategory
    {
        return MobCategory::MONSTER();
    }

    public function shouldDespawnInPeaceful(): bool
    {
        return true;
    }

    public function getXpDropAmount(): int
    {
        if ($this->hasBeenDamagedByPlayer()) {
            return 5;
        }

        return 0;
    }

    public function isSunSensitive(): bool
    {
        return false;
    }

    public function tickAi(): void
    {
        parent::tickAi();

        if (!$this->isOnFire() && $this->isSunSensitive()) {
            $world = $this->getWorld();
            $pos = $this->getEyePos();
            if ($world->getSkyLightReduction() <= 3
                && 15 === $world->getPotentialBlockSkyLightAt((int) \floor($pos->x), (int) \floor($pos->y), (int) \floor($pos->z))
                && !$this->isInWater() // TODO: Powder snow also prevents this
            ) {
                $helmet = $this->getArmorInventory()->getHelmet();
                if ($helmet->isNull()) {
                    $this->setOnFire(8);
                }/* elseif ($helmet instanceof Durable) {
                    //TODO: Not sure if these are the right values
                    $helmet->applyDamage(mt_rand(0, 2));
                    if ($helmet->isBroken()) {
                        $helmet = VanillaItems::AIR();
                    }
                    $this->getArmorInventory()->setHelmet($helmet);
                }*/
            }
        }
    }
}
