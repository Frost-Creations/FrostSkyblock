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

namespace FrostNetwork\SkyblockCore\entitys\minion\slayer;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\skyblockItems\Coins;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\BlockTypeIds;
use pocketmine\entity\Location;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;

class SlayerMinion extends BaseMinion
{
    protected AxisAlignedBB $bb;
    protected $type;

    public function onInitialize(): void
    {
        $v = $this->getPosition()->asVector3();
        $minX = min($v->x - 2, $v->x + 2);
        $maxX = max($v->x - 2, $v->x + 2);

        $minZ = min($v->z - 2, $v->z + 2);
        $maxZ = max($v->z - 2, $v->z + 2);

        $this->bb = new AxisAlignedBB($minX, $v->y - 2, $minZ, $maxX, $v->y + 3, $maxZ);

        $className = $this->getTargetId();
        if (class_exists($className) && is_subclass_of($className, Mob::class)) {
            $this->type = new $className(Location::fromObject($this->getPosition(), $this->getWorld()));
        }
    }

    public function setupAppearance(): void
    {
        $this->getInventory()->setItemInHand(VanillaItems::IRON_SWORD());
        if (!$this->hasCustomskin()) {
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_CHEST, VanillaItems::LEATHER_TUNIC()->setCustomColor(SlayerHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_LEGS, VanillaItems::LEATHER_PANTS()->setCustomColor(SlayerHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_FEET, VanillaItems::LEATHER_BOOTS()->setCustomColor(SlayerHandler::getColor($this->getTargetId(), 1)));
        }
    }

    public function onTick(): void
    {
        $y = (int) floor($this->bb->minY);
        for ($x = $this->bb->minX; $x <= $this->bb->maxX; ++$x) {
            for ($z = $this->bb->minZ; $z <= $this->bb->maxZ; ++$z) {
                $block1 = $this->getWorld()->getBlockAt((int) floor($x), $y + 2, (int) floor($z));
                $block2 = $this->getWorld()->getBlockAt((int) floor($x), $y + 3, (int) floor($z));
                $minionPos = $this->getPosition()->asVector3();

                if ((int) $x === (int) $minionPos->x && (int) $y === (int) $minionPos->y - 1 && (int) $z === (int) $minionPos->z) {
                    continue;
                }

                if (BlockTypeIds::AIR === $block1->getTypeId() && BlockTypeIds::AIR === $block2->getTypeId()) {
                    continue;
                }

                $this->setLocationPerfect(false);

                return;
            }
        }

        if (!$this->isLocationPerfect()) {
            $this->setLocationPerfect(true);
        }

        $nearby = $this->getWorld()->getNearbyEntities($this->bb);

        /** @var Mob $found */
        $found = null;
        foreach ($nearby as $entity) {
            if ($entity::getNetworkTypeId() === $this->type->getNetworkTypeId() && !$entity->isClosed() && !$entity->isFlaggedForDespawn()) {
                $found = $entity;

                break;
            }
        }

        if (null === $found) {
            $vec = new Vector3(
                mt_rand((int) floor($this->bb->minX), (int) floor($this->bb->maxX)),
                $this->getPosition()->getY(),
                mt_rand((int) floor($this->bb->minZ), (int) floor($this->bb->maxZ)),
            );

            $entity = new $this->type(Location::fromObject($vec->add(0.5, 0, 0.5), $this->getWorld()));
            $entity->spawnToAll();

            return;
        }

        // kill

        $drops = $this->type->getDrops();
        foreach ($drops as $drop) {
            if ($drop instanceof Coins) {
                continue;
            }
            if (!$this->addItem($drop)) {
                $this->setInventoryFull(true);

                return;
            }
        }

        if ($this->isInventoryFull()) {
            $this->setInventoryFull(false);
        }

        $found->setLastDamagePlayer(null);
        $found->kill();
        $this->getInventory()->setItemInHand(VanillaItems::IRON_SWORD());
        $this->lookAt($found->getLocation());
        $this->swingArm();
        $this->lookDealy();
        $this->reduceFuel($this->getSpeedInSeconds());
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

        $generatedResources = (int) floor($total / $this->getSpeedInSeconds() / 2); // divide the total time by speed and then by two because it first spawns entity then kills it next tick time
        $drops = $this->type->getDrops();

        foreach ($drops as $drop) {
            $drop->setCount($drop->getCount() * $generatedResources);
        }

        $this->addItem($drops, false);
        $this->reduceFuel($generatedResources * $this->getSpeedInSeconds());
    }

    public function getEggItem(?int $levelNeed = null): Item
    {
        $level = $levelNeed ?? $this->getLevel();
        $name = $this->type->getName();
        $itemSkin = strtoupper($this->getSkinID().$level);
        $itemID = constant(CustomItemIds::class.'::'.$itemSkin);
        $item = API::getItem($itemID);
        $item->setCustomName('§r§6'.$name.' Minion §c§l'.Utils::roman($level));
        $item->setLore([
            '§r§7Place this minion and it will',
            '§r§7start spawnig and killing',
            "§r§7{$name}!",
            '§r',
            '§r§7Requires an open',
            "§r§7area to place {$name} Minion.",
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
        $nbt->setTag('Information', CompoundTag::create()->setInt('Level', $this->getLevel())->setString('skin', $this->getSkinID())->setString('Type', 'Slayer')->setString('Upgrades', $Upgrades)->setString('TargetId', $this->getTargetId()));
        $nbt->setString('minion', 'true');
        $item->setNamedTag($nbt);

        return $item;
    }
}
