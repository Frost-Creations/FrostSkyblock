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

namespace FrostNetwork\SkyblockCore\items\minionItems;

use customiesdevs\customies\item\component\DiggerComponent;
use customiesdevs\customies\item\component\HandEquippedComponent;
use pocketmine\block\BlockToolType;
use pocketmine\item\ItemIdentifier;

class FlintShovel extends MinionItems
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->addComponent(new HandEquippedComponent(true));

        $destroySpeeds = [];
        foreach (
            [
                'minecraft:concretePowder',
                'minecraft:mycelium',
                'minecraft:podzol',
                'minecraft:snow',
                'minecraft:clay',
            ] as $block) {
            $destroySpeeds[] = [
                'block' => ['name' => $block, 'states' => [], 'tags' => ''],
                'speed' => 12
            ];
        }
        $destroySpeeds[] = [
            'block' => ['name' => '', 'states' => [], 'tags' => "query.any_tag('dirt', 'sand', 'gravel', 'grass', 'snow', 'dirt')"],
            'speed' => 12
        ];
        $this->addComponent(new DiggerComponent(true, $destroySpeeds));

        $this->addGlow();
        $this->setCustomName('§rFlint Shovel');
        $this->setLore([
            '',
            '§r§7Grants a §a100 §7chance of receiving',
            "§r§7flint from gravel.\n",
            '§r§7This item can be also used as a',
            '§r§7minion upgrade to allow gravel',
            '§r§7minions to always receive flint.',
            '',
            '§r',
        ]);
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function getBlockToolType(): int
    {
        return BlockToolType::SHOVEL;
    }

    protected function getBaseMiningEfficiency(): float
    {
        return 12;
    }
}
