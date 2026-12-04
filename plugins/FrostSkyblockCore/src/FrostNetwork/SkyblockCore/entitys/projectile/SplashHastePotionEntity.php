<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\entitys\projectile;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\color\Color;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\entity\Entity;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\event\entity\ProjectileHitEntityEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\world\particle\PotionSplashParticle;
use pocketmine\world\sound\PotionSplashSound;

class SplashHastePotionEntity extends Throwable
{
    private int $tier = 1;
    private int $duration = 180;

    public function __construct(Location $location, ?Entity $shootingEntity, int $tier = 1, int $durationSeconds = 180, ?CompoundTag $nbt = null)
    {
        $this->tier = max(1, $tier);
        $this->duration = max(1, $durationSeconds);
        parent::__construct($location, $shootingEntity, $nbt);
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::SPLASH_POTION;
    }

    protected function getInitialGravity(): float
    {
        return 0.05;
    }

    protected function onHit(ProjectileHitEvent $event): void
    {
        $particle = new PotionSplashParticle(new Color(255, 255, 100));
        $this->getWorld()->addParticle($this->location, $particle);
        $this->broadcastSound(new PotionSplashSound());

        $radius = 4.0;
        $tier = $this->tier;
        $baseDurationTicks = $this->duration * 20;

        foreach ($this->getWorld()->getCollidingEntities($this->boundingBox->expandedCopy($radius, $radius, $radius), $this) as $entity) {
            if ($entity instanceof Living) {
                $distanceSquared = $entity->getEyePos()->distanceSquared($this->location);
                if ($distanceSquared > ($radius * $radius)) {
                    continue;
                }

                $distanceMultiplier = 1.0 - (sqrt($distanceSquared) / $radius);
                if ($event instanceof ProjectileHitEntityEvent && $entity === $event->getEntityHit()) {
                    $distanceMultiplier = 1.0;
                }

                $newDuration = (int) round($baseDurationTicks * 0.75 * $distanceMultiplier);
                if ($newDuration < 20) {
                    continue;
                }

                $entity->getEffects()->add(new EffectInstance(
                    VanillaEffects::HASTE(),
                    $newDuration,
                    $tier - 1,
                    true,
                    true
                ));

                if ($entity instanceof FrostPlayer) {
                    $romanTier = Utils::roman($tier);
                    $miningSpeed = 50 * $tier;
                    $seconds = (int) round($newDuration / 20);
                    $entity->sendMessage("§a§lSPLASH POTION! §r§7You received §eHaste {$romanTier} §7(+{$miningSpeed} Mining Speed) for " . Utils::formatTime($seconds) . ".");
                }
            }
        }
    }

    public function getResultDamage(): int
    {
        return -1;
    }
}
