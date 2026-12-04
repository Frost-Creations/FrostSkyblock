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
use FrostNetwork\SkyblockCore\items\ability\RogueAbility;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class RogueSword extends FrostSwords
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::SWORD]);
        $this->initComponent('rogue_sword');
        $this->addComponent(new HandEquippedComponent(true));
        $this->setItemAttribute(ItemAttributes::DAMAGE, 20);
        $this->updateDescription();
    }

    public function getDescription(): array
    {
        return ['§r§7Fastest man on skyblock, until',
            '§r§7they added a speed cap.',
            '§r',
            '§r§6§lABILITY §r§eGalaxy Flash§l§6',
            '§r§eGain §f+100 Movement Speed §efor',
            '§r§a30 §eseconds',
            '§r§b§lMANA COST §r§350',
            '',
            '   '];
    }

    public function getItemName(): string
    {
        return 'Rouge Sword';
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        parent::onClickAir($player, $directionVector, $returnedItems);

        assert($player instanceof Player);

        (new RogueAbility(100, '§bRogue Sword', 50, 30, $player))->start($player, $this);

        return ItemUseResult::SUCCESS();
    }

    public function isCoopSoulBond(): bool
    {
        return true;
    }
}
