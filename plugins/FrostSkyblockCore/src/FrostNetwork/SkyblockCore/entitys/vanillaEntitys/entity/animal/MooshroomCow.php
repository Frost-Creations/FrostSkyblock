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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\data\bedrock\MooshroomCowTypeIdMap;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\AgeableMob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\utils\SuspiciousStewTypeFlowerMap;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\ConsumingItemAnimation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Shearable;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\MilkSuspiciouslySound;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\MooshroomCowConvertSound;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\ShearSound;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\data\bedrock\SuspiciousStewTypeIdMap;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\SuspiciousStewType;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\player\Player;
use pocketmine\world\particle\HugeExplodeParticle;
use pocketmine\world\particle\SmokeParticle;

class MooshroomCow extends Cow implements Shearable
{
    public const OFFSPRING_MUTATE_CHANCE = 1024;
    private const TAG_TYPE = 'Variant'; // TAG_Int
    private const TAG_SUSPICIOUS_STEW_TYPE = 'MarkVariant'; // TAG_Int

    protected MooshroomCowType $mooshroomType;

    protected ?SuspiciousStewType $stewType = null;

    public static function getNetworkTypeId(): string
    {
        return EntityIds::MOOSHROOM;
    }

    public static function getOffspringType(MooshroomCow $parent1, MooshroomCow $parent2): MooshroomCowType
    {
        $type1 = $parent1->getType();
        if (0 === \mt_rand(0, self::OFFSPRING_MUTATE_CHANCE)) {
            return $type1->equals(MooshroomCowType::BROWN()) ? MooshroomCowType::RED() : MooshroomCowType::BROWN();
        }

        return 0 === \mt_rand(0, 1) ? $type1 : $parent2->getType();
    }

    public function getName(): string
    {
        return 'Mooshroom';
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setInt(self::TAG_TYPE, MooshroomCowTypeIdMap::getInstance()->toId($this->mooshroomType));

        $stewId = -1;
        if (null !== $this->stewType) {
            $stewId = SuspiciousStewTypeIdMap::getInstance()->toId($this->stewType);
        }
        $nbt->setInt(self::TAG_SUSPICIOUS_STEW_TYPE, $stewId);

        return $nbt;
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        $item = $player->getInventory()->getItemInHand();
        if (ItemTypeIds::SHEARS === $item->getTypeId() && $this->isReadyForShearing()) {
            $this->shear();

            return true;
        }

        if (ItemTypeIds::BOWL === $item->getTypeId() && !$this->isBaby()) {
            if (null !== $this->stewType) {
                $result = VanillaItems::SUSPICIOUS_STEW()->setType($this->stewType);

                $this->setSuspiciousStewType(null);
            } else {
                $result = VanillaItems::MUSHROOM_STEW();
            }

            $this->broadcastSound(new MilkSuspiciouslySound());

            EntityUtils::transformItemInHand($player, $result);

            return true;
        }

        if (!$this->isBaby()
            && $this->mooshroomType->equals(MooshroomCowType::BROWN())
            && ($stewType = SuspiciousStewTypeFlowerMap::getInstance()->fromFlower($item->getBlock())) !== null
            && (null === $this->stewType || !$stewType->equals($this->stewType))
        ) {
            $this->setSuspiciousStewType($stewType);

            $this->broadcastAnimation(new ConsumingItemAnimation($this, $item));

            $size = $this->getSize();
            $this->getWorld()->addParticle($this->location->add(
                \lcg_value() / 2,
                $this->getSize()->getHeight(),
                \lcg_value() / 2,
            ), new SmokeParticle());

            EntityUtils::popItemInHand($player);

            return true;
        }

        return parent::onInteract($player, $clickPos);
    }

    /** @return $this */
    public function setType(MooshroomCowType $type): self
    {
        $this->mooshroomType = $type;
        $this->networkPropertiesDirty = true;

        return $this;
    }

    public function getType(): MooshroomCowType
    {
        return $this->mooshroomType;
    }

    /** @return $this */
    public function setSuspiciousStewType(?SuspiciousStewType $type): self
    {
        $this->stewType = $type;

        return $this;
    }

    public function getSuspiciousStewType(): ?SuspiciousStewType
    {
        return $this->stewType;
    }

    public function shear(): void
    {
        $this->broadcastSound(new ShearSound());

        $world = $this->getWorld();
        $position = $this->location->add(0, $this->getSize()->getHeight(), 0);

        $world->addParticle($position, new HugeExplodeParticle());

        // TODO: pocketmine doesn't allow spread the items, they are merged immediately :(
        $world->dropItem($position, $this->mooshroomType->getMushroom()->asItem()->setCount(5));

        $this->setSheared();
    }

    public function setSheared(bool $sheared = true): void
    {
        if ($sheared) {
            // Spawn a cow :P

            $cow = new Cow($this->location, $this->saveNBT());
            $cow->spawnToAll();

            $this->flagForDespawn();
        }
    }

    public function isSheared(): bool
    {
        return false;
    }

    public function isReadyForShearing(): bool
    {
        return $this->isAlive() && !$this->isBaby();
    }

    public function getBreedOffspring(AgeableMob $partner): MooshroomCow
    {
        $offspring = new MooshroomCow($this->getLocation());

        // @var MooshroomCow $partner
        $offspring->setType(static::getOffspringType($this, $partner));

        return $offspring;
    }

    public function onLightningBoltHit(): bool
    {
        $this->setType($this->mooshroomType->equals(MooshroomCowType::RED()) ? MooshroomCowType::BROWN() : MooshroomCowType::RED());
        if ($this->mooshroomType->equals(MooshroomCowType::RED())) {
            $this->setSuspiciousStewType(null);
        }

        $this->broadcastSound(new MooshroomCowConvertSound());

        return true;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->mooshroomType = MooshroomCowTypeIdMap::getInstance()->fromId($nbt->getInt(self::TAG_TYPE, -1)) ?? MooshroomCowType::RED();
        $this->stewType = SuspiciousStewTypeIdMap::getInstance()->fromId($nbt->getInt(self::TAG_SUSPICIOUS_STEW_TYPE, -1));
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setInt(EntityMetadataProperties::VARIANT, MooshroomCowTypeIdMap::getInstance()->toId($this->mooshroomType));
    }

    // TODO: natural spawning logic
}
