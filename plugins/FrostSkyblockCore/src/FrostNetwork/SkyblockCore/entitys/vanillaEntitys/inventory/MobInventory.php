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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\inventory;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use pocketmine\inventory\SimpleInventory;
use pocketmine\item\Item;

class MobInventory extends SimpleInventory
{
    public const SLOT_MAIN_HAND = 0;
    public const SLOT_OFFHAND = 1;

    private Living $holder;

    public function __construct(Living $holder)
    {
        parent::__construct(2);
        $this->holder = $holder;
    }

    public function getHolder(): Living
    {
        return $this->holder;
    }

    public function getHeldItemIndex(): int
    {
        return self::SLOT_MAIN_HAND;
    }

    public function getMainHand(): Item
    {
        return $this->getItem(self::SLOT_MAIN_HAND);
    }

    public function getOffHand(): Item
    {
        return $this->getItem(self::SLOT_OFFHAND);
    }

    public function getItemInHand(): Item
    {
        return $this->getMainHand();
    }

    public function setItemInHand(Item $item): void
    {
        $this->setItem(self::SLOT_MAIN_HAND, $item);
    }
}
