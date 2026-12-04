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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\sack;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\menus\items\sack\MiningSack as MiningSackMenu;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\player\Player;

class BeginnerSack extends MiningSack
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name);
        $this->initComponent('mining_sack');
        $this->addGlow();
        $this->setCustomName('§r§7Beginner Mining Sack');
        $this->updateDescription();

        if (null === $this->getNamedTag()->getCompoundTag('storage_items')) {
            $compoundTag = new CompoundTag();
            foreach ($this->getItems() as $v) {
                $compoundTag->setInt($v->getVanillaName(), 0);
            }
            $this->getNamedTag()->setTag('storage_items', $compoundTag);
        }
    }

    public function getDescription(): array
    {
        $string = wordwrap(implode('§r§7, §a', array_map(fn (Item $i) => $i->getName(), $this->getItems())), 60);

        return [
            '§r§7Item pickups go directly into',
            '§r§7your sacks.',
            '§r',
            '§r§7Items: §a'.$string,
            '',
            '§r§7Capacity: §e'.number_format($this->getSize()).' per item',
            '§r§8Sacks sum their capacity.',
            '',
            '',
        ];
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

    public function getSize(): int
    {
        return 640;
    }

    public function onClickAir(FrostPlayer|Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        new MiningSackMenu($player, $this);

        return ItemUseResult::SUCCESS();
    }

    public function getItems(): array
    {
        return [
            VanillaItems::COAL(),
            VanillaBlocks::COBBLESTONE()->asItem(),
            VanillaItems::DIAMOND(),
            VanillaItems::EMERALD(),
            VanillaItems::FLINT(),
            VanillaItems::GOLD_INGOT(),
            VanillaBlocks::GRAVEL()->asItem(),
            VanillaItems::IRON_INGOT(),
            VanillaItems::LAPIS_LAZULI(),
            VanillaItems::REDSTONE_DUST(),
            VanillaBlocks::OBSIDIAN()->asItem(),
            VanillaBlocks::STONE()->asItem(),
        ];
    }
}
