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

namespace FrostNetwork\SkyblockCore\entitys\minion\fishingMinion;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Water;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\particle\BubbleParticle;

class FishingMinion extends BaseMinion
{
    private Item $type;
    private AxisAlignedBB $bb;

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

    public function setupAppearance(): void
    {
        $this->getInventory()->setItemInHand(VanillaItems::FISHING_ROD());
        if (!$this->hasCustomskin()) {
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_CHEST, VanillaItems::LEATHER_TUNIC()->setCustomColor(FishingHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_LEGS, VanillaItems::LEATHER_PANTS()->setCustomColor(FishingHandler::getColor($this->getTargetId(), 1)));
            $this->getArmorInventory()->setItem(ArmorInventory::SLOT_FEET, VanillaItems::LEATHER_BOOTS()->setCustomColor(FishingHandler::getColor($this->getTargetId(), 1)));
        }
    }

    public function onTick(): void
    {
        $random = null;

        $y = (int) floor($this->bb->minY);
        for ($x = $this->bb->minX; $x <= $this->bb->maxX; ++$x) {
            for ($z = $this->bb->minZ; $z <= $this->bb->maxZ; ++$z) {
                $xx = (int) floor($x);
                $zz = (int) floor($z);
                $minionPos = $this->getPosition()->asVector3();

                $block = $this->getWorld()->getBlockAt($xx, $y, $zz);

                if ((int) $x === (int) $minionPos->x && (int) $y === (int) $minionPos->y - 1 && (int) $z === (int) $minionPos->z) {
                    continue;
                }

                if (!$block instanceof Water) {
                    $this->setLocationPerfect(false);

                    return;
                }

                if (null === $random) {
                    $random = new Vector3($xx, $y, $zz);
                } elseif (1 === mt_rand(1, 5)) {
                    $random = new Vector3($xx, $y, $zz);
                }
            }
        }

        if (!$this->isLocationPerfect()) {
            $this->setLocationPerfect(true);
        }

        $catch = null;
        foreach (FishingHandler::getRandomLoottable()->generate(1) as $v) {
            $catch = $v;
        }

        if (!$this->addItem($catch)) {
            $this->setInventoryFull(true);

            return;
        }

        if ($this->isInventoryFull()) {
            $this->setInventoryFull(false);
        }

        $this->lookAt($random);
        $this->getInventory()->setItemInHand(VanillaItems::FISHING_ROD());
        $this->lookDealy();
        $this->swingArm();
        $this->reduceFuel($this->getSpeedInSeconds());

        for ($i = 0; $i <= 3; ++$i) {
            $this->getWorld()->addParticle($random->add(mt_rand(1, 10) / (1 === mt_rand(1, 2) ? -10 : 10), 1, mt_rand(1, 10) / (1 === mt_rand(1, 2) ? -10 : 10)), new BubbleParticle());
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
        $drops = [];

        foreach (FishingHandler::getRandomLoottable()->generate($generatedResources) as $v) {
            $drops[] = $v;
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
            '§r§7start fishing',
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
        $nbt->setTag('Information', CompoundTag::create()->setInt('Level', $this->getLevel())->setString('skin', $this->getSkinID())->setString('Type', 'Fishing')->setString('Upgrades', $Upgrades)->setString('TargetId', $this->getTargetId()));
        $nbt->setString('minion', 'true');
        $item->setNamedTag($nbt);

        return $item;
    }
}
