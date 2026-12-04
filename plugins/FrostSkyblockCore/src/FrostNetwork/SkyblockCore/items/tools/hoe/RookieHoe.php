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

namespace FrostNetwork\SkyblockCore\items\tools\hoe;

use customiesdevs\customies\item\component\DiggerComponent;
use customiesdevs\customies\item\component\HandEquippedComponent;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\items\tools\Tools;
use pocketmine\block\Block;
use pocketmine\block\BlockToolType;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\Crops;
use pocketmine\block\Dirt;
use pocketmine\block\Grass;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\animation\ArmSwingAnimation;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\Position;
use pocketmine\world\sound\ItemUseOnBlockSound;

class RookieHoe extends Tools
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::HOE]);
        $this->initComponent('rookie_hoe');
        $this->addComponent(new HandEquippedComponent(true));

        $destroySpeeds = [];
        foreach (
            [
                'minecraft:mangrove_leaves',
                'minecraft:moss_block',
                'minecraft:leaves',
                'minecraft:shroomlight',
                'minecraft:sponge',
                'minecraft:target',
                'minecraft:hay_block',
                'minecraft:leaves2',
                'minecraft:warped_wart_block',
                'minecraft:nether_wart_block',
                'minecraft:sculk',
                'minecraft:sculk_catalyst',
                'minecraft:sculk_shrieker',
                'minecraft:sculk_vein',
                'minecraft:sculk_sensor',
                'minecraft:dried_kelp_block',
            ] as $block) {
            $destroySpeeds[] = [
                'block' => ['name' => $block, 'states' => [], 'tags' => ''],
                'speed' => 12
            ];
        }
        $this->addComponent(new DiggerComponent(true, $destroySpeeds));

        $this->setCustomName('§rRookie Hoe');
        $this->updateDescription();
    }

    public function getItemName(): string
    {
        return '§rRookie Hoe';
    }

    public function getDescription(): array
    {
        return [
            '§r§7Crops broken with this hoe have a',
            '§r§a50§7 chance to drop a seed.',
            '',
            ' ',
        ];
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function getBlockToolType(): int
    {
        return BlockToolType::HOE;
    }

    public function onInteractBlock(Player $player, Block $block, Block $blockClicked, int $face, Vector3 $clickVector, array &$returnedItems): ItemUseResult
    {
        $block = $block->getPosition()->getWorld()->getBlock(new Position($block->getPosition()->x, $block->getPosition()->y - 1, $block->getPosition()->z, $block->getPosition()->getWorld()));
        if ($block instanceof Grass || $block instanceof Dirt) {
            $newBlock = VanillaBlocks::FARMLAND();
            $block->getPosition()->getWorld()->addSound($block->getPosition()->add(0.5, 0.5, 0.5), new ItemUseOnBlockSound($newBlock));
            $block->getPosition()->getWorld()->setBlock($block->getPosition(), $newBlock);
            $player->broadcastAnimation(new ArmSwingAnimation($player));
        }

        return ItemUseResult::SUCCESS();
    }

    public function onDestroyBlock(Block $block, array &$returnedItems): bool
    {
        if (!$block instanceof Crops) {
            return false;
        }

        if (1 == random_int(1, 2)) {
            if (!is_null($this->getCrops($block))) {
                $returnedItems[] = $this->getCrops($block);
            }
        }

        return true;
    }

    private function getCrops(Block $block): ?Item
    {
        $typeId = $block->getTypeId();

        $cropSeedMap = [
            BlockTypeIds::WHEAT => VanillaItems::WHEAT_SEEDS(),
            BlockTypeIds::CARROTS => VanillaItems::CARROT(),
            BlockTypeIds::POTATOES => VanillaItems::POTATO(),
            BlockTypeIds::BEETROOTS => VanillaItems::BEETROOT_SEEDS(),
            BlockTypeIds::MELON => VanillaItems::MELON_SEEDS(),
            BlockTypeIds::PUMPKIN => VanillaItems::PUMPKIN_SEEDS(),
        ];

        return $cropSeedMap[$typeId] ?? null;
    }
}
