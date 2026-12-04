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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity;

use pocketmine\entity\Ageable;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\utils\Binary;

abstract class AgeableMob extends PathfinderMob implements Ageable
{
    public const STARTING_BABY_AGE = -24000;
    public const ADULT_AGE = 0;
    private const TAG_AGE = 'Age'; // TAG_Int

    protected int $age = self::ADULT_AGE;

    public static function getRandomStartAge(): int
    {
        if (1 === \mt_rand(1, 19)) { // 5% baby chance
            return self::STARTING_BABY_AGE;
        }

        return self::ADULT_AGE;
    }

    public static function getAgeUpWhenFeeding(int $currentAge): int
    {
        if ($currentAge < self::ADULT_AGE) {
            return (int) \min(-(self::STARTING_BABY_AGE / 10), -$currentAge);
        }

        return 0;
    }

    abstract public function getBreedOffspring(AgeableMob $partner): AgeableMob;

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setInt(self::TAG_AGE, Binary::signInt($this->getAge()));

        return $nbt;
    }

    public function canBreed(): bool
    {
        return false;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $currentAge = $this->getAge();
        $this->age = $age;

        $nowIsBaby = $currentAge >= self::ADULT_AGE && $age < self::ADULT_AGE;
        if ($nowIsBaby || ($currentAge < self::ADULT_AGE && $age >= self::ADULT_AGE)) {
            $this->reachedAgeBoundary();
            $this->setScale($nowIsBaby ? $this->getBabyScale() : 1);

            $this->networkPropertiesDirty = true;
        }
    }

    public function ageUp(int $ageAmount): void
    {
        $currentAge = $this->getAge();
        $currentAge += $ageAmount;

        if ($currentAge > self::ADULT_AGE) {
            $currentAge = self::ADULT_AGE;
        }
        $this->setAge($currentAge);
    }

    public function tickAi(): void
    {
        parent::tickAi();

        if ($this->isAlive()) {
            $currentAge = $this->getAge();
            if ($currentAge < self::ADULT_AGE) {
                $this->setAge(++$currentAge);
            } elseif ($currentAge > self::ADULT_AGE) {
                $this->setAge(--$currentAge);
            }
        }
    }

    public function reachedAgeBoundary(): void
    {
        // TODO: check if it is mounting something and leave the vehicle if it can no longer ride it.
    }

    public function isBaby(): bool
    {
        return $this->getAge() < self::ADULT_AGE;
    }

    public function setBaby(bool $value = true): void
    {
        $this->setAge($value ? self::STARTING_BABY_AGE : self::ADULT_AGE);
    }

    public function getBabyScale(): float
    {
        return 0.5;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->setAge($nbt->getInt(self::TAG_AGE, static::getRandomStartAge()));
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);
        $properties->setGenericFlag(EntityMetadataFlags::BABY, $this->isBaby());
    }

    // TODO: natural spawning logic
}
