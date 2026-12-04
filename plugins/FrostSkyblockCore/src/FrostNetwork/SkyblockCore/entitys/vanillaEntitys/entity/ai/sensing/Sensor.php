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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\sensing;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\memory\MemoryModuleType;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting\TargetingConditions;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\VanillaEntity;
use pocketmine\entity\Living as PMLiving;

abstract class Sensor
{
    private int $scanRate;

    private int $timeToTick;

    public function __construct(int $rate = 20)
    {
        $this->scanRate = $rate;
        $this->timeToTick = VanillaEntity::getInstance()->getRandom()->nextBoundedInt($rate);
    }

    public function tick(Living $entity): void
    {
        $timeToTick = $this->timeToTick - 1;
        $this->timeToTick = $timeToTick;
        if ($timeToTick <= 0) {
            $this->timeToTick = $this->scanRate;
            $this->doTick($entity);
        }
    }

    /**
     * @return MemoryModuleType[]
     */
    abstract public function requires(): array;

    public static function TARGET_CONDITIONS_IGNORE_INVISIBILITY_TESTING(): TargetingConditions
    {
        return new TargetingConditions(16, false, false, true, true);
    }

    public static function TARGET_CONDITIONS(): TargetingConditions
    {
        return new TargetingConditions(16, false, false, true, false);
    }

    abstract protected function doTick(Living $entity): void;

    protected function isEntityTargetable(Living $entity, PMLiving $target): bool
    {
        if ($entity->getBrain()->isMemoryValue(MemoryModuleType::ATTACK_TARGET(), $target)) {
            return self::TARGET_CONDITIONS_IGNORE_INVISIBILITY_TESTING()->test($entity, $target);
        }

        return self::TARGET_CONDITIONS()->test($entity, $target);
    }
}
