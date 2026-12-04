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

class ProspectingHelmet extends FrostArmor
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Prospecting Helmet', string $icon = 'prospecting_armor_helmet')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::ARMOR, ItemEnchantmentTags::HELMET]);
        $this->initComponent($icon);
        $this->addComponent(new WearableComponent(WearableComponent::SLOT_ARMOR_HEAD));
        $this->addComponent(new ItemTagsComponent(['minecraft:is_armor', 'minecraft:helmet']));
        $this->setItemAttribute(ItemAttributes::DEFANCE, 15);
        $this->setItemAttribute(ItemAttributes::MININGSPEED, 15);
        $this->updateDescription();
    }

    public function getItemName(): string
    {
        return '§r§aProspecting Helmet';
    }

    public function getArmorSlot(): int
    {
        return ArmorInventory::SLOT_HEAD;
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
        self::checkSetBonus($player);
    }

    public function onArmorUnHeld(FrostPlayer $player): void
    {
        parent::onArmorUnHeld($player);
        self::checkSetBonus($player);
    }

    public static function checkSetBonus(FrostPlayer $player): void
    {
        $inv = $player->getArmorInventory();
        $hasFullSet = $inv->getHelmet() instanceof self
            && $inv->getChestplate() instanceof ProspectingChestplate
            && $inv->getLeggings() instanceof ProspectingLeggings
            && $inv->getBoots() instanceof ProspectingBoots;

        $session = $player->getSession();
        $bonusKey = 'prospecting_set_bonus';
        $hasBonus = $session->getSettings($bonusKey) ?? false;

        if ($hasFullSet && !$hasBonus) {
            $session->setSettings($bonusKey, true);
            $session->setMiningSpeed($session->getMiningSpeed() + 40);
        } elseif (!$hasFullSet && $hasBonus) {
            $session->setSettings($bonusKey, false);
            $session->setMiningSpeed($session->getMiningSpeed() - 40);
        }
    }

    public function getDescription(): array
    {
        return [
            '§r§6§lFull Set Bonus §r§eBeginner\'s Boost§6',
            '§r§eGrants §a+40 §eMining Speed.',
            '§r',
            '§r  ',
        ];
    }
}
