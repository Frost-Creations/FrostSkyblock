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

namespace FrostNetwork\SkyblockCore\entitys\pet;

use FrostNetwork\SkyblockCore\api\pet\Pet;
use FrostNetwork\SkyblockCore\api\pet\PetRarity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\pet\PetMenu;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\Server;
use Ramsey\Uuid\Uuid;

abstract class PetEntity extends Living
{
    protected ?string $ownerUuid = null;
    protected ?Pet $petData = null;

    protected string $aiState = 'idle'; // 'idle' or 'following'
    protected ?Vector3 $idleTargetPos = null;
    protected int $nextAiTick = 0;
    protected float $petYaw = 0.0;

    public function __construct(Location $location, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $nbt);
        $this->setCanSaveWithChunk(false);
    }

    public function isFlying(): bool
    {
        return $this->petData?->getType()?->isFlying() ?? false;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);
        $this->setNameTagAlwaysVisible(true);
    }

    public function setPetOwner(FrostPlayer $player, Pet $pet): void
    {
        $this->ownerUuid = $player->getUniqueId()->toString();
        $this->petData = $pet;
        $this->petYaw = $player->getLocation()->getYaw();
        $this->updatePetNameTag($player);
    }

    public function getOwner(): ?FrostPlayer
    {
        if (null === $this->ownerUuid) {
            return null;
        }
        $player = Server::getInstance()->getPlayerByUUID(Uuid::fromString($this->ownerUuid));
        return $player instanceof FrostPlayer ? $player : null;
    }

    public function updatePetNameTag(?FrostPlayer $owner = null): void
    {
        $owner ??= $this->getOwner();
        if (null === $owner || null === $this->petData) {
            return;
        }

        $type = $this->petData->getType();
        $petName = $type?->getName() ?? 'Pet';
        $rarityColor = PetRarity::getColor($this->petData->getRarity());
        $level = $this->petData->getLevel();

        $this->setNameTag("§r§8[§7Lvl {$level}§8] {$rarityColor}§l{$petName}\n§r§7({$owner->getName()}'s Pet)");
    }

    public function onUpdate(int $currentTick): bool
    {
        $hasUpdate = parent::onUpdate($currentTick);

        $owner = $this->getOwner();
        if (null === $owner || !$owner->isOnline() || !$owner->isAlive() || $owner->getWorld() !== $this->getWorld()) {
            $this->flagForDespawn();
            return false;
        }

        $ownerPos = $owner->getPosition();
        $currentPos = $this->location;

        $dxToOwner = $ownerPos->x - $currentPos->x;
        $dyToOwner = $ownerPos->y - $currentPos->y;
        $dzToOwner = $ownerPos->z - $currentPos->z;
        $distXZ = sqrt($dxToOwner * $dxToOwner + $dzToOwner * $dzToOwner);
        $dist3D = sqrt($dxToOwner * $dxToOwner + $dyToOwner * $dyToOwner + $dzToOwner * $dzToOwner);

        $isFlying = $this->isFlying();

        // Teleport if extremely far away (> 20 blocks)
        if ($dist3D > 20.0) {
            $teleportY = $isFlying ? 1.2 : 0.1;
            $this->teleport($ownerPos->add(1.0, $teleportY, 1.0));
            $this->aiState = 'idle';
            $this->idleTargetPos = null;
            return true;
        }

        // State Machine
        $distToEvaluate = $isFlying ? $dist3D : $distXZ;
        if ($distToEvaluate > 2.8 && 'idle' === $this->aiState) {
            $this->aiState = 'following';
        } elseif ($distToEvaluate <= 1.5 && 'following' === $this->aiState) {
            $this->aiState = 'idle';
            $this->idleTargetPos = null;
        }

        if ('following' === $this->aiState) {
            if ($isFlying) {
                // FLYING FOLLOWING STATE: Floating move directly in 3D space towards owner's shoulder height
                $targetY = $ownerPos->y + 1.2;
                $dirX = $ownerPos->x - $currentPos->x;
                $dirY = $targetY - $currentPos->y;
                $dirZ = $ownerPos->z - $currentPos->z;
                $distToTarget = sqrt($dirX * $dirX + $dirY * $dirY + $dirZ * $dirZ);

                if ($distToTarget > 0.1) {
                    $dirX /= $distToTarget;
                    $dirY /= $distToTarget;
                    $dirZ /= $distToTarget;
                }

                $speed = min(0.18, $distToTarget * 0.08);
                $stepX = $dirX * $speed;
                $stepY = $dirY * $speed;
                $stepZ = $dirZ * $speed;

                $this->setPosition($currentPos->add($stepX, $stepY, $stepZ));
                $this->motion = Vector3::zero();
                $this->resetFallDistance();

                if (abs($stepX) > 0.01 || abs($stepZ) > 0.01) {
                    $moveYaw = rad2deg(atan2(-$stepX, $stepZ));
                    $this->setRotation($moveYaw, 0.0);
                }
            } else {
                // WALKING FOLLOWING STATE: Natural ground speed (0.12), physics motion
                $dirX = $ownerPos->x - $currentPos->x;
                $dirZ = $ownerPos->z - $currentPos->z;
                $distToTarget = sqrt($dirX * $dirX + $dirZ * $dirZ);

                if ($distToTarget > 0.1) {
                    $dirX /= $distToTarget;
                    $dirZ /= $distToTarget;
                }

                $speed = min(0.12, $distToTarget * 0.05);
                $moveX = $dirX * $speed;
                $moveZ = $dirZ * $speed;

                $moveY = $this->motion->y;
                if ($this->isCollidedHorizontally && $this->onGround) {
                    $moveY = 0.38; // Natural jump over blocks
                }

                $this->motion = new Vector3($moveX, $moveY, $moveZ);

                if (abs($moveX) > 0.01 || abs($moveZ) > 0.01) {
                    $moveYaw = rad2deg(atan2(-$moveX, $moveZ));
                    $this->setRotation($moveYaw, 0.0);
                }
            }
        } else {
            // IDLE STATE: Fixed position by owner's side/shoulder without random spot switching
            $ownerYaw = $owner->getLocation()->getYaw();
            $yawRad = deg2rad($ownerYaw);

            // Position 1.0 block to owner's right side, 0.3 blocks back
            $offsetX = cos($yawRad) * 1.0 + sin($yawRad) * 0.3;
            $offsetZ = sin($yawRad) * 1.0 - cos($yawRad) * 0.3;

            $targetX = $ownerPos->x + $offsetX;
            $targetZ = $ownerPos->z + $offsetZ;

            if ($isFlying) {
                // FLYING IDLE: Smoothly hover near owner's shoulder
                $this->motion = Vector3::zero();
                $this->resetFallDistance();

                $targetY = $ownerPos->y + 1.2 + (sin($currentTick / 8) * 0.08);

                $stepX = ($targetX - $currentPos->x) * 0.12;
                $stepY = ($targetY - $currentPos->y) * 0.12;
                $stepZ = ($targetZ - $currentPos->z) * 0.12;

                if (abs($stepX) > 0.001 || abs($stepY) > 0.001 || abs($stepZ) > 0.001) {
                    $this->setPosition($currentPos->add($stepX, $stepY, $stepZ));
                }

                $this->setRotation($ownerYaw, 0.0);
            } else {
                // WALKING IDLE: Stay on ground beside owner
                $dx = $targetX - $currentPos->x;
                $dz = $targetZ - $currentPos->z;
                $distToTarget = sqrt($dx * $dx + $dz * $dz);

                if ($distToTarget > 0.3) {
                    $speed = min(0.08, $distToTarget * 0.1);
                    $moveX = ($dx / $distToTarget) * $speed;
                    $moveZ = ($dz / $distToTarget) * $speed;
                    $moveY = $this->motion->y;
                    if ($this->isCollidedHorizontally && $this->onGround) {
                        $moveY = 0.38;
                    }
                    $this->motion = new Vector3($moveX, $moveY, $moveZ);
                    $this->setRotation(rad2deg(atan2(-$moveX, $moveZ)), 0.0);
                } else {
                    $this->motion = new Vector3(0, $this->motion->y, 0);
                    $this->setRotation($ownerYaw, 0.0);
                }
            }
        }

        if ($currentTick % 20 === 0) {
            $this->updatePetNameTag($owner);
        }

        return true;
    }

    public function attack(EntityDamageEvent $source): void
    {
        $source->cancel();

        if ($source instanceof EntityDamageByEntityEvent) {
            $damager = $source->getDamager();
            if ($damager instanceof FrostPlayer && $damager->getUniqueId()->toString() === $this->ownerUuid) {
                new PetMenu($damager);
            }
        }
    }

    public function canBeMovedByCurrents(): bool
    {
        return false;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.5, 0.5, 0.3);
    }

    protected function getInitialGravity(): float
    {
        return 0.08;
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.02;
    }
}
