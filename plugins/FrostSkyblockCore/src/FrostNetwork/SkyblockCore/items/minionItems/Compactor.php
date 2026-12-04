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

namespace FrostNetwork\SkyblockCore\items\minionItems;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;

class Compactor extends MinionItems
{
    private static array $blockForms = [
        ItemTypeIds::WHEAT => [9, 'hay_bale'],
        ItemTypeIds::MELON => [9, 'melon_block'],
        ItemTypeIds::SLIMEBALL => [9, 'slime_block'],
        ItemTypeIds::COAL => [9, 'coal_block'],
        ItemTypeIds::IRON_INGOT => [9, 'iron_block'],
        ItemTypeIds::GOLD_INGOT => [9, 'gold_block'],
        ItemTypeIds::DIAMOND => [9, 'diamond_block'],
        ItemTypeIds::LAPIS_LAZULI => [9, 'lapis_lazuli_block'],
        ItemTypeIds::REDSTONE_DUST => [9, 'redstone_block'],
        ItemTypeIds::EMERALD => [9, 'emerald_block'],
        ItemTypeIds::CLAY => [4, 'clay_block'],
        ItemTypeIds::GLOWSTONE_DUST => [4, 'glowstone'],
        ItemTypeIds::SNOWBALL => [4, 'snow_block'],
    ];

    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->addGlow();
        $this->setCustomName('§r§aCompactor');
        $this->setLore([
            '',
            '§r§7This item can be used as a',
            '§r§7minion upgrade. This will',
            '§r§7automatically turn materials',
            '§r§7that a minion produces into',
            '§r§7their block form.',
            '',
            '§r',
        ]);
    }

    /**
     * @return null|array : countNeeded, int: ItemID>
     */
    public static function getBlockItemByItem(Item $item): ?array
    {
        return self::$blockForms[$item->getTypeId()] ?? null;
    }
}
