<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

use pocketmine\item\VanillaItems;

class MinibossEntity extends SlayerZombieEntity
{
    public const SYCOPHANT = 'Revenant Sycophant';
    public const CHAMPION = 'Revenant Champion';
    public const DEFORMED = 'Deformed Revenant';
    public const ATONED_CHAMPION = 'Atoned Champion';
    public const ATONED_REVENANT = 'Atoned Revenant';

    private string $minibossType = self::SYCOPHANT;

    public function getName(): string
    {
        return $this->minibossType;
    }

    public function configureMiniboss(string $type, ?string $ownerUuid): void
    {
        $this->minibossType = $type;
        $this->setOwnerUuid($ownerUuid);

        switch ($type) {
            case self::SYCOPHANT:
                $this->level = 114;
                $hp = 50000.0;
                $damage = 400.0;

                break;

            case self::CHAMPION:
                $this->level = 179;
                $hp = 250000.0;
                $damage = 800.0;

                break;

            case self::DEFORMED:
                $this->level = 217;
                $hp = 500000.0;
                $damage = 1200.0;

                break;

            case self::ATONED_CHAMPION:
                $this->level = 271;
                $hp = 1000000.0;
                $damage = 2400.0;

                break;

            case self::ATONED_REVENANT:
            default:
                $this->level = 329;
                $hp = 2500000.0;
                $damage = 3600.0;

                break;
        }

        $this->setMaxHealth((int) $hp);
        $this->setHealth($hp);
        $this->setAttackDamage($damage);

        $this->getInventory()->setItemInHand(VanillaItems::IRON_SWORD());
    }
}
