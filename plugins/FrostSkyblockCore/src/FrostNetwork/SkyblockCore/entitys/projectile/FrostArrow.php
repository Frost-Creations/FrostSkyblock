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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Skeleton;
use FrostNetwork\SkyblockCore\events\entity\EntityAttackPlayer;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\block\Block;
use pocketmine\block\RedstoneLamp;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Projectile;
use pocketmine\event\entity\EntityItemPickupEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\item\VanillaItems;
use pocketmine\math\RayTraceResult;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\EntityEventBroadcaster;
use pocketmine\network\mcpe\NetworkBroadcastUtils;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\player\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\world\sound\ArrowHitSound;

class FrostArrow extends Projectile
{
    public const PICKUP_NONE = 0;
    public const PICKUP_ANY = 1;
    public const PICKUP_CREATIVE = 2;
    public const TAG_CRIT = 'crit'; // TAG_Byte

    private const TAG_PICKUP = 'pickup'; // TAG_Byte
    private const TAG_LIFE = 'life'; // TAG_Short

    protected int $pickupMode = self::PICKUP_ANY;
    protected float $punchKnockback = 0.0;
    protected int $collideTicks = 0;
    protected bool $critical = false;

    public function __construct(Location $location, ?Entity $shootingEntity, ?CompoundTag $nbt = null, protected float $damage = 0)
    {
        parent::__construct($location, $shootingEntity, $nbt);
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::ARROW;
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();
        $nbt->setByte(self::TAG_PICKUP, $this->pickupMode);
        $nbt->setByte(self::TAG_CRIT, $this->critical ? 1 : 0);
        $nbt->setShort(self::TAG_LIFE, $this->collideTicks);

        return $nbt;
    }

    public function isCritical(): bool
    {
        return $this->critical;
    }

    public function setCritical(bool $value = true): void
    {
        $this->critical = $value;
        $this->networkPropertiesDirty = true;
    }

    public function getResultDamage(): int
    {
        $base = (int) ceil($this->motion->length() * parent::getResultDamage());
        if ($this->isCritical()) {
            return $base + mt_rand(0, (int) ($base / 2) + 1);
        }

        return $base;
    }

    public function getPunchKnockback(): float
    {
        return $this->punchKnockback;
    }

    public function setPunchKnockback(float $punchKnockback): void
    {
        $this->punchKnockback = $punchKnockback;
    }

    public function getPickupMode(): int
    {
        return $this->pickupMode;
    }

    public function setPickupMode(int $pickupMode): void
    {
        $this->pickupMode = $pickupMode;
    }

    public function onCollideWithPlayer(Player $player): void
    {
        if (null === $this->blockHit) {
            return;
        }

        $item = VanillaItems::ARROW();
        $playerInventory = match (true) {
            !$player->hasFiniteResources() => null, // arrows are not picked up in creative
            $player->getOffHandInventory()->getItem(0)->canStackWith($item) && $player->getOffHandInventory()->canAddItem($item) => $player->getOffHandInventory(),
            $player->getInventory()->canAddItem($item) => $player->getInventory(),
            default => null
        };

        $ev = new EntityItemPickupEvent($player, $this, $item, $playerInventory);
        if ($player->hasFiniteResources() && null === $playerInventory) {
            $ev->cancel();
        }
        if (self::PICKUP_NONE === $this->pickupMode || (self::PICKUP_CREATIVE === $this->pickupMode && !$player->isCreative())) {
            $ev->cancel();
        }

        $ev->call();
        if ($ev->isCancelled()) {
            return;
        }

        NetworkBroadcastUtils::broadcastEntityEvent(
            $this->getViewers(),
            fn (EntityEventBroadcaster $broadcaster, array $recipients) => $broadcaster->onPickUpItem($recipients, $player, $this)
        );

        $ev->getInventory()?->addItem($ev->getItem());
        $this->flagForDespawn();
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.25, 0.25);
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.01;
    }

    protected function getInitialGravity(): float
    {
        return 0.05;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->pickupMode = $nbt->getByte(self::TAG_PICKUP, self::PICKUP_ANY);
        $this->critical = 1 === $nbt->getByte(self::TAG_CRIT, 0);
        $this->collideTicks = $nbt->getShort(self::TAG_LIFE, $this->collideTicks);
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        if ($this->closed) {
            return false;
        }

        $hasUpdate = parent::entityBaseTick($tickDiff);

        if (null !== $this->blockHit) {
            $this->collideTicks += $tickDiff;
            if ($this->collideTicks > 1200) {
                $this->flagForDespawn();
                $hasUpdate = true;
            }
        } else {
            $this->collideTicks = 0;
        }

        return $hasUpdate;
    }

    protected function onHit(ProjectileHitEvent $event): void
    {
        $this->setCritical(false);
        $this->broadcastSound(new ArrowHitSound());
    }

    protected function onHitBlock(Block $blockHit, RayTraceResult $hitResult): void
    {
        parent::onHitBlock($blockHit, $hitResult);

        if ($blockHit instanceof RedstoneLamp) {
            $blockHit->setLit(true);
            $blockHit->getPosition()->getWorld()->setBlock($blockHit->getPosition(), $blockHit);
            $this->flagForDespawn();
            Main::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($blockHit): void {
                $blockHit->setLit(false);
                $blockHit->getPosition()->getWorld()->setBlock($blockHit->getPosition(), $blockHit);
            }), 70);
        }
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setGenericFlag(EntityMetadataFlags::CRITICAL, $this->critical);
    }

    protected function onHitEntity(Entity $entityHit, RayTraceResult $hitResult): void
    {
        if ($this->punchKnockback > 0) {
            $horizontalSpeed = \sqrt($this->motion->x ** 2 + $this->motion->z ** 2);
            if ($horizontalSpeed > 0) {
                $multiplier = $this->punchKnockback * 0.6 / $horizontalSpeed;
                $entityHit->setMotion($entityHit->getMotion()->add($this->motion->x * $multiplier, 0.1, $this->motion->z * $multiplier));
            }
        }

        $owingEntity = $this->getOwningEntity();
        if ($entityHit instanceof Mob && $owingEntity instanceof FrostPlayer) {
            $damage = $this->damage;

            if (!API::isHubServer()) {
                if ($owingEntity->getCurrentProfileID() !== $owingEntity->getWorld()->getFolderName()) {
                    return;
                }
            }

            $strength = $owingEntity->getSession()->getStrength();
            $formula = ($damage + 5) * (1 + ($strength / 100));
            $crit = false;

            if (random_int(1, 100) <= $owingEntity->getSession()->getCritChance()) {
                $crit = true;

                $formula *= (1 + max(1, $owingEntity->getSession()->getCritDamage()) / 100);
            }

            $ev = new playerAttackEntity($owingEntity, $entityHit, $formula, $crit);
            $ev->setProjectile($this);
            $ev->call();
        }

        if ($entityHit instanceof FrostPlayer && $owingEntity instanceof Skeleton) {
            if (!API::isHubServer()) {
                if ($entityHit->getCurrentProfileID() !== $entityHit->getWorld()->getFolderName()) {
                    return;
                }
            }

            $ev = new EntityAttackPlayer($owingEntity, $entityHit, $this->getResultDamage() + $this->damage);
            $ev->call();
        }

        if ($this->despawnsOnEntityHit()) {
            $this->flagForDespawn();
        }
    }
}
