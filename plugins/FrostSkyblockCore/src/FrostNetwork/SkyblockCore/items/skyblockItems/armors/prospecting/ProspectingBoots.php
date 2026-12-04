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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\armors\prospecting;

use customiesdevs\customies\item\component\ItemTagsComponent;
use customiesdevs\customies\item\component\WearableComponent;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorMaterial;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

class ProspectingBoots extends FrostArmor
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Prospecting Boots', string $icon = 'prospecting_armor_boots')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::ARMOR, ItemEnchantmentTags::BOOTS]);
        $this->initComponent($icon);
        $this->addComponent(new WearableComponent(WearableComponent::SLOT_ARMOR_FEET));
        $this->addComponent(new ItemTagsComponent(['minecraft:is_armor', 'minecraft:boots']));
        $this->setItemAttribute(ItemAttributes::DEFANCE, 15);
        $this->setItemAttribute(ItemAttributes::MININGSPEED, 15);
        $this->updateDescription();
    }

    public function getItemName(): string
    {
        return '§r§aProspecting Boots';
    }

    public function getArmorSlot(): int
    {
        return ArmorInventory::SLOT_FEET;
    }

    public function getMaterial(): ArmorMaterial
    {
        return VanillaArmorMaterials::IRON();
    }

    public function getRarity(): string
    {
        return ItemRarity::UNCOMMON;
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function onArmorHeld(FrostPlayer $player): void
    {
        parent::onArmorHeld($player);
        ProspectingHelmet::checkSetBonus($player);
    }

    public function onArmorUnHeld(FrostPlayer $player): void
    {
        parent::onArmorUnHeld($player);
        ProspectingHelmet::checkSetBonus($player);
    }

    public function getDescription(): array
    {
        return [
            '§r§6§lFull Set Bonus §r§eBeginner\'s Boost§6',
            '§r§eGrants §a+40 §eMining Speed.',
            '§r',
            '§r  ',
        ];
    }
}
