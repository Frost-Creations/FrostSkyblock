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
use FrostNetwork\SkyblockCore\items\ability\IronPunchAbility;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class GolemSword extends FrostSwords
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::SWORD]);
        $this->initComponent('golem_sword');
        $this->addComponent(new HandEquippedComponent(true));
        $this->setItemAttribute(ItemAttributes::DAMAGE, 80);
        $this->setItemAttribute(ItemAttributes::STRENGTH, 125);
        $this->setItemAttribute(ItemAttributes::DEFENSE, 25);
        $this->setCustomName('§r§9Golem Sword');
        $this->updateDescription();
    }

    public function getDescription(): array
    {
        return [
            '§r§6§lABILITY §r§eIron Punch §l§6§eRIGHT CLICK§r',
            '§r§ePunch the ground, §fdamaging enemies in',
            '§r§fa hexagon around you for §c250 §ebase',
            '§r§eMagic Damage.',
            '§r§b§lMANA COST §r§370',
            '',
            '§r  ',
        ];
    }

    public function getItemName(): string
    {
        return '§r§9Golem Sword';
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
        return ItemRarity::RARE;
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        parent::onClickAir($player, $directionVector, $returnedItems);

        assert($player instanceof Player);

        (new IronPunchAbility())->start($player, $this);

        return ItemUseResult::SUCCESS();
    }
}
