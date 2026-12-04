<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\potions;

use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Living;
use pocketmine\item\ConsumableItem;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\Potion;
use pocketmine\item\VanillaItems;
use pocketmine\world\sound\BottleEmptySound;

class AwkwardPotion extends Potion implements ItemComponents, ConsumableItem
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = 'Awkward Potion', string $icon = 'awkward_potion')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->updateDescription();
    }

    public function updateDescription(): void
    {
        $this->setCustomName('§r§fAwkward Potion');
        $this->setLore([
            '§r§7Use Awkward Potions in Brewing',
            '§r§7Stands with items labeled as Brewing',
            '§r§7Ingredients to brew Potions.',
            '',
            '§r',
        ]);
    }

    public function onConsume(Living $consumer): void
    {
        $consumer->broadcastSound(new BottleEmptySound());
    }

    public function getResidue(): Item
    {
        return VanillaItems::AIR();
    }

    public static function create(): self
    {
        $item = API::getItem('frost:awkward_potion');
        if ($item instanceof self) {
            return $item;
        }

        return new self(new ItemIdentifier(373, 0));
    }
}
