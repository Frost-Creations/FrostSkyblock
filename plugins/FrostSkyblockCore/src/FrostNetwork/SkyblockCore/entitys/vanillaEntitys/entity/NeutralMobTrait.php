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

use pocketmine\entity\Entity;
use pocketmine\entity\Human;
use pocketmine\entity\Living as PMLiving;
use pocketmine\event\entity\EntityDamageByEntityEvent;

trait NeutralMobTrait
{
    abstract public function getTargetEntity(): ?Entity;

    abstract public function setTargetEntity(?Entity $target): void;

    abstract public function setLastDamageByEntity(?EntityDamageByEntityEvent $type): void;

    abstract public function getRemainingAngerTime(): int;

    abstract public function setRemainingAngerTime(int $ticks): void;

    abstract public function startAngerTimer(): void;

    public function updateAnger(bool $value): void
    {
        $target = $this->getTargetEntity();
        if (null !== $target && !$target->isAlive()) {
            $this->stopBeingAngry();
        } else {
            if (!$this->isAngry() && null !== $target) {
                $this->startAngerTimer();
            }

            if ($this->isAngry() && (null === $target || $target instanceof Human || !$value)) {
                $this->setRemainingAngerTime($this->getRemainingAngerTime() - 1);
                if (0 === $this->getRemainingAngerTime()) {
                    $this->stopBeingAngry();
                }
            }
        }
    }

    public function isAngryAt(Entity $entity): bool
    {
        if (!$entity instanceof PMLiving || !$this->canAttack($entity)) {
            return false;
        }

        return $this->getTargetEntityId() === $entity->getId();
    }

    public function isAngry(): bool
    {
        return $this->getRemainingAngerTime() > 0;
    }

    public function stopBeingAngry(): void
    {
        $this->setLastDamageByEntity(null);
        $this->setTargetEntity(null);
        $this->setRemainingAngerTime(0);
    }
}
