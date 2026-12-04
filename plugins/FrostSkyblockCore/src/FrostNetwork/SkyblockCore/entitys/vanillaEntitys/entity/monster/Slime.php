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

use Closure;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\data\bedrock\SlimeTypeIdMap;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\slime\SlimeAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\slime\SlimeFloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\slime\SlimeKeepOnJumpingGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\slime\SlimeRandomDirectionGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\MobCategory;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\slime\SlimeMoveControl;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\slime\SlimeType;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\player\Player;

class Slime extends Mob implements Enemy
{
    private const BOUNCE_METADATA_PROPERTY = 24; // byte
    private const BOUNCE_SQUISH = 1;
    private const BOUNCE_STRETCH = 2;

    private const TAG_TYPE = 'Variant'; // TAG_Int

    protected float $jumpVelocity = 0.52;

    protected SlimeType $type;

    protected bool $jumping = false;

    /** @phpstan-var Closure(Living) : bool */
    protected \Closure $attackableValidator;

    public static function getNetworkTypeId(): string
    {
        return EntityIds::SLIME;
    }

    public function getName(): string
    {
        return 'Slime';
    }

    public function getMobCategory(): MobCategory
    {
        return MobCategory::MONSTER();
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setInt(self::TAG_TYPE, SlimeTypeIdMap::getInstance()->toId($this->type));

        return $nbt;
    }

    public function getMoveControl(): SlimeMoveControl
    {
        // @var SlimeMoveControl
        return $this->moveControl;
    }

    public function getDefaultMovementSpeed(): float
    {
        return $this->type->getMovementSpeed();
    }

    public function shouldDespawnInPeaceful(): bool
    {
        return $this->type->getAttackDamage() > 0;
    }

    public function getType(): SlimeType
    {
        return $this->type;
    }

    /**
     * @return $this
     */
    public function setType(SlimeType $type): self
    {
        if (!isset($this->type) || !$type->equals($this->type)) {
            $this->type = $type;
            $this->recalculateTypeProperties();
        }

        return $this;
    }

    /**
     * @phpstan-return Closure(Living) : bool
     */
    public function getAttackableValidator(): \Closure
    {
        return $this->attackableValidator;
    }

    public function getJumpDelay(): int
    {
        return $this->random->nextBoundedInt(20) + 10;
    }

    public function jump(): void
    {
        $this->jumping = true;
        $this->networkPropertiesDirty = true;

        parent::jump();
    }

    public function isJumping(): bool
    {
        return $this->jumping;
    }

    public function getDrops(): array
    {
        $dropsGenerator = $this->type->getDropsGenerator();
        if (null !== $dropsGenerator) {
            return $dropsGenerator();
        }

        return [];
    }

    public function getXpDropAmount(): int // TODO!
    {
        if ($this->hasBeenDamagedByPlayer()) {
            return (int) $this->type->getScale();
        }

        return 0;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        if (isset($this->type)) {
            $scale = $this->type->getScale();
        } else {
            $scale = 4;
        }

        return new EntitySizeInfo($scale * 0.52, $scale * 0.52);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(1, new SlimeFloatGoal($this));
        $this->goalSelector->addGoal(2, new SlimeAttackGoal($this));
        $this->goalSelector->addGoal(3, new SlimeRandomDirectionGoal($this));
        $this->goalSelector->addGoal(5, new SlimeKeepOnJumpingGoal($this));

        $this->attackableValidator = function (Living $entity): bool {
            return $entity instanceof Player; // TODO: Attack iron golems and snow golems.
        };
        $this->targetSelector->addGoal(1, new NearestAttackableGoal($this, Living::class, targetValidator: $this->attackableValidator));
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        $slimeType = SlimeTypeIdMap::getInstance()->fromId($nbt->getInt(self::TAG_TYPE, -1));
        if (null === $slimeType) {
            $slimeTypes = SlimeType::getAll();
            $slimeType = $slimeTypes[\array_rand($slimeTypes)];
        }
        $this->setType($slimeType);

        parent::initEntity($nbt);

        $this->moveControl = new SlimeMoveControl($this);
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setInt(EntityMetadataProperties::VARIANT, SlimeTypeIdMap::getInstance()->toId($this->type));
        if ($this->onGround) { // Only update bounce state when is on ground
            $properties->setByte(self::BOUNCE_METADATA_PROPERTY, $this->jumping ? self::BOUNCE_STRETCH : self::BOUNCE_SQUISH);
        }
    }

    protected function initProperties(): void
    {
        parent::initProperties();

        $this->recalculateTypeProperties();
    }

    protected function recalculateTypeProperties(): void
    {
        $this->setSize($this->getInitialSizeInfo());

        $this->setMaxHealth($this->type->getHealth());
        $this->setHealth($this->type->getHealth());
        $this->setMovementSpeed($this->getDefaultMovementSpeed());
        $this->setAttackDamage($this->type->getAttackDamage());
    }

    protected function onHitGround(): ?float
    {
        $this->jumping = false;
        $this->networkPropertiesDirty = true;

        return parent::onHitGround();
    }

    protected function onDeathUpdate(int $tickDiff): bool
    {
        $shouldDespawn = parent::onDeathUpdate($tickDiff);
        if ($shouldDespawn && ($slimeType = $this->type->getSplitType()) !== null) {
            $persistent = $this->isPersistent();

            $splitAmount = 2 + $this->random->nextBoundedInt(3);
            for ($i = 0; $i < $splitAmount; ++$i) {
                $slime = new Slime($this->getLocation());
                $slime->setType($slimeType);
                $slime->setPersistent($persistent);
                $slime->spawnToAll();
            }
        }

        return $shouldDespawn;
    }
}
