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

namespace FrostNetwork\SkyblockCore\items\weapons;

use customiesdevs\customies\item\component\HandEquippedComponent;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\math\AxisAlignedBB;
use pocketmine\world\World;

class FancySword extends FrostSwords
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::SWORD]);
        $this->initComponent('fancy_sword');
        $this->addComponent(new HandEquippedComponent(true));
        $this->setItemAttribute(ItemAttributes::DAMAGE, 20);
        $this->setCustomName('§r§rFancy Sword');
        $this->updateDescription();
    }

    public function getDescription(): array
    {
        return [
            '§r§6Ability: Bejeweled Blade',
            '§r§7Deals §r§a+150 §r§7damage to mobs on',
            '§r§bMining Island§r§7.',
            '',
            '  '];
    }

    public function getItemName(): string
    {
        return '§r§rFancy Sword';
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

    public function getExtraDamage(Living $entity): int
    {
        $mineRegion = new AxisAlignedBB(244.00, (float) World::Y_MIN, -22.00, 476.00, (float) World::Y_MAX, 276.00);
        $damage = (int) ($this->getItemAttributeValue(ItemAttributes::DAMAGE) * 1.5);

        if (API::isHubServer() && $mineRegion->isVectorInXZ($entity->getPosition())) {
            return $damage;
        }

        return 0;
    }
}
