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

namespace FrostNetwork\SkyblockCore\entitys\projectile;

use FrostNetwork\SkyblockCore\animations\FishHookPosition;
use FrostNetwork\SkyblockCore\api\FishingAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\skyblockItems\bait\MinnowBait;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\block\Water;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\object\ItemEntity;
use pocketmine\entity\projectile\Projectile;
use pocketmine\item\ItemTypeIds;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\scheduler\ClosureTask;
use pocketmine\world\sound\CauldronEmptyWaterSound;

class FishingHook extends Projectile
{
    public CompoundTag $compTag;
    public $elapsedtime = 1;
    protected $touchWaterSound = false;
    private int $speed = 0;

    public function __construct(Location $location, ?Entity $shootingEntity, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $shootingEntity, $nbt);
        if ($shootingEntity instanceof FrostPlayer) {
            FishingAPI::setFishing($shootingEntity, $this);
            foreach ($shootingEntity->getInventory()->getContents() as $slot => $item) {
                if ($item instanceof MinnowBait) {
                    $this->speed += 25;

                    if ($item->getCount() > 1) {
                        $item->setCount($item->getCount() - 1);
                        $shootingEntity->getInventory()->setItem($slot, $item);
                    } else {
                        $shootingEntity->getInventory()->clear($slot);
                    }

                    $this->playBaitDropAnimation($shootingEntity, clone $item);

                    break;
                }
            }
        } else {
            $this->flagForDespawn();
        }
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::FISHING_HOOK;
    }

    public function initEntity(CompoundTag $nbt): void
    {
        $this->compTag = $nbt;
        $this->setHasGravity(false);
        parent::initEntity($nbt);
        $this->compTag = $nbt;
    }

    public function setBubbleTime(FrostPlayer $player)
    {
        $playername = $player->getName();
        if (!isset(FishingAPI::$bubbletime[$playername])) {
            FishingAPI::$bubbletime[$playername] = time() + 2;
        }
        if (time() < FishingAPI::$bubbletime[$playername]) {
        } else {
            unset(FishingAPI::$bubbletime[$playername]);
        }
    }

    public function flagForDespawn(): void
    {
        $owningEntity = $this->getOwningEntity();

        if ($owningEntity instanceof FrostPlayer) {
            FishingAPI::unsetFishing($owningEntity);
            if (isset(FishingAPI::$fishingtime[$owningEntity->getName()])) {
                unset(FishingAPI::$fishingtime[$owningEntity->getName()]);
            }
            FishingAPI::$x[$owningEntity->getName()] = $this->getPosition()->getFloorX();
            FishingAPI::$y[$owningEntity->getName()] = $this->getPosition()->getFloorY();
            FishingAPI::$z[$owningEntity->getName()] = $this->getPosition()->getFloorZ();
        }

        parent::flagForDespawn();
    }

    public function broadcastFishHookPosition()
    {
        $this->broadcastAnimation(new FishHookPosition($this));
    }

    public function controlWater()
    {
        $x = $this->getPosition()->getFloorX();
        $y = $this->getPosition()->getFloorY();
        $z = $this->getPosition()->getFloorZ();
        $world = $this->getWorld();
        $block = $world->getBlockAt($x, $y - 1, $z);
        if ($block instanceof Water) {
            return true;
        }

        return false;
    }

    public function controlDistance()
    {
        if ($this->getOwningEntity() instanceof FrostPlayer) {
            if ($this->getOwningEntity()->getPosition()->distance($this->getPosition()) >= 32) {
                $this->flagForDespawn();
            }
        }

        return false;
    }

    public function unsetBubble(string $playername)
    {
        if (isset(FishingAPI::$bubbletime[$playername])) {
            if (time() < FishingAPI::$bubbletime[$playername]) {
            } else {
                unset(FishingAPI::$bubbletime[$playername]);
            }
        }
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0;
    }

    protected function getInitialGravity(): float
    {
        return 0;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.25, 0.25);
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        if (!$this->controlWater()) {
            return true;
        }

        $hasUpdate = parent::entityBaseTick($tickDiff);
        $player = $this->getOwningEntity();
        $speed = 0.1;

        $hxblocky = $this->getPosition()->getWorld()->getHighestBlockAt($this->getPosition()->getFloorX(), $this->getPosition()->getFloorZ());

        $x = $this->getPosition()->x - $this->getPosition()->x;
        $y = $hxblocky - $this->getPosition()->y + 1;
        $z = $this->getPosition()->z - $this->getPosition()->z;

        $distanceSquared = $x ** 2 + $z ** 2;

        if ($distanceSquared < 0.7) {
            $motionX = 0;
            $motionY = $y;
            $motionZ = 0;
        } else {
            $diff = abs($x) + abs($z);
            $motionX = $speed * 0.15 * ($x / $diff);
            $motionY = $speed * 0.15 * ($y / $diff);
            $motionZ = $speed * 0.15 * ($z / $diff);
        }
        $this->setMotion(new Vector3($motionX, $motionY, $motionZ));
        if ($player instanceof FrostPlayer) {
            $playername = $player->getName();
            $this->unsetBubble($playername);
            if (isset(FishingAPI::$bubbletime[$playername])) {
                $this->broadcastFishHookPosition();
            }
            if (!isset(FishingAPI::$hooks[$playername])) {
                FishingAPI::$hooks[$playername] = time() + 1;
                $zaman = $this->elapsedtime;
                $player->sendPopup("§fFishing time:§a {$zaman}§fs");
                ++$this->elapsedtime;
                $this->controlDistance();
            }
            if (time() < FishingAPI::$hooks[$playername]) {
            } else {
                unset(FishingAPI::$hooks[$playername]);
            }
            if (!isset(FishingAPI::$fishingtime[$playername])) {
                $fishingSpeed = $player->getSession()->getFishingSpeed() + $this->speed;
                $reductionTime = ($fishingSpeed * 0.2);
                $baseWait = rand(4, FishingAPI::$max_waiting_time);
                $needwait = max(1, $baseWait - $reductionTime);
                FishingAPI::$fishingtime[$playername] = time() + $needwait;
                if (isset(FishingAPI::$bubbletime[$playername])) {
                    $this->getWorld()->addSound($this->location, new CauldronEmptyWaterSound());
                }
            }
            if (time() < FishingAPI::$fishingtime[$playername]) {
            } else {
                unset(FishingAPI::$fishingtime[$playername]);
                $this->setBubbleTime($player);
            }
        }

        $despawn = false;

        if ($player instanceof FrostPlayer) {
            if (
                ItemTypeIds::FISHING_ROD !== $player->getInventory()->getItemInHand()->getTypeId()
                || !$player->isAlive()
                || $player->isClosed()
                || $player->getLocation()->getWorld()->getFolderName() !== $this->getLocation()->getWorld()->getFolderName()
            ) {
                $despawn = true;
            }
        } else {
            $despawn = true;
        }

        if ($despawn) {
            $this->flagForDespawn();
            $hasUpdate = true;
        }
        if ($this->controlWater()) {
            if (!$this->touchWaterSound) {
                $this->getWorld()->addSound($this->location, new CauldronEmptyWaterSound());
                $this->touchWaterSound = true;
            }
        }

        return $hasUpdate;
    }

    private function playBaitDropAnimation(FrostPlayer $player, MinnowBait $item): void
    {
        $drop = new ItemEntity(
            $player->getLocation(),
            $item->setCount(1)
        );

        $direction = $player->getDirectionVector()->multiply(0.4);
        $direction->y = 0.2;

        $drop->setMotion($direction);
        $drop->setPickupDelay(60);
        $drop->spawnToAll();

        Main::getInstance()->getScheduler()->scheduleDelayedTask(
            new ClosureTask(static function () use ($drop): void {
                if (!$drop->isClosed()) {
                    $drop->flagForDespawn();
                }
            }),
            60
        );
    }
}
