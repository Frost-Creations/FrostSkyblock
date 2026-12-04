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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\creeper\SwellGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\LookAtEntityGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\MeleeAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\HurtByTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\WaterAvoidingRandomStrollGoal;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Explosive;
use pocketmine\event\entity\EntityPreExplodeEvent;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\player\Player;
use pocketmine\utils\Binary;
use pocketmine\world\particle\HugeExplodeParticle;
use pocketmine\world\sound\ExplodeSound;
use pocketmine\world\sound\IgniteSound;

class Creeper extends Monster implements Explosive
{
    public const DEFAULT_FUSE_TICKS = 30;

    public const DEFAULT_EXPLOSION_RADIUS = 3;
    private const TAG_FUSE = 'Fuse'; // TAG_Byte
    private const TAG_IGNITED = 'IsFuseLit'; // TAG_Byte

    private const COMPONENT_GROUP_POWERED = 'minecraft:charged_creeper';
    private const COMPONENT_GROUP_FORCED_IGNITE = 'minecraft:forced_exploding';
    private const COMPONENT_GROUP_POWERED_FORCED_IGNITE = 'minecraft:forced_charged_exploding';

    protected bool $ignited = false;

    protected bool $powered = false;

    protected int $fuse = self::DEFAULT_FUSE_TICKS;

    protected bool $isSwelling = false;

    protected int $explosionRadius = self::DEFAULT_EXPLOSION_RADIUS;

    public static function getNetworkTypeId(): string
    {
        return EntityIds::CREEPER;
    }

    public function getName(): string
    {
        return 'Creeper';
    }

    public function saveNBT(): CompoundTag
    {
        // TODO: this is a hack and we are only saving the minimum for our implementation.
        if ($this->powered) {
            $this->componentGroups->add(self::COMPONENT_GROUP_POWERED);
        }
        if ($this->ignited) {
            $this->componentGroups->add(!$this->powered ? self::COMPONENT_GROUP_FORCED_IGNITE : self::COMPONENT_GROUP_POWERED_FORCED_IGNITE);
        }

        $nbt = parent::saveNBT();

        $nbt->setByte(self::TAG_FUSE, Binary::signByte($this->fuse));
        $nbt->setByte(self::TAG_IGNITED, $this->isSwelling ? 1 : 0);

        return $nbt;
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.2;
    }

    public function getMaxFallDistance(): int
    {
        $maxFallDistance = 3;
        if (null !== $this->getTargetEntityId()) {
            $maxFallDistance += (int) ($this->getHealth() - 1);
        }

        return $maxFallDistance;
    }

    public function isPowered(): bool
    {
        return $this->powered;
    }

    /**
     * @return $this
     */
    public function setPowered(bool $powered = true): self
    {
        $this->powered = $powered;
        $this->networkPropertiesDirty = true;

        return $this;
    }

    public function isSwelling(): bool
    {
        return $this->isSwelling;
    }

    public function setSwelling(bool $swelling = true): self
    {
        if (!$this->isSwelling && $swelling) {
            $this->broadcastSound(new IgniteSound());
        }

        $this->isSwelling = $swelling;
        $this->networkPropertiesDirty = true;

        return $this;
    }

    public function isIgnited(): bool
    {
        return $this->ignited;
    }

    /**
     * @return $this
     */
    public function setIgnited(bool $ignited = true): self
    {
        $this->ignited = $ignited;

        return $this;
    }

    public function getFuse(): int
    {
        return $this->fuse;
    }

    public function setFuse(int $fuse): void
    {
        $this->fuse = $fuse;
        $this->networkPropertiesDirty = true;
    }

    public function onLightningBoltHit(): bool
    {
        if (!$this->isPowered()) {
            $this->setPowered();

            return true;
        }

        return parent::onLightningBoltHit();
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        $item = $player->getInventory()->getItemInHand();
        if (ItemTypeIds::FLINT_AND_STEEL === $item->getTypeId() && !$this->isSwelling()) {
            $this->setIgnited();

            return true;
        }

        return parent::onInteract($player, $clickPos);
    }

    public function explode(): void
    {
        $ev = new EntityPreExplodeEvent($this, $this->explosionRadius * ($this->isPowered() ? 2 : 1));
        $ev->call();
        if (!$ev->isCancelled()) {
            $this->getWorld()->addParticle($this->getPosition()->asVector3(), new HugeExplodeParticle());
            $this->getWorld()->addSound($this->getPosition()->asVector3(), new ExplodeSound());
            $radius = 5;
            foreach ($this->getWorld()->getNearbyEntities($this->getBoundingBox()->expandedCopy($radius, $radius, $radius), $this) as $entity) {
                if ($entity instanceof FrostPlayer) {
                    $this->attackEntity($entity);
                }
            }
        }
    }

    public function getDrops(): array
    {
        $drops = [];
        $item = API::getItem(CustomItemIds::COINS);
        $item->getNamedTag()->setString('value', (string) \mt_rand(1, 100));
        $drops[] = VanillaItems::GUNPOWDER()->setCount(\mt_rand(0, 2));
        $drops[] = $item;

        return $drops;
    }

    public function getXpDropAmount(): int
    {
        return $this->hasBeenDamagedByPlayer() ? 5 : 0;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.8, 0.6, 1.62);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(1, new FloatGoal($this));
        $this->goalSelector->addGoal(2, new SwellGoal($this));
        // TODO: avoid ocelots and cats goal
        $this->goalSelector->addGoal(4, new MeleeAttackGoal($this, 1.25, false));
        $this->goalSelector->addGoal(5, new WaterAvoidingRandomStrollGoal($this, 1));
        $this->goalSelector->addGoal(6, new LookAtEntityGoal($this, Player::class, 8));
        $this->goalSelector->addGoal(6, new RandomLookAroundGoal($this));

        $this->targetSelector->addGoal(1, new NearestAttackableGoal($this, Player::class));
        $this->targetSelector->addGoal(2, new HurtByTargetGoal($this));
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->fuse = $nbt->getByte(self::TAG_FUSE, self::DEFAULT_FUSE_TICKS);
        $this->isSwelling = 0 !== $nbt->getByte(self::TAG_IGNITED, 0);

        $this->powered = $this->componentGroups->has(self::COMPONENT_GROUP_POWERED);
        $this->ignited = $this->componentGroups->has(self::COMPONENT_GROUP_FORCED_IGNITE) || $this->componentGroups->has(self::COMPONENT_GROUP_POWERED_FORCED_IGNITE);
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setInt(EntityMetadataProperties::FUSE_LENGTH, $this->fuse);

        $properties->setGenericFlag(EntityMetadataFlags::POWERED, $this->powered);
        $properties->setGenericFlag(EntityMetadataFlags::IGNITED, $this->isSwelling);
    }

    protected function initProperties(): void
    {
        parent::initProperties();
    }

    protected function onHitGround(): ?float
    {
        $newVerticalVelocity = parent::onHitGround();

        $this->fuse -= (int) ($this->fallDistance * 1.5);
        if ($this->fuse < 5) {
            $this->fuse = 5;
        }

        return $newVerticalVelocity;
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        $hasFuseUpdate = false;
        if (!$this->isFlaggedForDespawn()) {
            $oldFuse = $this->fuse;

            if ($this->isIgnited()) {
                $this->setSwelling();
            }

            if ($this->isSwelling) {
                if ($this->fuse <= 0) {
                    $this->fuse = 0;
                    $this->flagForDespawn();
                    $this->explode();
                }
                --$this->fuse;
            } else {
                $this->fuse = self::DEFAULT_FUSE_TICKS;
            }

            $hasFuseUpdate = $oldFuse !== $this->fuse;
            if ($hasFuseUpdate) {
                $this->networkPropertiesDirty = true;
            }
        }

        return $hasUpdate || $hasFuseUpdate;
    }
}
