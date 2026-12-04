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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\AgeableMob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\BabyAnimalFeedAnimation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\BreedingAnimation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\ConsumingItemAnimation;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use IvanCraft623\Pathfinder\BlockPathType;
use pocketmine\block\BlockTypeIds;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\player\Player;
use pocketmine\utils\Binary;

abstract class Animal extends AgeableMob
{
    protected const PARENT_AGE_AFTER_BREEDING = 6000;
    private const TAG_IN_LOVE_TICKS = 'InLove'; // TAG_Int

    private int $inLoveTicks = 0;
    private ?Player $loveCauser = null;

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setInt(self::TAG_IN_LOVE_TICKS, Binary::signInt($this->inLoveTicks));

        return $nbt;
    }

    public function tickAi(): void
    {
        parent::tickAi();

        if (AgeableMob::ADULT_AGE !== $this->getAge()) {
            $this->inLoveTicks = 0;
        }

        if ($this->inLoveTicks > 0) {
            --$this->inLoveTicks;

            if (0 === $this->inLoveTicks % 16) {
                $this->broadcastAnimation(new BreedingAnimation($this));
            }
        }
    }

    public function getWalkTargetValue(Vector3 $position): float
    {
        return BlockTypeIds::GRASS === $this->getWorld()->getBlock($position)->getTypeId() ? 10 : 0;
        // TODO: If it is not grass calculate the value using light level
    }

    // TODO: natural spawning logic

    public function getAmbientSoundInterval(): float
    {
        return 12;
    }

    public function getXpDropAmount(): int
    {
        if (!$this->isBaby() && $this->hasBeenDamagedByPlayer()) {
            return \mt_rand(1, 3);
        }

        return 0;
    }

    public function isFood(Item $item): bool
    {
        return ItemTypeIds::WHEAT === $item->getTypeId();
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        $item = $player->getInventory()->getItemInHand();
        if ($this->isFood($item)) {
            $age = $this->getAge();
            if (AgeableMob::ADULT_AGE === $age && $this->canFallInLove()) {
                EntityUtils::popItemInHand($player);
                $this->setInLove($player);
                $this->setPersistent();

                $this->broadcastAnimation(new ConsumingItemAnimation($this, $item));

                return true;
            }

            if ($this->isBaby()) {
                EntityUtils::popItemInHand($player);
                $this->ageUp(static::getAgeUpWhenFeeding($age));
                $this->setPersistent();

                $this->broadcastAnimation(new BabyAnimalFeedAnimation($this));

                return true;
            }
        }

        return parent::onInteract($player, $clickPos);
    }

    public function canFallInLove(): bool
    {
        return $this->inLoveTicks <= 0;
    }

    public function setInLove(?Player $player = null): void
    {
        $this->inLoveTicks = 600;
        $this->loveCauser = $player;

        $this->networkPropertiesDirty = true;
    }

    public function isInLove(): bool
    {
        return $this->inLoveTicks > 0;
    }

    public function setInLoveTicks(int $ticks): void
    {
        $inLove = $this->isInLove();
        if ($inLove && $ticks <= 0 || !$inLove && $ticks > 0) {
            $this->networkPropertiesDirty = true;
        }

        $this->inLoveTicks = $ticks;
    }

    public function getInLoveTicks(): int
    {
        return $this->inLoveTicks;
    }

    public function getLoveCauser(): ?Player
    {
        return $this->loveCauser;
    }

    public function canMate(Animal $other): bool
    {
        if ($other === $this) {
            return false;
        }
        if ($other::class !== $this::class) {
            return false;
        }

        return $this->isInLove() && $other->isInLove();
    }

    public function spawnChildFromBreeding(Animal $partner): void
    {
        $offspring = $this->getBreedOffspring($partner);
        if (null !== $offspring) {
            $offspring->setBaby();
            $offspring->setPersistent();
            $offspring->spawnToAll();

            $this->finalizeSpawnChildFromBreeding($partner, $offspring);
        }
    }

    public function finalizeSpawnChildFromBreeding(Animal $partner, AgeableMob $offspring): void
    {
        foreach ([$this, $partner] as $parent) {
            $parent->setAge(self::PARENT_AGE_AFTER_BREEDING);
            $parent->setInLoveTicks(0);
        }

        $this->getWorld()->dropExperience($this->location, $this->random->nextBoundedInt(7) + 1);
    }

    protected function initProperties(): void
    {
        parent::initProperties();

        $this->setPathfindingMalus(BlockPathType::DANGER_FIRE, 16);
        $this->setPathfindingMalus(BlockPathType::DAMAGE_FIRE, -1);
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->inLoveTicks = $nbt->getInt(self::TAG_IN_LOVE_TICKS, 0);
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);
        $properties->setGenericFlag(EntityMetadataFlags::INLOVE, $this->inLoveTicks > 0);
    }
}
