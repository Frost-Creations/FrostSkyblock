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
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\LeapAtTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\MeleeAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\HurtByTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\WaterAvoidingRandomStrollGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\navigation\WallClimberNavigation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\MobType;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\item\VanillaItems;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\player\Player;

class Spider extends Monster
{
    protected bool $isClimbing = false;

    public static function getNetworkTypeId(): string
    {
        return EntityIds::SPIDER;
    }

    public function getName(): string
    {
        return 'Spider';
    }

    public function getMobType(): MobType
    {
        return MobType::ARTHROPOD();
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.3;
    }

    public function createNavigation(): WallClimberNavigation
    {
        return new WallClimberNavigation($this);
    }

    public function getXpDropAmount(): int
    {
        return $this->hasBeenDamagedByPlayer() ? 5 : 0;
    }

    public function getDrops(): array
    {
        $drops = parent::getDrops();
        $item = API::getItem(CustomItemIds::COINS);
        $item->getNamedTag()->setString('value', (string) \mt_rand(1, 100));
        $drops[] = VanillaItems::STRING()->setCount(\mt_rand(0, 2)); // TODO: looting...
        $drops[] = $item;

        if ($this->hasBeenDamagedByPlayer()) {
            $drops[] = VanillaItems::SPIDER_EYE()->setCount(\mt_rand(0, 1)); // TODO: looting...
        }

        return $drops;
    }

    public function isClimbing(): bool
    {
        return $this->isClimbing;
    }

    public function setClimbing(bool $value): void
    {
        $this->isClimbing = $value;

        $this->networkPropertiesDirty = true;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.9, 1.4, 0.65);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(1, new FloatGoal($this));
        $this->goalSelector->addGoal(3, new LeapAtTargetGoal($this, 0.4));

        $this->goalSelector->addGoal(4, new class($this) extends MeleeAttackGoal {
            public function __construct(Spider $mob)
            {
                parent::__construct($mob, 1, true);
            }

            public function canUse(): bool
            {
                return parent::canUse(); // TODO: check there is no passenger controlling it
            }

            public function canContinueToUse(): bool
            {
                $lightMagicValue = $this->mob->getLightLevelDependentMagicValue();
                if ($lightMagicValue >= 0.5 && 0 === $this->mob->getRandom()->nextBoundedInt(100)) {
                    $this->mob->setTargetEntity(null);

                    return false;
                }

                return parent::canContinueToUse();
            }
        });

        $this->goalSelector->addGoal(5, new WaterAvoidingRandomStrollGoal($this, 0.8));
        $this->goalSelector->addGoal(8, new RandomLookAroundGoal($this));

        $this->targetSelector->addGoal(1, new HurtByTargetGoal($this));

        $this->targetSelector->addGoal(2, new class($this) extends NearestAttackableGoal {
            public function __construct(Spider $mob)
            {
                parent::__construct(entity: $mob, targetType: Player::class); // TODO: attack golems too!
            }

            public function canUse(): bool
            {
                return $this->entity->getLightLevelDependentMagicValue() >= 0.5 ? false : parent::canUse();
            }
        });
    }

    protected function initProperties(): void
    {
        parent::initProperties();
        $this->setAttackDamage(2);
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        if ($this->isCollidedHorizontally !== $this->isClimbing) {
            $this->setClimbing($this->isCollidedHorizontally);

            $hasUpdate = true;
        }

        return $hasUpdate;
    }

    protected function onClimbable(): bool
    {
        return $this->isClimbing;
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setGenericFlag(EntityMetadataFlags::WALLCLIMBING, $this->isClimbing);
        $properties->setGenericFlag(EntityMetadataFlags::CAN_CLIMB, true);
    }

    // TODO: riding and jokey stuff!

    // TODO: spawn rules code
}
