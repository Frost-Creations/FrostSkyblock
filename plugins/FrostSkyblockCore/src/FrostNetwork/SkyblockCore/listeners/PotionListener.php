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

namespace FrostNetwork\SkyblockCore\listeners;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\color\Color;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\entity\Living;
use pocketmine\entity\projectile\SplashPotion as SplashPotionEntity;
use pocketmine\event\entity\ProjectileHitEntityEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\entity\ProjectileLaunchEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerItemConsumeEvent;
use pocketmine\item\Potion;
use pocketmine\world\particle\PotionSplashParticle;
use pocketmine\world\sound\PotionSplashSound;

class PotionListener implements Listener
{
    /** @var array<int, array{tier: int, duration: int}> */
    private static array $splashData = [];

    public function onItemConsume(PlayerItemConsumeEvent $event): void
    {
        $item = $event->getItem();
        if (!$item instanceof Potion) {
            return;
        }

        $tier = $item->getNamedTag()->getInt('haste_tier', 0);
        if ($tier <= 0) {
            return;
        }

        $duration = max(1, $item->getNamedTag()->getInt('haste_duration', 180));
        $player = $event->getPlayer();

        Utils::executeLater(function () use ($player, $tier, $duration): void {
            if (!$player->isOnline()) {
                return;
            }

            $player->getEffects()->remove(VanillaEffects::STRENGTH());
            $player->getEffects()->add(new EffectInstance(
                VanillaEffects::HASTE(),
                $duration * 20,
                $tier - 1,
                true,
                true
            ));

            if ($player instanceof FrostPlayer) {
                $romanTier = Utils::roman($tier);
                $miningSpeed = 50 * $tier;
                $player->sendMessage("§a§lPOTION! §r§7You received §eHaste {$romanTier} §7(+{$miningSpeed} Mining Speed) for " . Utils::formatTime($duration) . ".");
            }
        }, 1);
    }

    public function onProjectileLaunch(ProjectileLaunchEvent $event): void
    {
        $entity = $event->getEntity();
        if (!$entity instanceof SplashPotionEntity) {
            return;
        }

        $shooter = $entity->getOwningEntity();
        if ($shooter instanceof Living) {
            $item = $shooter->getInventory()->getItemInHand();
            $tier = $item->getNamedTag()->getInt('haste_tier', 0);
            if ($tier > 0) {
                $duration = max(1, $item->getNamedTag()->getInt('haste_duration', 180));
                self::$splashData[$entity->getId()] = [
                    'tier' => $tier,
                    'duration' => $duration,
                ];
            }
        }
    }

    public function onProjectileHit(ProjectileHitEvent $event): void
    {
        $entity = $event->getEntity();
        if (!$entity instanceof SplashPotionEntity) {
            return;
        }

        $data = self::$splashData[$entity->getId()] ?? null;
        unset(self::$splashData[$entity->getId()]);

        if ($data === null) {
            return;
        }

        $tier = $data['tier'];
        $durationSeconds = max(1, $data['duration']);
        $radius = 4.0;
        $baseDurationTicks = $durationSeconds * 20;

        $world = $entity->getWorld();
        $location = $entity->getLocation();

        $world->addParticle($location, new PotionSplashParticle(new Color(255, 255, 100)));
        $world->addSound($location, new PotionSplashSound());

        foreach ($world->getCollidingEntities($entity->getBoundingBox()->expandedCopy($radius, $radius, $radius), $entity) as $target) {
            if ($target instanceof Living) {
                $distanceSquared = $target->getEyePos()->distanceSquared($location);
                if ($distanceSquared > ($radius * $radius)) {
                    continue;
                }

                $distanceMultiplier = 1.0 - (sqrt($distanceSquared) / $radius);
                if ($event instanceof ProjectileHitEntityEvent && $target === $event->getEntityHit()) {
                    $distanceMultiplier = 1.0;
                }

                $newDuration = (int) round($baseDurationTicks * 0.75 * $distanceMultiplier);
                if ($newDuration < 20) {
                    continue;
                }

                Utils::executeLater(function () use ($target, $tier, $newDuration): void {
                    if (!$target->isAlive()) {
                        return;
                    }

                    $target->getEffects()->remove(VanillaEffects::STRENGTH());
                    $target->getEffects()->add(new EffectInstance(
                        VanillaEffects::HASTE(),
                        $newDuration,
                        $tier - 1,
                        true,
                        true
                    ));

                    if ($target instanceof FrostPlayer) {
                        $romanTier = Utils::roman($tier);
                        $miningSpeed = 50 * $tier;
                        $seconds = (int) round($newDuration / 20);
                        $target->sendMessage("§a§lSPLASH POTION! §r§7You received §eHaste {$romanTier} §7(+{$miningSpeed} Mining Speed) for " . Utils::formatTime($seconds) . ".");
                    }
                }, 1);
            }
        }
    }
}
