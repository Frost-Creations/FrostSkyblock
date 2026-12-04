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

namespace FrostNetwork\SkyblockCore\entitys\minion\foragingMinion;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\particle\BlockBreakParticle;

class ForagingMinion extends BaseMinion
{
    protected AxisAlignedBB $bb;
    protected Block $block;
    protected Item $type;

    public function onInitialize(): void
    {
        $v = $this->getPosition()->asVector3();
        $minX = min($v->x - 2, $v->x + 2);
        $maxX = max($v->x - 2, $v->x + 2);

        $minZ = min($v->z - 2, $v->z + 2);
        $maxZ = max($v->z - 2, $v->z + 2);

        $this->bb = new AxisAlignedBB($minX, $v->y - 1, $minZ, $maxX, $v->y - 1, $maxZ);

        $this->type = StringToItemParser::getInstance()->parse($this->getTargetId());
    }

    public function doOfflineCalculations(): void
    {
        $lastSave = $this->getLastSave();
        if (-1 === $lastSave) {
            return;
        }

        $total = time() - $lastSave;
        if ($total <= 0) {
            return;
        }

        $generatedResources = (int) floor($total / $this->getSpeedInSeconds() / 2); // divide the total time by speed and then by two because it first places the block then breaks it so it's actually twice the speed to gain a resource
        $drops = $this->type->getBlock()->getDrops(VanillaItems::DIAMOND_AXE());

        foreach ($drops as $drop) {
            $drop->setCount(4);
            $drop->setCount($drop->getCount() * $generatedResources);
        }

        $this->addItem($drops, false);
        $this->reduceFuel($generatedResources * $this->getSpeedInSeconds());
    }

    public function onTick(): void
    {
        $ownBlocks = [];
        $validAirBlocks = [];

        $y = (int) floor($this->bb->minY);
        $minionPos = $this->getPosition()->asVector3();
        $minionX = $minionPos->getFloorX();
        $minionZ = $minionPos->getFloorZ();

        for ($x = $this->bb->minX; $x <= $this->bb->maxX; ++$x) {
            for ($z = $this->bb->minZ; $z <= $this->bb->maxZ; ++$z) {
                $xx = (int) floor($x);
                $zz = (int) floor($z);

                if (abs($xx - $minionX) <= 1 && abs($zz - $minionZ) <= 1) {
                    continue;
                }

                if ($xx === $minionX && $zz === $minionZ && $y === $minionPos->getFloorY() - 1) {
                    continue;
                }

                $above = $this->getWorld()->getBlockAt($xx, $y + 1, $zz);
                $below = $this->getWorld()->getBlockAt($xx, $y, $zz);

                if (BlockTypeIds::AIR === $above->getTypeId() && in_array($below->getTypeId(), [BlockTypeIds::DIRT, BlockTypeIds::GRASS], true)) {
                    $canPlace = true;
                    for ($dx = -1; $dx <= 1; ++$dx) {
                        for ($dz = -1; $dz <= 1; ++$dz) {
                            if (0 === $dx && 0 === $dz) {
                                continue;
                            }

                            $check = $this->getWorld()->getBlockAt($xx + $dx, $y + 1, $zz + $dz);
                            if ($check->getTypeId() === $this->type->getBlock()->getTypeId()) {
                                $canPlace = false;

                                break 2;
                            }
                        }
                    }

                    if ($canPlace) {
                        $validAirBlocks[] = $above;
                    }

                    continue;
                }

                if ($above->getTypeId() === $this->type->getBlock()->getTypeId()) {
                    $ownBlocks[] = $above;

                    continue;
                }

                $this->setLocationPerfect(false);

                return;
            }
        }

        if (!$this->isLocationPerfect()) {
            $this->setLocationPerfect(true);
        }

        if (!empty($validAirBlocks)) {
            $random = $validAirBlocks[array_rand($validAirBlocks)];
            $pos = $random->getPosition();

            $this->placeTree($pos);
            $this->lookDealy();
            $this->lookAt($pos);
            $this->reduceFuel($this->getSpeedInSeconds());

            return;
        }

        if (!empty($ownBlocks)) {
            $random = $ownBlocks[array_rand($ownBlocks)];
            $drops = $this->breakTree($random->getPosition());

            if (!$this->addItem($drops)) {
                $this->setInventoryFull(true);

                return;
            }

            if ($this->isInventoryFull()) {
                $this->setInventoryFull(false);
            }

            $this->swingArm();
            $this->getWorld()->addParticle($random->getPosition()->add(0.5, 0.5, 0.5), new BlockBreakParticle($this->type->getBlock()));
            $this->getInventory()->setItemInHand(VanillaItems::IRON_AXE());
            $this->lookDealy();
            $this->lookAt($random->getPosition());
            $this->reduceFuel($this->getSpeedInSeconds());
        }
    }

    public function setupAppearance(): void
    {
        $this->getInventory()->setItemInHand(VanillaItems::IRON_AXE());
        if (!$this->hasCustomskin()) {
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_CHEST, VanillaItems::LEATHER_TUNIC()->setCustomColor(ForagingHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_LEGS, VanillaItems::LEATHER_PANTS()->setCustomColor(ForagingHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_FEET, VanillaItems::LEATHER_BOOTS()->setCustomColor(ForagingHandler::getColor($this->getTargetId(), 1)));
        }
    }

    public function getEggItem(?int $levelNeed = null): Item
    {
        $level = $levelNeed ?? $this->getLevel();
        $name = $this->type->getBlock()->asItem()->getName();
        $itemSkin = strtoupper($this->getSkinID().$level);
        $itemID = constant(CustomItemIds::class.'::'.$itemSkin);
        $item = API::getItem($itemID);
        $item->setCustomName('§r§6'.$name.' Minion §c§l'.Utils::roman($level));
        $item->setLore([
            '§r§7Place this minion and it will',
            '§r§7start generating and mining',
            "§r§7{$name}!",
            '§r',
            '§r§7Requires an open',
            "§r§7area to place {$name}.",
            '§r',
            '§r§7Minions also work when you are',
            '§r§7offline!',
            '§r',
            '§r§7Time Between Actions: §a'.$this->getSpeedInSeconds($level).'s',
            '§r§7Max Storage: §e'.$this->getStorageSizeByLevel($level) * 64,
            '',
            '§r ',
        ]);
        $Upgrades = 'Null, Null, Null';
        $nbt = $item->getNamedTag();
        $nbt->setTag('Information', CompoundTag::create()->setInt('Level', $this->getLevel())->setString('skin', $this->getSkinID())->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', $this->getTargetId()));
        $nbt->setString('minion', 'true');
        $item->setNamedTag($nbt);

        return $item;
    }

    private function placeTree(Vector3 $pos): void
    {
        $world = $this->getWorld();
        $logBlock = $this->type->getBlock();
        for ($y = 0; $y <= 3; ++$y) {
            $world->setBlock($pos->add(0, $y, 0), $logBlock);
        }
        $max_leaf_distance = 4;
        $center = $pos->add(0, 4, 0);
        for ($y = 0; $y < $max_leaf_distance; ++$y) {
            $size = $y > 0 && $y < $max_leaf_distance - 1 ? 3.0 : 2.0;
            $node_distance = (int) (0.618 + $size);
            for ($x = -$node_distance; $x <= $node_distance; ++$x) {
                for ($z = -$node_distance; $z <= $node_distance; ++$z) {
                    $size_x = abs($x) + 0.5;
                    $size_z = abs($z) + 0.5;
                    if ($size_x * $size_x + $size_z * $size_z <= $size * $size) {
                        $blockPos = $center->add($x, $y, $z);
                        $world->setBlock($blockPos, VanillaBlocks::OAK_LEAVES());
                    }
                }
            }
        }
    }

    private function breakTree(Vector3 $pos): array
    {
        $world = $this->getWorld();
        for ($y = 0; $y <= 3; ++$y) {
            $block = $world->getBlock($pos->add(0, $y, 0));
            if ($block->getTypeId() === $this->type->getBlock()->getTypeId()) {
                $drops = $block->getDrops(VanillaItems::DIAMOND_AXE());
                $world->setBlock($pos->add(0, $y, 0), VanillaBlocks::AIR());
            }
        }
        $max_leaf_distance = 4;
        $center = $pos->add(0, 4, 0);
        for ($y = 0; $y < $max_leaf_distance; ++$y) {
            $size = $y > 0 && $y < $max_leaf_distance - 1 ? 3.0 : 2.0;
            $node_distance = (int) (0.618 + $size);
            for ($x = -$node_distance; $x <= $node_distance; ++$x) {
                for ($z = -$node_distance; $z <= $node_distance; ++$z) {
                    $size_x = abs($x) + 0.5;
                    $size_z = abs($z) + 0.5;
                    if ($size_x * $size_x + $size_z * $size_z <= $size * $size) {
                        $blockPos = $center->add($x, $y, $z);
                        $block = $world->getBlock($blockPos);
                        if ($block->getTypeId() === VanillaBlocks::OAK_LEAVES()->getTypeId()) {
                            $world->setBlock($blockPos, VanillaBlocks::AIR());
                        }
                    }
                }
            }
        }

        return $drops;
    }
}
