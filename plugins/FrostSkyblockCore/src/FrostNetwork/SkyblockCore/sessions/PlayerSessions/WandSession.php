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

namespace FrostNetwork\SkyblockCore\sessions\PlayerSessions;

use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\inventory\Inventory;

trait WandSession
{
    private array $wandInv = [];

    public function loadWand(): void
    {
        $this->wandInv = json_decode($this->getDatabase()->get("{$this->frostPlayer}.wand") ?? '[]', true);
    }

    public function saveWand(): void
    {
        $this->getDatabase()->set("{$this->frostPlayer}.wand", json_encode($this->wandInv));

        if (!isset($this->wandInv)) {
            return;
        }
        unset($this->wandInv);
    }

    public function getWandInv(): array
    {
        if (!isset($this->wandInv['wand'])) {
            return [];
        }

        return Utils::decodeContentsToB64($this->wandInv['wand']);
    }

    public function setWandInv(Inventory $inv): void
    {
        $value = Utils::encodeContentsToB64($inv->getContents());
        $this->wandInv['wand'] = $value;
    }

    public function setWandInvFromArray(array $contents): void
    {
        $value = Utils::encodeContentsToB64($contents);
        $this->wandInv['wand'] = $value;
    }
}
