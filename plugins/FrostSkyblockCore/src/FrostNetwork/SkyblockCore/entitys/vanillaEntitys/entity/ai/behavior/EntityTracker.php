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
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use pocketmine\entity\Entity;
use pocketmine\entity\Living as PMLiving;
use pocketmine\math\Vector3;

class EntityTracker implements PosTracker
{
    protected Entity $target;

    protected bool $trackEyeHeight;

    public function __construct(Entity $target, bool $trackEyeHeight)
    {
        $this->target = $target;
        $this->trackEyeHeight = $trackEyeHeight;
    }

    public function getTarget(): Entity
    {
        return $this->target;
    }

    public function currentPosition(): Vector3
    {
        return $this->trackEyeHeight ? $this->target->getEyePos() : $this->target->getPosition();
    }

    public function currentBlockPosition(): Vector3
    {
        return $this->target->getPosition()->floor();
    }

    public function isVisibleBy(Living $entity): bool
    {
        if ($this->target instanceof PMLiving) {
            if (!$this->target->isAlive()) {
                return false;
            }

            $visibleEntitiesMemory = $entity->getBrain()->getMemory(MemoryModuleType::VISIBLE_LIVING_ENTITIES());

            return \is_array($visibleEntitiesMemory) && isset($visibleEntitiesMemory[$this->target->getId()]);
        }

        return true;
    }
}
