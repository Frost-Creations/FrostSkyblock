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
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\ability\AreaDamagePercentageAbility;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;

class CleaverSword extends FrostSwords
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::SWORD]);
        $this->initComponent('cleaver_sword');
        $this->addComponent(new HandEquippedComponent(true));
        $this->setItemAttribute(ItemAttributes::DAMAGE, 40);
        $this->setItemAttribute(ItemAttributes::STRENGTH, 10);
        $this->setCustomName('§r§aCleaver Sword');
        $this->updateDescription();
    }

    public function getDescription(): array
    {
        return ['§r§7Swing your sword to',
            '§r§7obliterate nearby enemies',
            '§r',
            '§r§6§lABILITY: §r§6Cleave',
            '§r§eWhen hitting an entity, monsters',
            '§r§ein a §a3§e block range will be hit for',
            '§r§ea portion of that damage.',
            '',
            '  '];
    }

    public function getItemName(): string
    {
        return '§r§aCleaver Sword';
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function getRarity(): string
    {
        return ItemRarity::UNCOMMON;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function onAttack(FrostPlayer $player, playerAttackEntity $event): void
    {
        parent::onAttack($player, $event);

        if (null === $event->getCause()) {
            (new AreaDamagePercentageAbility(3, 1.45, $event, '§eCleave', 0, 0))->start($player, $this);
        }
    }
}
