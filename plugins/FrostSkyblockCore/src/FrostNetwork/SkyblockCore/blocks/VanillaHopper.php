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

use FrostNetwork\SkyblockCore\blocks\tile\HyperFurnaceTile;
use FrostNetwork\SkyblockCore\caches\block\TickableBlockSchedulerCache;
use pocketmine\block\Hopper;
use pocketmine\block\inventory\HopperInventory;
use pocketmine\block\tile\Furnace as FurnaceTile;
use pocketmine\block\tile\Hopper as HopperTile;
use pocketmine\entity\object\ItemEntity;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\InventoryHolder;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Facing;

class VanillaHopper extends Hopper implements ITickableBlock
{
    private bool $alreadyScheduled = false;

    public function getInventory(): ?HopperInventory
    {
        $tile = $this->position->getWorld()->getTile($this->position);

        return $tile instanceof HopperTile ? $tile->getInventory() : null;
    }

    public function onScheduledUpdate(): void
    {
        if (!$this->alreadyScheduled) {
            $this->alreadyScheduled = true;
            TickableBlockSchedulerCache::schedule($this, mt_rand(8, 15));
        }
    }

    public function onUpdate(): void
    {
        $tile = $this->position->getWorld()->getTile($this->position);
        if (!$tile instanceof HopperTile) {
            return;
        }

        $inv = $this->getInventory();
        if (null === $inv) {
            return;
        }

        if (1 === mt_rand(1, 3)) {
            $this->suckItemEntities($inv);
        }

        $this->pullFromAbove($inv);

        $this->pushToFacing($inv);

        TickableBlockSchedulerCache::schedule($this, mt_rand(8, 15));
    }

    private function suckItemEntities(HopperInventory $hopperInv): void
    {
        $bb = AxisAlignedBB::one()->offset($this->position->x, $this->position->y + 1, $this->position->z);
        $bb->minY = $this->position->y - 0.50;

        foreach ($this->position->world->getNearbyEntities($bb) as $entity) {
            if (!$entity instanceof ItemEntity || $entity->isFlaggedForDespawn()) {
                continue;
            }

            $item = $entity->getItem();
            if ($item->isNull()) {
                continue;
            }

            if ($hopperInv->canAddItem($item)) {
                $hopperInv->addItem($item);
                $entity->flagForDespawn();

                return;
            }
        }
    }

    private function pullFromAbove(HopperInventory $hopperInv): void
    {
        $above = $this->position->getSide(Facing::UP);
        $tile = $this->position->world->getTileAt($above->x, $above->y, $above->z);

        if (!$tile instanceof InventoryHolder) {
            return;
        }

        $inventory = $tile->getInventory();
        if (null === $inventory) {
            return;
        }

        $slotAndItem = $this->getValidSlotItemFromContainer($inventory, $tile, Facing::DOWN);
        if (null === $slotAndItem) {
            return;
        }

        [$slot, $trItem] = $slotAndItem;

        $one = clone $trItem;
        $one->setCount(1);

        if ($hopperInv->canAddItem($one)) {
            $hopperInv->addItem($one);

            $trItem->setCount($trItem->getCount() - 1);
            if ($trItem->getCount() <= 0) {
                $inventory->setItem($slot, VanillaItems::AIR());
            } else {
                $inventory->setItem($slot, $trItem);
            }
        }
    }

    private function pushToFacing(HopperInventory $hopperInv): void
    {
        $pos = $this->position->getSide($this->getFacing());
        $tile = $this->position->world->getTileAt($pos->x, $pos->y, $pos->z);

        if (!$tile instanceof InventoryHolder) {
            return;
        }

        $inventory = $tile->getInventory();
        if (null === $inventory) {
            return;
        }

        foreach ($hopperInv->getContents() as $slot => $item) {
            if (null === $item || $item->isNull()) {
                continue;
            }

            if (!$this->isValidForSidedInventory($tile, $item, $this->getFacing())) {
                continue;
            }

            $one = clone $item;
            $one->setCount(1);

            if ($inventory->canAddItem($one)) {
                $inventory->addItem($one);

                $item->setCount($item->getCount() - 1);
                if ($item->getCount() <= 0) {
                    $hopperInv->setItem($slot, VanillaItems::AIR());
                } else {
                    $hopperInv->setItem($slot, $item);
                }

                return;
            }
        }
    }

    private function getValidSlotItemFromContainer(Inventory $inventory, InventoryHolder $tile, int $side): ?array
    {
        if ($tile instanceof FurnaceTile || $tile instanceof HyperFurnaceTile) {
            if (Facing::DOWN === $side) {
                $slot = 2;
            } elseif (Facing::UP === $side) {
                $slot = 0;
            } else {
                $slot = 1;
            }

            $item = $inventory->getItem($slot);
            if (!$item->isNull()) {
                return [$slot, $item];
            }

            return null;
        }

        foreach ($inventory->getContents() as $slot => $item) {
            if (!$item->isNull()) {
                return [$slot, $item];
            }
        }

        return null;
    }

    private function isValidForSidedInventory(InventoryHolder $tile, Item $item, int $side): bool
    {
        if ($tile instanceof FurnaceTile || $tile instanceof HyperFurnaceTile) {
            if (Facing::UP === $side) {
                return true;
            }

            if (Facing::DOWN === $side) {
                return false;
            }

            return $this->isFuelItem($item);
        }

        return true;
    }

    private function isFuelItem(Item $item): bool
    {
        return $item->getFuelTime() > 0;
    }
}
