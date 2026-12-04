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

namespace FrostNetwork\SkyblockCore\api\enchantment\encs;

use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use pocketmine\event\Event;
use pocketmine\item\enchantment\ItemFlags;

class ProtectionEnchantment extends FrostEnchantment
{
    private const DEFENSE_VALUES = [
        1 => 3,
        2 => 7,
        3 => 12,
        4 => 18,
        5 => 25,
        6 => 33,
        7 => 42,
        8 => 52,
        9 => 63,
        10 => 75,
    ];

    public function __construct(string $name, int $rarity, int $primaryItemFlags, int $secondaryItemFlags, int $maxLevel, private int $id)
    {
        parent::__construct($name, $rarity, ItemFlags::ALL, ItemFlags::NONE, $maxLevel);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCostPerLevel(): int
    {
        return 10;
    }

    public function updateItem(FrostItem $item, int $level, int $oldLevel): FrostItem
    {
        $oldDef = self::DEFENSE_VALUES[$oldLevel] ?? ($oldLevel * 7);
        $newDef = self::DEFENSE_VALUES[$level] ?? ($level * 7);

        $item->setItemAttribute(ItemAttributes::DEFANCE, $item->getItemAttributeValue(ItemAttributes::DEFANCE) + ($newDef - $oldDef));

        return $item;
    }

    public function getDescription(int $level): array
    {
        $def = self::DEFENSE_VALUES[$level] ?? ($level * 7);
        return [
            '§7Grants §a+'.$def.' §7Defense.',
        ];
    }

    public function Reaction(FrostPlayer $player, Event $event): void {}
}
