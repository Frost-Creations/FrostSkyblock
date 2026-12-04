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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\armors\perfect;

use customiesdevs\customies\item\component\ItemTagsComponent;
use customiesdevs\customies\item\component\WearableComponent;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorMaterial;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

class PerfectLeggings extends FrostArmor
{
    private int $tier;

    public function __construct(ItemIdentifier $identifier, string $name = 'Perfect Leggings', int $tier = 1, string $icon = 'diamond_leggings')
    {
        $this->tier = max(1, min(13, $tier));
        parent::__construct($identifier, $name, [ItemEnchantmentTags::ARMOR, ItemEnchantmentTags::LEGGINGS]);
        $this->initComponent($icon);
        $this->addComponent(new WearableComponent(WearableComponent::SLOT_ARMOR_LEGS));
        $this->addComponent(new ItemTagsComponent(['minecraft:is_armor', 'minecraft:leggings']));

        // Tier I starts at 140 Defense, +20 per tier
        $defense = 140 + (($this->tier - 1) * 20);
        $this->setItemAttribute(ItemAttributes::DEFANCE, $defense);
        $this->setCustomName($this->getItemName());
        $this->updateDescription();
    }

    public function getTier(): int
    {
        return $this->tier;
    }

    public function getItemName(): string
    {
        $roman = Utils::roman($this->tier);
        $color = match (true) {
            $this->tier >= 8 => '§r§6',
            $this->tier >= 4 => '§r§5',
            default => '§r§9',
        };
        return "{$color}Perfect Leggings - Tier {$roman}";
    }

    public function getArmorSlot(): int
    {
        return ArmorInventory::SLOT_LEGS;
    }

    public function getMaterial(): ArmorMaterial
    {
        return VanillaArmorMaterials::DIAMOND();
    }

    public function getRarity(): string
    {
        return match (true) {
            $this->tier >= 8 => ItemRarity::LEGENDERY,
            $this->tier >= 4 => ItemRarity::EPIC,
            default => ItemRarity::RARE,
        };
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function getDescription(): array
    {
        $glyph = match (true) {
            $this->tier >= 8 => '',
            $this->tier >= 4 => '',
            default => '',
        };

        return [
            "§r{$glyph}  ",
        ];
    }
}
