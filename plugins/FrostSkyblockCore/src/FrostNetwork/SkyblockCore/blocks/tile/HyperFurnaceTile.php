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

namespace FrostNetwork\SkyblockCore\blocks\tile;

use customiesdevs\customies\block\CustomiesBlockFactory;
use FrostNetwork\SkyblockCore\blocks\hyperFurnace;
use pocketmine\block\inventory\FurnaceInventory;
use pocketmine\block\tile\Container;
use pocketmine\block\tile\ContainerTrait;
use pocketmine\block\tile\Nameable;
use pocketmine\block\tile\NameableTrait;
use pocketmine\block\tile\Spawnable;
use pocketmine\block\utils\HorizontalFacing;
use pocketmine\crafting\FurnaceRecipe;
use pocketmine\crafting\FurnaceType;
use pocketmine\inventory\CallbackInventoryListener;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\ContainerSetDataPacket;
use pocketmine\player\Player;
use pocketmine\world\World;

class HyperFurnaceTile extends Spawnable implements Container, Nameable
{
    use NameableTrait;
    use ContainerTrait;

    public const TAG_BURN_TIME = 'BurnTime';
    public const TAG_COOK_TIME = 'CookTime';
    public const TAG_MAX_TIME = 'MaxTime';

    protected FurnaceInventory $inventory;

    private bool $lit = false;
    private int $remainingFuelTime = 0;
    private int $cookTime = 0;
    private int $maxFuelTime = 0;

    private int $cookDuration = 40;

    public function __construct(World $world, Vector3 $pos)
    {
        parent::__construct($world, $pos);
        $this->inventory = new FurnaceInventory($this->position, FurnaceType::FURNACE());
        $this->inventory->getListeners()->add(
            CallbackInventoryListener::onAnyChange(
                static function (Inventory $unused) use ($world, $pos): void {
                    $world->scheduleDelayedBlockUpdate($pos, 1);
                }
            )
        );
    }

    public function readSaveData(CompoundTag $nbt): void
    {
        $this->remainingFuelTime = max(0, $nbt->getShort(self::TAG_BURN_TIME, $this->remainingFuelTime));

        $this->cookTime = $nbt->getShort(self::TAG_COOK_TIME, $this->cookTime);

        if (0 === $this->remainingFuelTime) {
            $this->cookTime = 0;
        }

        $this->maxFuelTime = $nbt->getShort(self::TAG_MAX_TIME, $this->maxFuelTime);
        if (0 === $this->maxFuelTime) {
            $this->maxFuelTime = $this->remainingFuelTime;
        }

        $this->loadName($nbt);
        $this->loadItems($nbt);

        if ($this->remainingFuelTime > 0) {
            $this->position->getWorld()->scheduleDelayedBlockUpdate($this->position, 1);
        } else {
            $this->onStopSmelting();
        }
    }

    public function getDefaultName(): string
    {
        return 'HyperFurnace';
    }

    public function close(): void
    {
        if (!$this->closed) {
            $this->inventory->removeAllViewers();

            parent::close();
        }
    }

    public function getInventory(): FurnaceInventory
    {
        return $this->inventory;
    }

    public function getRealInventory(): FurnaceInventory
    {
        return $this->getInventory();
    }

    public function onUpdate(): bool
    {
        // TODO: move this to Block
        if ($this->closed) {
            return false;
        }

        $this->timings->startTiming();

        $prevCookTime = $this->cookTime;
        $prevRemainingFuelTime = $this->remainingFuelTime;
        $prevMaxFuelTime = $this->maxFuelTime;

        $ret = false;

        $fuel = $this->inventory->getFuel();
        $raw = $this->inventory->getSmelting();
        $product = $this->inventory->getResult();

        $furnaceType = FurnaceType::FURNACE();
        $smelt = $this->position->getWorld()->getServer()->getCraftingManager()->getFurnaceRecipeManager($furnaceType)->match($raw);
        $canSmelt = ($smelt instanceof FurnaceRecipe && $raw->getCount() > 0 && (($smelt->getResult()->canStackWith($product) && $product->getCount() < $product->getMaxStackSize()) || $product->isNull()));

        if ($this->remainingFuelTime <= 0 && $canSmelt && $fuel->getFuelTime() > 0 && $fuel->getCount() > 0) {
            $this->checkFuel($fuel);
        }

        if ($this->remainingFuelTime > 0) {
            --$this->remainingFuelTime;

            if ($smelt instanceof FurnaceRecipe && $canSmelt) {
                ++$this->cookTime;

                if ($this->cookTime >= $this->cookDuration) {
                    $product = $smelt->getResult()->setCount($product->getCount() + 1);
                    $this->inventory->setResult($product);
                    $raw->pop();
                    $this->inventory->setSmelting($raw);
                    $this->cookTime -= $this->cookDuration;
                }
            } elseif ($this->remainingFuelTime <= 0) {
                $this->remainingFuelTime = $this->cookTime = $this->maxFuelTime = 0;
            } else {
                $this->cookTime = 0;
            }
            $ret = true;
        } else {
            $this->onStopSmelting();
            $this->remainingFuelTime = $this->cookTime = $this->maxFuelTime = 0;
        }

        $viewers = array_map(fn (Player $p) => $p->getNetworkSession()->getInvManager(), $this->inventory->getViewers());
        foreach ($viewers as $v) {
            if (null === $v) {
                continue;
            }
            if ($prevCookTime !== $this->cookTime) {
                $v->syncData($this->inventory, ContainerSetDataPacket::PROPERTY_FURNACE_SMELT_PROGRESS, $this->cookTime);
            }
            if ($prevRemainingFuelTime !== $this->remainingFuelTime) {
                $v->syncData($this->inventory, ContainerSetDataPacket::PROPERTY_FURNACE_REMAINING_FUEL_TIME, $this->remainingFuelTime);
            }
            if ($prevMaxFuelTime !== $this->maxFuelTime) {
                $v->syncData($this->inventory, ContainerSetDataPacket::PROPERTY_FURNACE_MAX_FUEL_TIME, $this->maxFuelTime);
            }
        }

        $this->timings->stopTiming();

        return $ret;
    }

    protected function writeSaveData(CompoundTag $nbt): void
    {
        $nbt->setShort(self::TAG_BURN_TIME, $this->remainingFuelTime);
        $nbt->setShort(self::TAG_COOK_TIME, $this->cookTime);
        $nbt->setShort(self::TAG_MAX_TIME, $this->maxFuelTime);
        $this->saveName($nbt);
        $this->saveItems($nbt);
    }

    protected function checkFuel(Item $fuel): void
    {
        $this->maxFuelTime = $this->remainingFuelTime = $fuel->getFuelTime();
        $this->onStartSmelting();

        if ($this->remainingFuelTime > 0 && $fuel->getFuelTime()) {
            $this->inventory->setFuel($fuel->getFuelResidue());
        }
    }

    public function isLit(): bool
    {
        $litBlock = CustomiesBlockFactory::getInstance()->get('frost:hyperfurnace_lit');

        return $this->getBlock()->getTypeId() === $litBlock->getTypeId();
    }

    protected function onStartSmelting(): void
    {
        $block = $this->getBlock();
        if ($block instanceof hyperFurnace && !$this->isLit()) {
            $currentFacing = $block->getFacing();
            $litBlock = CustomiesBlockFactory::getInstance()->get('frost:hyperfurnace_lit');

            if ($litBlock instanceof HorizontalFacing) {
                $litBlock = $litBlock->setFacing($currentFacing);
            }

            $this->position->getWorld()->setBlock($block->getPosition(), $litBlock);
        }
    }

    protected function onStopSmelting(): void
    {
        $block = $this->getBlock();
        if ($block instanceof hyperFurnace && $this->isLit()) {
            $currentFacing = $block->getFacing();
            $unlitBlock = CustomiesBlockFactory::getInstance()->get('frost:hyperfurnace');

            if ($unlitBlock instanceof HorizontalFacing) {
                $unlitBlock = $unlitBlock->setFacing($currentFacing);
            }

            $this->position->getWorld()->setBlock($block->getPosition(), $unlitBlock);
        }
    }
}
