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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\LookAtEntityGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\MeleeAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\HurtByTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\WaterAvoidingRandomStrollGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\MobType;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living as PMLiving;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\player\Player;

class Endermite extends Monster
{
    public const MAX_LIFE = 2400;
    private const TAG_LIFE = 'Lifetime';

    public static function getNetworkTypeId(): string
    {
        return EntityIds::ENDERMITE;
    }

    public function getName(): string
    {
        return 'Endermite';
    }

    public function getMobType(): MobType
    {
        return MobType::ARTHROPOD();
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setInt(self::TAG_LIFE, $this->ticksLived);

        return $nbt;
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.25;
    }

    public function getMaxLifeTime(): int
    {
        return self::MAX_LIFE;
    }

    public function getXpDropAmount(): int
    {
        if ($this->hasBeenDamagedByPlayer()) {
            return 3;
        }

        return 0;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.3, 0.4);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(1, new FloatGoal($this));
        // TODO: powder snow climb goal
        $this->goalSelector->addGoal(2, new MeleeAttackGoal($this, 1, false));
        $this->goalSelector->addGoal(3, new WaterAvoidingRandomStrollGoal($this, 1));
        $this->goalSelector->addGoal(7, new LookAtEntityGoal($this, Player::class, 8));
        $this->goalSelector->addGoal(8, new RandomLookAroundGoal($this));

        $this->targetSelector->addGoal(1, (new HurtByTargetGoal($this))->setAlertOthers());
        $this->targetSelector->addGoal(2, new NearestAttackableGoal($this, PMLiving::class, NearestAttackableGoal::DEFAULT_RANDOM_INTERVAL, true, false, fn (PMLiving $e) => $e instanceof Player || $e instanceof Enderman));
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        $this->ticksLived = $nbt->getInt(self::TAG_LIFE, 0);

        parent::initEntity($nbt);
    }

    protected function initProperties(): void
    {
        parent::initProperties();

        $this->setAttackDamage(2);
    }

    // TODO: spawn rules code
}
