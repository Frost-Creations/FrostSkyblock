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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\sack;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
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

class LargeEnchantedSack extends MiningSack
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name);
        $this->initComponent('ench_mining_sack');
        $this->addGlow();
        $this->setCustomName('§r§dLarge Enchanted Mining Sack');
        $this->updateDescription();

        if (null === $this->getNamedTag()->getCompoundTag('storage_items')) {
            $compoundTag = new CompoundTag();
            foreach ($this->getItems() as $v) {
                $compoundTag->setInt($v->getVanillaName(), 0);
            }
            $this->getNamedTag()->setTag('storage_items', $compoundTag);
        }
    }

    public function getRarity(): string
    {
        return ItemRarity::UNCOMMON;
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
            '',
        ];
    }

    public function getSize(): int
    {
        return 20160;
    }

    public function onClickAir(FrostPlayer|Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        new MiningSackMenu($player, $this);

        return ItemUseResult::SUCCESS();
    }

    public function getItems(): array
    {
        return [
            EnchantedItem::get(VanillaItems::COAL()),
            EnchantedItem::get(VanillaBlocks::COBBLESTONE()->asItem()),
            EnchantedItem::get(VanillaItems::DIAMOND()),
            EnchantedItem::get(VanillaItems::EMERALD()),
            EnchantedItem::get(VanillaItems::FLINT()),
            EnchantedItem::get(VanillaItems::GOLD_INGOT()),
            EnchantedItem::get(VanillaBlocks::GRAVEL()->asItem()),
            EnchantedItem::get(VanillaItems::IRON_INGOT()),
            EnchantedItem::get(VanillaItems::LAPIS_LAZULI()),
            EnchantedItem::get(VanillaItems::REDSTONE_DUST()),
            EnchantedItem::get(VanillaBlocks::OBSIDIAN()->asItem()),
        ];
    }
}
