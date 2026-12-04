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

namespace FrostNetwork\SkyblockCore\blocks;

use customiesdevs\customies\block\component\BlockComponents;
use customiesdevs\customies\block\component\BlockComponentsTrait;
use customiesdevs\customies\block\component\TransformationComponent;
use customiesdevs\customies\block\permutations\BlockPermutation;
use customiesdevs\customies\block\permutations\BlockPermutations;
use customiesdevs\customies\block\permutations\BlockPermutationsTrait;
use customiesdevs\customies\block\states\BlockState;
use pocketmine\block\Block;
use pocketmine\block\Opaque;
use pocketmine\block\utils\HorizontalFacing;
use pocketmine\block\utils\HorizontalFacingTrait;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\data\bedrock\block\convert\BlockStateWriter;
use pocketmine\item\Item;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\BlockTransaction;

#[\AllowDynamicProperties] class frostFurnace extends Opaque implements BlockPermutations, BlockComponents, HorizontalFacing
{
    use BlockComponentsTrait;
    use BlockPermutationsTrait;
    use HorizontalFacingTrait;

    protected function initCustomiesStates(): void
    {
        if (!$this->hasState('customies:rotation')) {
            $this->addState(new BlockState('customies:rotation', [2, 3, 4, 5]));
            $this->addPermutations([
                new BlockPermutation("q.block_state('customies:rotation') == 2",
                    new TransformationComponent(new Vector3(0, 180, 0))),
                new BlockPermutation("q.block_state('customies:rotation') == 3",
                    new TransformationComponent(new Vector3(0, 0, 0))),
                new BlockPermutation("q.block_state('customies:rotation') == 4",
                    new TransformationComponent(new Vector3(0, 270, 0))),
                new BlockPermutation("q.block_state('customies:rotation') == 5",
                    new TransformationComponent(new Vector3(0, 90, 0))),
            ]);
        }
    }

    public function place(BlockTransaction $tx, Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, ?Player $player = null): bool
    {
        if (null !== $player) {
            $this->facing = $player->getHorizontalFacing();
        }
        $this->initCustomiesStates();
        $this->getState('customies:rotation')?->setCurrentValue($this->facing);

        return parent::place($tx, $item, $blockReplace, $blockClicked, $face, $clickVector, $player);
    }

    public function serializeState(BlockStateWriter $out): void
    {
        $this->initCustomiesStates();
        $out->writeInt('customies:rotation', $this->facing);
    }

    public function deserializeState(BlockStateReader $in): void
    {
        $this->initCustomiesStates();
        try {
            $this->facing = $in->readInt('customies:rotation');
        } catch (\Throwable) {
            $this->facing = Facing::NORTH;
        }
        $this->getState('customies:rotation')?->setCurrentValue($this->facing);
    }
}
