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

use customiesdevs\customies\item\component\DiggerComponent;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\items\FrostItem;
use pocketmine\block\BlockToolType;

abstract class FrostSwords extends FrostItem implements ItemComponents
{
    use ItemComponentsTrait;

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function getBlockToolType(): int
    {
        return BlockToolType::SWORD;
    }

    protected function setupSwordDigger(): void
    {
        $destroySpeeds = [];
        foreach (
            [
                'minecraft:web',
                'minecraft:bamboo',
                'minecraft:melon_block',
                'minecraft:pumpkin',
                'minecraft:cocoa',
                'minecraft:lit_pumpkin',
                'minecraft:leaves',
                'minecraft:vine',
                'minecraft:hay_block',
            ] as $block) {
            $destroySpeeds[] = [
                'block' => ['name' => $block, 'states' => [], 'tags' => ''],
                'speed' => match ($block) {
                    'minecraft:web' => 15,
                    'minecraft:bamboo' => 35,
                    default => 1
                }
            ];
        }
        $this->addComponent(new DiggerComponent(true, $destroySpeeds));
    }
}
