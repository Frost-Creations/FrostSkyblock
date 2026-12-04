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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\behavior;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\memory\MemoryModuleType;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\memory\WalkTarget;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\entity\Entity;
use pocketmine\entity\Living as PMLiving;
use pocketmine\item\Item;
use pocketmine\item\Releasable;
use pocketmine\world\Position;

class BehaviorUtils
{
    public static function lockGazeAndWalkToEachOther(Living $entity1, Living $entity2, float $speedModifier): void
    {
        self::lookAtEachOther($entity1, $entity2);
        self::setWalkAndLookTargetMemoriesToEachOther($entity1, $entity2, $speedModifier);
    }

    public static function lookAtEntity(Living $entity, PMLiving $target): void
    {
        $entity->getBrain()->setMemory(MemoryModuleType::LOOK_TARGET(), new EntityTracker($target, true));
    }

    public static function setWalkToEntityAndLookTargetMemories(Living $entity, Entity $target, float $speedModifier, int $closeEnoughDist): void
    {
        $walkTarget = new WalkTarget(new EntityTracker($target, false), $speedModifier, $closeEnoughDist);
        $entity->getBrain()->setMemory(MemoryModuleType::LOOK_TARGET(), new EntityTracker($target, true));
        $entity->getBrain()->setMemory(MemoryModuleType::WALK_TARGET(), $walkTarget);
    }

    public static function setWalkToPositionAndLookTargetMemories(Living $entity, Position $target, float $speedModifier, int $closeEnoughDist): void
    {
        $walkTarget = new WalkTarget(new PositionTracker($target), $speedModifier, $closeEnoughDist);
        $entity->getBrain()->setMemory(MemoryModuleType::LOOK_TARGET(), new PositionTracker($target));
        $entity->getBrain()->setMemory(MemoryModuleType::WALK_TARGET(), $walkTarget);
    }

    public static function dropItem(Living $entity, Item $item): void
    {
        $entity->getWorld()->dropItem($entity->getLocation()->add(0, $entity->getEyeHeight() - 0.3, 0), $item, $entity->getDirectionVector()->multiply(0.4), 40);
    }

    public static function isWithinAttackRange(Mob $mob, PMLiving $target, int $range): bool
    {
        $item = $mob->getInventory()->getMainHand();
        if ($item instanceof Releasable && $mob->canUseReleasable($item)) {
            return $mob->getLocation()->distanceSquared($target->getLocation()) < (EntityUtils::getDefaultProjectileRange($item) - $range) ** 2;
        }

        return self::isWithinMeleeAttackRange($mob, $target);
    }

    public static function isWithinMeleeAttackRange(Mob $mob, PMLiving $target): bool
    {
        $distanceSquared = $mob->getLocation()->distanceSquared($target->getLocation());
        $maximumMeleeAttackDistance = ($mob->getSize()->getWidth() * 2) ** 2 + $target->getSize()->getWidth();

        return $distanceSquared <= $maximumMeleeAttackDistance;
    }

    public static function canSee(Living $entity, PMLiving $target): bool
    {
        $brain = $entity->getBrain();
        if ($brain->hasMemoryValue(MemoryModuleType::VISIBLE_LIVING_ENTITIES())) {
            $value = $brain->getMemory(MemoryModuleType::VISIBLE_LIVING_ENTITIES());
            if (null !== $value && \is_array($value)) {
                return isset($value[$target->getId()]);
            }
        }

        return false;
    }

    private static function lookAtEachOther(Living $entity1, Living $entity2): void
    {
        self::lookAtEntity($entity1, $entity2);
        self::lookAtEntity($entity2, $entity1);
    }

    private static function setWalkAndLookTargetMemoriesToEachOther(Living $entity1, Living $entity2, float $speedModifier): void
    {
        $closeEnoughDist = 2;
        self::setWalkToEntityAndLookTargetMemories($entity1, $entity2, $speedModifier, $closeEnoughDist);
        self::setWalkToEntityAndLookTargetMemories($entity2, $entity1, $speedModifier, $closeEnoughDist);
    }
}
