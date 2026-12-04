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

namespace FrostNetwork\SkyblockCore\entitys\minion\farmerMinion;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\blocks\tile\minionChestTile;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\Crops;
use pocketmine\block\NetherWartPlant;
use pocketmine\block\Sugarcane;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\math\AxisAlignedBB;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\particle\BlockBreakParticle;
use SOFe\AwaitGenerator\Await;

class FarmerMinion extends BaseMinion
{
    private $type;
    private AxisAlignedBB $bb;
    private array $fastGrowBlocks = [];

    public function onInitialize(): void
    {
        $v = $this->getPosition()->asVector3();
        $minX = min($v->x - 2, $v->x + 2);
        $maxX = max($v->x - 2, $v->x + 2);

        $minZ = min($v->z - 2, $v->z + 2);
        $maxZ = max($v->z - 2, $v->z + 2);

        $this->bb = new AxisAlignedBB($minX, $v->y - 1, $minZ, $maxX, $v->y - 1, $maxZ);

        $this->type = StringToItemParser::getInstance()->parse($this->getTargetId());

        Await::f2c(function () {
            while (!$this->isClosed() && $this->getWorld()->isLoaded()) {
                yield from BaseAPI::getStd()->sleep(mt_rand(15, 20));
                if (!$this->isClosed() && $this->getWorld()->isLoaded()) {
                    /** @var Crops|NetherWartPlant|Sugarcane $block */
                    foreach ($this->fastGrowBlocks as $k => $block) {
                        if ($this->getWorld()->getBlock($block->getPosition()) !== $block) {
                            unset($this->fastGrowBlocks[$k]);

                            continue;
                        }

                        if ($block->getAge() < $block::MAX_AGE) {
                            $block->onRandomTick();
                        } else {
                            unset($this->fastGrowBlocks[$k]);
                        }
                    }
                }
            }
        });
    }

    public function setupAppearance(): void
    {
        $this->getInventory()->setItemInHand(VanillaItems::IRON_HOE());
        if (!$this->hasCustomskin()) {
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_CHEST, VanillaItems::LEATHER_TUNIC()->setCustomColor(FarmerHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_LEGS, VanillaItems::LEATHER_PANTS()->setCustomColor(FarmerHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_FEET, VanillaItems::LEATHER_BOOTS()->setCustomColor(FarmerHandler::getColor($this->getTargetId(), 1)));
        }
    }

    public function onTick(): void
    {
        /** @var Block[] $plantedFarmlandBlocks */
        $plantedMaxFarmlandBlocks = [];

        /** @var Block[] $emptyFarmlandBlocks */
        $emptyFarmlandBlocks = [];

        /** @var Block[] $dirtBlocks */
        $dirtBlocks = [];

        $y = (int) floor($this->bb->minY);
        for ($x = $this->bb->minX; $x <= $this->bb->maxX; ++$x) {
            for ($z = $this->bb->minZ; $z <= $this->bb->maxZ; ++$z) {
                $xx = (int) floor($x);
                $zz = (int) floor($z);
                if ($xx === $this->getPosition()->getFloorX() && $zz === $this->getPosition()->getFloorZ()) {
                    continue;
                }
                $minionPos = $this->getPosition()->asVector3();
                if ((int) $x === (int) $minionPos->x && (int) $y === (int) $minionPos->y - 1 && (int) $z === (int) $minionPos->z) {
                    continue;
                }

                $block = $this->getWorld()->getBlockAt($xx, $y, $zz);

                $typeId = $this->type->getBlock()->getTypeId();
                $isCropThatNeedsFarmland = !in_array($typeId, [BlockTypeIds::SUGARCANE, BlockTypeIds::PUMPKIN, BlockTypeIds::MELON], true);

                if (in_array($block->getTypeId(), [BlockTypeIds::FARMLAND, BlockTypeIds::DIRT, BlockTypeIds::GRASS], true)) {
                    $above = $this->getWorld()->getBlockAt($xx, $y + 1, $zz);
                    $tile = $this->getWorld()->getTile($above->getPosition());

                    $isAir = BlockTypeIds::AIR === $above->getTypeId();
                    $isChestTile = $tile instanceof minionChestTile;
                    $isExpectedCrop = $above->getTypeId() === $this->type->getBlock()->getTypeId();

                    if ($isChestTile) {
                        continue;
                    }

                    if (BlockTypeIds::DIRT === $block->getTypeId() || BlockTypeIds::GRASS === $block->getTypeId()) {
                        if ($isCropThatNeedsFarmland) {
                            $dirtBlocks[] = $block;
                        }
                    }

                    if ($isAir) {
                        $emptyFarmlandBlocks[] = $above;

                        continue;
                    }

                    if ($isExpectedCrop) {
                        if ($above instanceof Crops || $above instanceof NetherWartPlant || $above instanceof Sugarcane) {
                            if ($above->getAge() === $above::MAX_AGE) {
                                $plantedMaxFarmlandBlocks[] = $above;
                            } else {
                                $this->fastGrowBlocks[] = $above;
                            }
                        } else {
                            $plantedMaxFarmlandBlocks[] = $above;
                        }

                        continue;
                    }

                    $this->setLocationPerfect(false);

                    return;
                }

                if (BlockTypeIds::WATER === $block->getTypeId()) {
                    continue;
                }

                $this->setLocationPerfect(false);

                return;
            }
        }

        if (!$this->isLocationPerfect()) {
            $this->setLocationPerfect(true);
        }

        if (!empty($dirtBlocks)) {
            $random = $dirtBlocks[array_rand($dirtBlocks)];
            $this->lookAt($random->getPosition());
            $this->reduceFuel($this->getSpeedInSeconds());
            $this->getInventory()->setItemInHand(VanillaItems::IRON_HOE());
            $this->lookDealy();
            $this->swingArm();
            $this->getWorld()->setBlock($random->getPosition(), VanillaBlocks::FARMLAND());

            return;
        }

        $random = null;

        if (null === $random && !empty($emptyFarmlandBlocks)) {
            $random = $emptyFarmlandBlocks[array_rand($emptyFarmlandBlocks)];
            $this->getWorld()->setBlock($random->getPosition(), $this->type->getBlock(), false);
        }

        if (null === $random && !empty($plantedMaxFarmlandBlocks)) {
            /** @var Block $random */
            $random = $plantedMaxFarmlandBlocks[array_rand($plantedMaxFarmlandBlocks)];
            $drops = $random->getDrops(VanillaItems::DIAMOND_PICKAXE());

            if ($random instanceof Block && BlockTypeIds::WHEAT === $random->getTypeId()) {
                $drops = [VanillaItems::WHEAT()->setCount(mt_rand(1, 3))];
            }

            if (!$this->addItem($drops)) {
                $this->setInventoryFull(true);

                return;
            }

            if ($this->isInventoryFull()) {
                $this->setInventoryFull(false);
            }

            for ($i = 1; $i <= 3; ++$i) {
                $add = $random->getPosition()->add(0, $i, 0);
                if ($this->getWorld()->getBlock($add)->getTypeId() === $this->type->getBlock()->getTypeId()) {
                    $this->getWorld()->setBlock($add, VanillaBlocks::AIR());

                    continue;
                }

                break;
            }

            $this->getWorld()->setBlock($random->getPosition(), VanillaBlocks::AIR());
        }

        if (null !== $random) {
            $this->lookAt($random->getPosition());
            $this->lookDealy();
            $this->swingArm();
            $this->getInventory()->setItemInHand(VanillaItems::IRON_HOE());
            $this->getWorld()->addParticle($random->getPosition()->add(0.5, 0.5, 0.5), new BlockBreakParticle($this->type->getBlock()));
            $this->reduceFuel($this->getSpeedInSeconds());
        }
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
        if ($this->type instanceof Crops) {
            $this->type->setAge(Crops::MAX_AGE);
        }
        $drops = $this->type->getBlock()->getDrops(VanillaItems::DIAMOND_HOE());

        if (BlockTypeIds::WHEAT === $this->type->getBlock()->getTypeId()) {
            $drops = [VanillaItems::WHEAT()->setCount(mt_rand(1, 3))];
        }

        foreach ($drops as $drop) {
            $drop->setCount($drop->getCount() * $generatedResources);
        }

        $this->addItem($drops, false);
        $this->reduceFuel($generatedResources * $this->getSpeedInSeconds());
    }

    public function getEggItem(?int $levelNeed = null): Item
    {
        $level = $levelNeed ?? $this->getLevel();
        $Name = $this->type->getBlock()->asItem()->getName();
        $name = $this->stripSuffix($Name);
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
        $nbt->setTag('Information', CompoundTag::create()->setInt('Level', $this->getLevel())->setString('skin', $this->getSkinID())->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', $this->getTargetId()));
        $nbt->setString('minion', 'true');
        $item->setNamedTag($nbt);

        return $item;
    }

    public function stripSuffix(string $name): string
    {
        $suffixes = [' Block', ' Seeds'];
        foreach ($suffixes as $suffix) {
            if (str_ends_with($name, $suffix)) {
                return substr($name, 0, -strlen($suffix));
            }
        }

        return $name;
    }
}
