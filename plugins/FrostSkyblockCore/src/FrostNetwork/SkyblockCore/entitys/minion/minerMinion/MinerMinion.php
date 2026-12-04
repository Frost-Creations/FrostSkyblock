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

namespace FrostNetwork\SkyblockCore\entitys\minion\minerMinion;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BaseAPI;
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
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelEvent;
use pocketmine\world\particle\BlockBreakParticle;
use pocketmine\world\particle\BlockPunchParticle;
use pocketmine\world\sound\BlockPunchSound;
use SOFe\AwaitGenerator\Await;

class MinerMinion extends BaseMinion
{
    private const MODE_PLACE = 0;
    private const MODE_MINE = 1;

    protected AxisAlignedBB $bb;
    protected Block $block;
    protected Item $type;
    private int $mode = self::MODE_PLACE;

    public function onInitialize(): void
    {
        $v = $this->getPosition()->asVector3();
        $minX = min($v->x - 2, $v->x + 2);
        $maxX = max($v->x - 2, $v->x + 2);

        $minZ = min($v->z - 2, $v->z + 2);
        $maxZ = max($v->z - 2, $v->z + 2);

        $this->bb = new AxisAlignedBB($minX, $v->y - 1, $minZ, $maxX, $v->y - 1, $maxZ);

        $this->type = StringToItemParser::getInstance()->parse($this->getTargetId());

        if (($nbt = $this->getNBT()) !== null && $nbt->getTag('minerMode') !== null) {
            $this->mode = $nbt->getInt('minerMode');
        }
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();
        $nbt->setInt('minerMode', $this->mode);

        return $nbt;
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
        $drops = $this->type->getBlock()->getDrops(VanillaItems::DIAMOND_PICKAXE());

        foreach ($drops as $drop) {
            $drop->setCount($drop->getCount() * $generatedResources);
        }

        $this->addItem($drops, false);
        $this->reduceFuel($generatedResources * $this->getSpeedInSeconds());
    }

    public function onTick(): void
    {
        /** @var Block[] $ownBlocks */
        $ownBlocks = [];

        /** @var Block[] $airBlocks */
        $airBlocks = [];

        $minionPos = $this->getPosition()->asVector3();
        $y = (int) floor($this->bb->minY);
        for ($x = $this->bb->minX; $x <= $this->bb->maxX; ++$x) {
            for ($z = $this->bb->minZ; $z <= $this->bb->maxZ; ++$z) {
                $block = $this->getWorld()->getBlockAt((int) floor($x), $y, (int) floor($z));

                if ((int) $x === (int) $minionPos->x && (int) $y === (int) $minionPos->y - 1 && (int) $z === (int) $minionPos->z) {
                    continue;
                }

                if (BlockTypeIds::AIR === $block->getTypeId()) {
                    $airBlocks[] = $block;

                    continue;
                }

                if ($block->getTypeId() === $this->type->getBlock()->getTypeId()) {
                    $ownBlocks[] = $block;

                    continue;
                }

                $this->setLocationPerfect(false);

                return;
            }
        }

        if (!$this->isLocationPerfect()) {
            $this->setLocationPerfect(true);
        }

        if ($this->mode === self::MODE_PLACE) {
            if (empty($airBlocks)) {
                $this->mode = self::MODE_MINE;
            }
        } else {
            if (empty($ownBlocks)) {
                $this->mode = self::MODE_PLACE;
            }
        }

        if ($this->mode === self::MODE_PLACE && !empty($airBlocks)) {
            $random = $airBlocks[array_rand($airBlocks)];
            $this->getInventory()->setItemInHand($this->type);
            $this->swingArm();
            $this->getWorld()->setBlock($random->getPosition(), $this->type->getBlock());
            $this->lookAt($random->getPosition());
            $this->reduceFuel($this->getSpeedInSeconds());
            $this->lookDealy();

            if (count($airBlocks) === 1) {
                $this->mode = self::MODE_MINE;
            }

            return;
        }

        if ($this->mode === self::MODE_MINE && !empty($ownBlocks)) {
            $random = $ownBlocks[array_rand($ownBlocks)];
            $drops = $random->getDrops(VanillaItems::DIAMOND_PICKAXE());
            if (!$this->addItem($drops)) {
                $this->setInventoryFull(true);

                return;
            }

            if ($this->isInventoryFull()) {
                $this->setInventoryFull(false);
            }

            if (count($ownBlocks) === 1) {
                $this->mode = self::MODE_PLACE;
            }

        Await::f2c(function () use ($random) {
          for ($i = 0; $i <= 12; ++$i) {

            if ($this->isClosed()) {
                return;
            }

            $this->lookAt($random->getPosition());
            $this->swingArm();
            $this->getWorld()->addParticle($random->getPosition(), new BlockPunchParticle($random, 1));
            $this->getWorld()->addSound($random->getPosition(), new BlockPunchSound($random));

            if ($i < 12) {
                yield from BaseAPI::getStd()->sleep(5);
            }
         }
        });

        $this->updateToolBasedOnTarget();
        $pk = new LevelEventPacket();
        $pk->eventId = LevelEvent::BLOCK_START_BREAK;
        $pk->eventData = 1092;
        $pk->position = $random->getPosition();
        $this->getWorld()->broadcastPacketToViewers($random->getPosition(), $pk);

        Await::f2c(function () use ($random) {
            yield from BaseAPI::getStd()->sleep(60);
            if (!$this->isClosed()) {
                $pk = new LevelEventPacket();
                $pk->eventId = LevelEvent::BLOCK_STOP_BREAK;
                $pk->eventData = 0;
                $pk->position = $random->getPosition();
                $this->getWorld()->broadcastPacketToViewers($random->getPosition(), $pk);
                $this->getWorld()->addParticle($random->getPosition()->add(0.5, 0.5, 0.5), new BlockBreakParticle($this->type->getBlock()));
                $this->getWorld()->setBlock($random->getPosition(), VanillaBlocks::AIR());
                $this->reduceFuel($this->getSpeedInSeconds());
                $this->lookDealy();
            }
        });
        }
    }

    public function setupAppearance(): void
    {
        $this->updateToolBasedOnTarget();
        if (!$this->hasCustomskin()) {
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_CHEST, VanillaItems::LEATHER_TUNIC()->setCustomColor(MinerHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_LEGS, VanillaItems::LEATHER_PANTS()->setCustomColor(MinerHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_FEET, VanillaItems::LEATHER_BOOTS()->setCustomColor(MinerHandler::getColor($this->getTargetId(), 1)));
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
        $nbt->setTag('Information', CompoundTag::create()->setInt('Level', $this->getLevel())->setString('skin', $this->getSkinID())->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', $this->getTargetId()));
        $nbt->setString('minion', 'true');
        $item->setNamedTag($nbt);

        return $item;
    }

    public function updateToolBasedOnTarget(): void
    {
        $targetId = $this->getTargetId();
        $tool = VanillaItems::IRON_PICKAXE();
        $array = ['Clay Block', 'Gravel'];

        if (in_array($targetId, $array, true)) {
            if ($this->hasUpgrade(API::getItem(CustomItemIds::FLINT_SHOVEL))) {
                $tool = API::getItem(CustomItemIds::FLINT_SHOVEL);
            } else {
                $tool = VanillaItems::IRON_SHOVEL();
            }
        }

        $this->getInventory()->setItemInHand($tool);
    }
}
