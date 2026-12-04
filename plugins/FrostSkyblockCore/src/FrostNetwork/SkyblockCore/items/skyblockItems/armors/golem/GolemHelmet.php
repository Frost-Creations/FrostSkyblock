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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem;

use customiesdevs\customies\item\component\ItemTagsComponent;
use customiesdevs\customies\item\component\WearableComponent;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorMaterial;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaArmorMaterials;

class GolemHelmet extends FrostArmor
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Golem Helmet', string $icon = 'golem_helmet')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::ARMOR, ItemEnchantmentTags::HELMET]);
        $this->initComponent($icon);
        $this->addComponent(new WearableComponent(WearableComponent::SLOT_ARMOR_HEAD));
        $this->addComponent(new ItemTagsComponent(['minecraft:is_armor', 'minecraft:helmet']));
        $this->setItemAttribute(ItemAttributes::HEALTH, 45);
        $this->setItemAttribute(ItemAttributes::DEFANCE, 45);
        $this->updateDescription();
    }

    public function getItemName(): string
    {
        return '§r§9Golem Helmet';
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
        return ItemRarity::RARE;
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public static function checkKillAbsorption(FrostPlayer $player): void
    {
        $inv = $player->getArmorInventory();
        if (
            $inv->getHelmet() instanceof self
            && $inv->getChestplate() instanceof GolemChestplate
            && $inv->getLeggings() instanceof GolemLeggings
            && $inv->getBoots() instanceof GolemBoots
        ) {
            $player->getEffects()->add(new EffectInstance(VanillaEffects::ABSORPTION(), 20 * 20, 2));
        }
    }

    public function getDescription(): array
    {
        return [
            '§r§6§lFull Set Bonus §r§eAbsorption§6',
            '§r§eGrants §fAbsorption III §efor §a20s §eafter',
            '§r§ekilling an enemy.',
            '§r',
            '§r  ',
        ];
    }
}
