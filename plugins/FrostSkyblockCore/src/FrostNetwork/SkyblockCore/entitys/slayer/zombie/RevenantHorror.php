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

namespace FrostNetwork\SkyblockCore\entitys\slayer\zombie;

use FrostNetwork\SkyblockCore\entitys\slayer\zombie\goals\LifeDrainGoal;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\goals\PestilenceAuraGoal;
use pocketmine\item\VanillaItems;

class RevenantHorror extends SlayerZombieEntity
{
    public function getName(): string
    {
        $roman = match ($this->slayerTier) {
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            default => 'I',
        };

        return "Revenant Horror {$roman}";
    }

    public function configureBoss(int $tier, float $maxHp, float $damage, ?string $ownerUuid): void
    {
        $this->setSlayerTier($tier);
        $this->setOwnerUuid($ownerUuid);

        $this->setMaxHealth((int) $maxHp);
        $this->setHealth($maxHp);
        $this->setAttackDamage($damage);

        // Armor & weapon visuals matching official Revenant Horror


        $this->getArmorInventory()->setChestplate(VanillaItems::DIAMOND_CHESTPLATE());
        $this->getArmorInventory()->setLeggings(VanillaItems::CHAINMAIL_LEGGINGS());
        $this->getArmorInventory()->setBoots(VanillaItems::DIAMOND_BOOTS());
        $this->getInventory()->setItemInHand(VanillaItems::DIAMOND_SWORD());

        if ($tier >= 1) {
            $drainAmt = (1 === $tier) ? 5.0 : (15.0 * $tier);
            $this->goalSelector->addGoal(3, new LifeDrainGoal($this, $drainAmt, 0.5));
        }

        if ($tier >= 3) {
            $this->goalSelector->addGoal(4, new PestilenceAuraGoal($this, 25.0 * $tier, 5.0));
        }
    }
}
