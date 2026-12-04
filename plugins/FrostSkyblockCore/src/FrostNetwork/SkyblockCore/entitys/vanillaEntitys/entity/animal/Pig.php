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
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\BreedGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FollowParentGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\LookAtEntityGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\PanicGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\TemptGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\WaterAvoidingRandomStrollGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ItemSteerable;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Saddleable;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\utils\ItemSet;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\player\Player;

class Pig extends Animal implements ItemSteerable, Saddleable
{
    private const TAG_SADDLED = 'Saddled'; // TAG_Byte

    protected bool $saddled = false;

    public static function FOOD_ITEMS(): ItemSet
    {
        return (new ItemSet())->add(
            VanillaItems::CARROT(),
            VanillaItems::BEETROOT(),
            VanillaItems::POTATO()
        );
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::PIG;
    }

    public function getName(): string
    {
        return 'Pig';
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setByte(self::TAG_SADDLED, $this->isSaddled() ? 1 : 0);

        return $nbt;
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.25;
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        // TODO: saddle logic

        return parent::onInteract($player, $clickPos);
    }

    public function getBreedOffspring(AgeableMob $partner): Pig
    {
        return new Pig($this->getLocation());
    }

    public function saddle(): void
    {
        // TODO!
    }

    public function setSaddled(bool $saddled = true): void
    {
        $this->saddled = $saddled;

        $this->networkPropertiesDirty = true;
    }

    public function isSaddled(): bool
    {
        return $this->saddled;
    }

    public function canBeSaddled(): bool
    {
        return !$this->isBaby() && !$this->isSaddled();
    }

    public function isSteerItem(): bool
    {
        return false; // TODO!
    }

    public function boost(): bool
    {
        return false; // TODO!
    }

    public function getDrops(): array
    {
        $drops = [];
        if (!$this->isBaby()) {
            $drops[] = ($this->shouldDropCookedItems() ? VanillaItems::COOKED_PORKCHOP() : VanillaItems::RAW_PORKCHOP())->setCount(\mt_rand(1, 3));
        }

        return $drops;
    }

    public function isFood(Item $item): bool
    {
        return self::FOOD_ITEMS()->contains($item);
    }

    public function onLightningBoltHit(): bool
    {
        // TODO!
        return parent::onLightningBoltHit();
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.9, 0.9, 0.765);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(0, new FloatGoal($this));
        $this->goalSelector->addGoal(1, new PanicGoal($this, 1.25));
        $this->goalSelector->addGoal(2, new BreedGoal($this, 1));
        // TOOD: carrot on a stick tempt
        $this->goalSelector->addGoal(3, new TemptGoal($this, 1.2, self::FOOD_ITEMS(), false));
        $this->goalSelector->addGoal(4, new FollowParentGoal($this, 1.1));
        $this->goalSelector->addGoal(5, new WaterAvoidingRandomStrollGoal($this, 1));
        $this->goalSelector->addGoal(6, new LookAtEntityGoal($this, Player::class, 6));
        $this->goalSelector->addGoal(7, new RandomLookAroundGoal($this));
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->saddled = 0 !== $nbt->getByte(self::TAG_SADDLED, 0);
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setGenericFlag(EntityMetadataFlags::SADDLED, $this->isSaddled());
    }
}
