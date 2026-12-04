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

namespace FrostNetwork\SkyblockCore\items\vanillaItems\Armors;

use customiesdevs\customies\item\component\ItemTagsComponent;
use customiesdevs\customies\item\component\WearableComponent;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorMaterial;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;

class Leggings extends FrostArmor
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost', private ?ArmorMaterial $matarial = null, private int $defance = 0, private string $rarity = 'Common')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::ARMOR, ItemEnchantmentTags::LEGGINGS]);
        $this->initComponent($icon);
        $this->addComponent(new WearableComponent(WearableComponent::SLOT_ARMOR_LEGS));
        $this->addComponent(new ItemTagsComponent(['minecraft:is_armor', 'minecraft:leggings']));
        $this->setItemAttribute(ItemAttributes::DEFANCE, $defance);
        $this->updateDescription();
    }

    public function getItemName(): string
    {
        return $this->getVanillaName();
    }

    public function getArmorSlot(): int
    {
        return ArmorInventory::SLOT_LEGS;
    }

    public function getMaterial(): ArmorMaterial
    {
        return $this->matarial;
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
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
        return [
            "{$this->rarity} ",
        ];
    }
}
