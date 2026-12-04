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

namespace FrostNetwork\SkyblockCore\blocks\tile;

use FrostNetwork\SkyblockCore\menus\minion\minionChest;
use pocketmine\block\tile\Chest;
use pocketmine\inventory\SimpleInventory;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\player\Player;
use pocketmine\world\World;

class minionChestTile extends Chest
{
    private SimpleInventory $Inv;
    private int $slot = 7;

    public function __construct(World $world, Vector3 $pos)
    {
        parent::__construct($world, $pos);
        $this->Inv = new SimpleInventory($this->slot);
    }

    public function openInv(Player $Player): void
    {
        new minionChest($Player, $this->Inv, $this->slot);
    }

    public function getInv(): SimpleInventory
    {
        return $this->Inv;
    }

    public function getSlots(): int
    {
        return $this->slot;
    }

    public function setSlot(int $slot): void
    {
        $this->slot = $slot;
    }

    public function readSaveData(CompoundTag $nbt): void
    {
        foreach (($nbt->getListTag('chestInventory')?->getValue() ?? []) as $tag) {
            $this->Inv->addItem(Item::nbtDeserialize($tag));
        }
        $this->slot = $nbt->getInt('slot');
        parent::readSaveData($nbt);
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $inventoryTag = new ListTag([], NBT::TAG_Compound);
        foreach ($this->Inv->getContents() as $content) {
            $inventoryTag->push($content->nbtSerialize());
        }
        $nbt->setTag('chestInventory', $inventoryTag);
        $nbt->setInt('slot', $this->slot);
        parent::writeSaveData($nbt);
    }
}
