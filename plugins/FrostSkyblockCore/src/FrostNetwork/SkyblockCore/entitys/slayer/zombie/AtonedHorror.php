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

namespace FrostNetwork\SkyblockCore\entitys\slayer\zombie;

use FrostNetwork\SkyblockCore\entitys\slayer\zombie\goals\LifeDrainGoal;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\goals\PestilenceAuraGoal;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\goals\TNTThrowGoal;
use pocketmine\item\VanillaItems;

class AtonedHorror extends SlayerZombieEntity
{
    public function getName(): string
    {
        return 'Atoned Horror V';
    }

    public function configureBoss(float $maxHp = 10000000.0, float $damage = 2400.0, ?string $ownerUuid = null): void
    {
        $this->setSlayerTier(5);
        $this->setOwnerUuid($ownerUuid);

        $this->setMaxHealth((int) $maxHp);
        $this->setHealth($maxHp);
        $this->setAttackDamage($damage);

        // Armor & weapon visuals matching official Atoned Horror
        $this->getArmorInventory()->setChestplate(VanillaItems::DIAMOND_CHESTPLATE());
        $this->getArmorInventory()->setLeggings(VanillaItems::CHAINMAIL_LEGGINGS());
        $this->getArmorInventory()->setBoots(VanillaItems::DIAMOND_BOOTS());
        $this->getInventory()->setItemInHand(VanillaItems::NETHERITE_SWORD());

        $this->goalSelector->addGoal(3, new LifeDrainGoal($this, 100.0, 0.5));
        $this->goalSelector->addGoal(4, new PestilenceAuraGoal($this, 150.0, 6.0));
        $this->goalSelector->addGoal(5, new TNTThrowGoal($this));
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        // Redemption: Natural passive regeneration of 10,000 HP per second (every 20 ticks)
        if (0 === $this->ticksLived % 20 && $this->isAlive()) {
            $this->setHealth(min($this->getMaxHealth(), $this->getHealth() + 10000.0));
        }

        return $hasUpdate;
    }
}
