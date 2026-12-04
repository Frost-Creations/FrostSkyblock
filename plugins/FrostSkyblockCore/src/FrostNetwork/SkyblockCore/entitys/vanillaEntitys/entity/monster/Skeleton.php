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
use FrostNetwork\SkyblockCore\entitys\projectile\FrostArrow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RangedAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\HurtByTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\WaterAvoidingRandomStrollGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\EntityShootSound;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\item\VanillaItems;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\player\Player;

class Skeleton extends Monster
{
    protected int $lastArrowShootTick = 0;
    protected int $arrowCooldownTicks = 40;

    public static function getNetworkTypeId(): string
    {
        return EntityIds::SKELETON;
    }

    public function getName(): string
    {
        return 'Skeleton';
    }

    public function isSunSensitive(): bool
    {
        return true;
    }

    public function performRangedAttack(Entity $target, float $force): void
    {
        $currentTick = $this->getWorld()->getTime();

        if ($currentTick - $this->lastArrowShootTick < $this->arrowCooldownTicks) {
            return;
        }

        if (null === $this || $this->isClosed()) {
            return;
        }

        $this->lastArrowShootTick = $currentTick;

        $eyePos = $this->getEyePos();
        $arrow = new FrostArrow(
            Location::fromObject(
                $eyePos,
                $this->getWorld(),
                ($this->getLocation()->yaw > 180 ? 360 : 0) - $this->getLocation()->yaw,
                -$this->getLocation()->pitch
            ),
            $this,
            null,
            $this->getAttackDamage()
        );

        $targetPos = $target->getEyePos();
        $delta = $targetPos->subtractVector($eyePos);
        $delta->y += sqrt($delta->x ** 2 + $delta->z ** 2) * 0.2;

        $arrow->setMotion($delta->normalize()->multiply($force * 1.5));
        $arrow->spawnToAll();

        $this->broadcastSound(new EntityShootSound($this));
    }

    public function getDrops(): array
    {
        $drops = parent::getDrops();
        $item = API::getItem(CustomItemIds::COINS);
        $item->getNamedTag()->setString('value', (string) \mt_rand(1, 100));

        $drops[] = VanillaItems::BONE()->setCount(\mt_rand(0, 2));
        $drops[] = VanillaItems::ARROW()->setCount(\mt_rand(0, 2));
        $drops[] = $item;

        return $drops;
    }

    public function getXpDropAmount(): int
    {
        if ($this->hasBeenDamagedByPlayer()) {
            return 5 + (count($this->getArmorInventory()->getContents()) * \mt_rand(1, 3));
        }

        return 0;
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.25;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.9, 0.6, 1.71);
    }

    protected function initProperties(): void
    {
        parent::initProperties();

        $this->baseHealth = 20;
        $this->baseAttackDamage = 7;
        $this->setFollowRange(16);

        $this->getInventory()->setItemInHand(VanillaItems::BOW());
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(1, new FloatGoal($this));
        $this->goalSelector->addGoal(2, new RangedAttackGoal($this, 1.0, 20, 15, 10));
        $this->goalSelector->addGoal(6, new WaterAvoidingRandomStrollGoal($this, 1));
        $this->goalSelector->addGoal(7, new RandomLookAroundGoal($this));

        $this->targetSelector->addGoal(1, new HurtByTargetGoal($this));
        $this->targetSelector->addGoal(2, new NearestAttackableGoal(entity: $this, targetType: Player::class, mustSee: true));
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);
    }
}
