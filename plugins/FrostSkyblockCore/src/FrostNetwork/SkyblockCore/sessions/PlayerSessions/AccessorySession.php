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

use FrostNetwork\SkyblockCore\items\accessorys\accessoryItem;
use FrostNetwork\SkyblockCore\utils\Utils;

trait AccessorySession
{
    private array $accessories = [];

    public function loadAccessories(): void
    {
        $this->accessories = json_decode($this->getDatabase()->get("{$this->frostPlayer}.{$this->profileID}.accessories") ?? '[]', true);
    }

    /**
     * @throws \JsonException
     */
    public function saveAccessories(): void
    {
        $this->getDatabase()->set("{$this->frostPlayer}.{$this->profileID}.accessories", json_encode($this->accessories));
    }

    public function getAccessories(): array
    {
        return $this->accessories['accessories'] ?? [];
    }

    public function addAccessory(array $items): void
    {
        $this->accessories['accessories'] = $items;
    }

    public function hasAccessory(accessoryItem $item): bool
    {
        $accessories = $this->getAccessories();
        foreach ($accessories as $accessoryItem) {
            $accessory = Utils::decodeSingleItemFromB64($accessoryItem);
            if ($accessory->getVanillaName() === $item->getVanillaName() && $accessory->getTypeId() === $item->getTypeId()) {
                return true;
            }
        }

        return false;
    }

    public function setAccessoriesSlots(int $slots): void
    {
        $this->accessories['slots'] = $slots;
    }

    public function getAccessoriesSlots(): int
    {
        return $this->accessories['slots'] ?? 0;
    }
}
