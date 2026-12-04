<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\api\slayer\SlayerDrop;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\AtonedHorror;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\MinibossEntity;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\RevenantHorror;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\SlayerZombieEntity;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Monster;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\events\slayer\SlayerBossKillEvent;
use FrostNetwork\SkyblockCore\events\slayer\SlayerBossSpawnEvent;
use FrostNetwork\SkyblockCore\events\slayer\SlayerLevelUpEvent;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Entity;
use pocketmine\entity\Location;
use pocketmine\entity\object\PrimedTNT;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\event\entity\EntityExplodeEvent;
use pocketmine\event\entity\EntityPreExplodeEvent;
use pocketmine\event\Listener;
use pocketmine\item\VanillaItems;

class SlayerListener implements Listener
{
    /**
     * @priority MONITOR
     */
    public function onPlayerAttackEntity(playerAttackEntity $event): void
    {
        $player = $event->getPlayer();
        $entity = $event->getEntity();

        if (!$player->isOnline() || $entity->isClosed()) {
            return;
        }

        if ($entity->getHealth() <= 0) {
            if ($entity instanceof SlayerZombieEntity) {
                if (!isset($entity->bossKilledProcessed)) {
                    $entity->bossKilledProcessed = true;
                    $this->handleSlayerEntityDeath($player, $entity);
                }

                return;
            }

            $name = strtolower($entity->getName());
            $class = strtolower($entity::class);
            if ($entity instanceof Zombie || str_contains($class, 'zombie') || str_contains($class, 'ghoul') || str_contains($name, 'zombie') || str_contains($name, 'ghoul') || $entity instanceof Monster) {
                $this->handleNormalMobDeath($player, $entity);
            }
        }
    }

    public function onEntityDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();
        if ($event instanceof EntityDamageByEntityEvent) {
            $damager = $event->getDamager();
            if ($damager instanceof PrimedTNT && $damager->getOwningEntity() instanceof AtonedHorror) {
                if ($entity instanceof FrostPlayer) {
                    $boss = $damager->getOwningEntity();
                    if ($boss instanceof AtonedHorror && $boss->isAlive()) {
                        $boss->setHealth(min($boss->getMaxHealth(), $boss->getHealth() + 500000.0));
                    }
                }
            }
        }
    }

    public function onEntityPreExplode(EntityPreExplodeEvent $event): void
    {
        $entity = $event->getEntity();
        if ($entity instanceof PrimedTNT && $entity->getOwningEntity() instanceof SlayerZombieEntity) {
            $event->setBlockBreaking(false);
        }
    }

    public function onEntityDeath(EntityDeathEvent $event): void
    {
        $entity = $event->getEntity();
        $cause = $entity->getLastDamageCause();
        $player = null;
        if ($cause instanceof EntityDamageByEntityEvent) {
            $damager = $cause->getDamager();
            if ($damager instanceof FrostPlayer) {
                $player = $damager;
            }
        }

        if (!$player instanceof FrostPlayer || !$player->isOnline()) {
            return;
        }

        if ($entity instanceof SlayerZombieEntity) {
            if (!isset($entity->bossKilledProcessed)) {
                $entity->bossKilledProcessed = true;
                $this->handleSlayerEntityDeath($player, $entity);
            }

            return;
        }
    }

    private function handleSlayerEntityDeath(FrostPlayer $player, SlayerZombieEntity $entity): void
    {
        $session = $player->getSession();

        if ($entity instanceof MinibossEntity) {
            $player->sendToasts('§a§lSLAYER MINIBOSS KILLED!', "§rYou defeated {$entity->getName()}!");
            Utils::playSound($player, 'random.orb', 1.0, 1.5);

            $fleshAmount = match ($entity->getName()) {
                MinibossEntity::SYCOPHANT => 1,
                MinibossEntity::CHAMPION => 2,
                MinibossEntity::DEFORMED => 5,
                MinibossEntity::ATONED_CHAMPION => 2,
                MinibossEntity::ATONED_REVENANT => 5,
                default => 1,
            };

            $fleshItem = API::getItem(CustomItemIds::REVENANT_FLESH) ?? API::getItem('revenant_flesh') ?? VanillaItems::ROTTEN_FLESH();
            $fleshItem->setCount($fleshAmount);
            API::giveItemsToPlayer($player, $fleshItem);

            return;
        }

        if ($entity instanceof RevenantHorror || $entity instanceof AtonedHorror) {
            $quest = $session->getActiveSlayerQuest();
            if (null === $quest) {
                return;
            }

            $slayer = SlayerAPI::getSlayer($quest->getSlayerTypeId());
            $tier = $slayer?->getTier($quest->getTier());
            if (null === $tier) {
                return;
            }

            // Calculate drops from tier drop table
            $earnedDrops = [];
            $playerLevel = $slayer->getLevelForXP($session->getSlayerXp($slayer->getId()));

            foreach ($tier->getDrops() as $drop) {
                if ($playerLevel < $drop->getRequiredSlayerLevel()) {
                    continue;
                }

                $roll = mt_rand(1, 10000);
                if ($drop->getPool() === SlayerDrop::POOL_TOKEN || $roll <= $drop->getWeight()) {
                    $amount = mt_rand($drop->getMinAmount(), $drop->getMaxAmount());
                    $item = $drop->getItem();
                    $item->setCount($amount);
                    $earnedDrops[] = $item;

                    if (null !== $drop->getBroadcastPrefix()) {
                        $player->sendMessage("{$drop->getBroadcastPrefix()} §r§e({$amount}x)");
                    }
                }
            }

            $ev = new SlayerBossKillEvent($player, $entity, $tier->getRewardSlayerXP(), $earnedDrops);
            $ev->call();

            // Give drops
            foreach ($ev->getDrops() as $dropItem) {
                API::giveItemsToPlayer($player, $dropItem);
            }

            // Award Slayer XP with exact sequential tier-locked progression rule
            $tierNumber = $tier->getTier();
            $maxAllowedLevel = match ($tierNumber) {
                1 => 1,
                2 => 2,
                3 => 3,
                4 => 4,
                5 => 9,
                default => 1,
            };

            $oldXp = $session->getSlayerXp($slayer->getId());
            $oldLevel = $slayer->getLevelForXP($oldXp);

            if ($oldLevel >= $maxAllowedLevel) {
                $session->cancelActiveSlayerQuest();
                $session->saveSlayer();

                return;
            }

            $xpToAward = $tier->getRewardSlayerXP();
            $session->addSlayerXp($slayer->getId(), $xpToAward);

            $newXp = $session->getSlayerXp($slayer->getId());
            $newLevel = $slayer->getLevelForXP($newXp);

            // Cap XP at maxAllowedLevel requirement to prevent lower tiers from unlocking higher levels
            $levels = $slayer->getLevelRequirements();
            if (isset($levels[$maxAllowedLevel]) && $newXp > $levels[$maxAllowedLevel]) {
                $cappedXp = $levels[$maxAllowedLevel];
                $session->setSlayerXp($slayer->getId(), $cappedXp);
                $newXp = $session->getSlayerXp($slayer->getId());
                $newLevel = $slayer->getLevelForXP($newXp);
            }

            $messageLines = [
                '§r',
                '§r§l§a» SLAYER QUEST COMPLETED «',
                "§r§e +{$xpToAward} {$slayer->getName()} XP",
            ];

            foreach ($ev->getDrops() as $dropItem) {
                $itemName = $dropItem->getCustomName() !== '' ? $dropItem->getCustomName() : $dropItem->getName();
                $messageLines[] = "§r§e - {$dropItem->getCount()}x {$itemName}";
            }

            // Level Up check
            if ($newLevel > $oldLevel) {
                $levelUpEv = new SlayerLevelUpEvent($player, $slayer->getId(), $oldLevel, $newLevel);
                $levelUpEv->call();

                $messageLines[] = '§r';
                $messageLines[] = "§r§l§e» SLAYER LEVEL UP! (Level {$newLevel}) «";

                $healthBonus = $slayer->getPermanentHealthBonus($newLevel);
                if ($healthBonus > 0) {
                    $messageLines[] = "§r§e +{$healthBonus} Permanent Max Health";
                }

                $regenBonus = $slayer->getPermanentRegenBonus($newLevel);
                if ($regenBonus > 0) {
                    $messageLines[] = "§r§e +{$regenBonus} HP/s Health Regen";
                }

                $recipes = $slayer->getUnlockedRecipes($newLevel);
                if (!empty($recipes)) {
                    $recipeList = implode(', ', $recipes);
                    $messageLines[] = "§r§e Unlocked Recipes: §d{$recipeList}";
                }
            }

            $messageLines[] = '§r';
            $player->sendMessage(implode("\n", $messageLines));
            Utils::playSound($player, 'ui.toast.challenge_complete', 1.0, 1.0);
            if ($newLevel > $oldLevel) {
                Utils::playSound($player, 'random.levelup', 1.0, 1.0);
            }

            $session->cancelActiveSlayerQuest();
            $session->saveSlayer();
        }
    }

    private function handleNormalMobDeath(FrostPlayer $player, Entity $entity): void
    {
        $session = $player->getSession();
        if (!$session->hasActiveSlayerQuest()) {
            return;
        }

        // Restrict slayer progress from private islands (matching official Hypixel SkyBlock)
        if (API::isIslandServer() || $player->getWorld()->getFolderName() === $player->getCurrentProfileID()) {
            return;
        }

        $quest = $session->getActiveSlayerQuest();
        if ($quest->isBossSpawned()) {
            return;
        }

        $name = strtolower($entity->getName());
        $combatXpGain = match (true) {
            str_contains($name, 'empyrean minos hunter') => 300,
            str_contains($name, 'exalted minos hunter') => 250,
            str_contains($name, 'venerable minos hunter') => 200,
            str_contains($name, 'stalwart minos hunter') => 150,
            str_contains($name, 'blessed minos hunter') => 100,
            str_contains($name, 'key guardian') => 60,
            str_contains($name, 'minos hunter') => 50,
            str_contains($name, 'golden ghoul') => 50,
            str_contains($name, 'crypt ghoul') => 36,
            str_contains($name, 'miner zombie') => (str_contains($name, '20') ? 24 : 20),
            str_contains($name, 'lapis zombie') => 12,
            str_contains($name, 'zombie villager') => (str_contains($name, 'lv 2') || str_contains($name, ' 2') ? 8 : 7),
            str_contains($name, 'zombie') => 6,
            default => 6,
        };

        $quest->addProgressXP($combatXpGain);
        $session->saveSlayer(); // Persist progress to Redis immediately!

        // Miniboss Roll Check (Only on Tier III or higher quests!)
        if ($quest->getTier() >= 3) {
            $now = time();
            $progressSinceLastMiniboss = $quest->getCurrentProgressXP() - $quest->getLastMinibossSpawnXP();
            $minibossThreshold = (int) ($quest->getTargetXP() * 0.19);

            if ($progressSinceLastMiniboss >= $minibossThreshold && ($now - $quest->getLastMinibossSpawnTime()) >= 1) {
                if (mt_rand(1, 100) <= 20) { // 20% roll
                    $quest->setLastMinibossSpawnXP($quest->getCurrentProgressXP());
                    $quest->setLastMinibossSpawnTime($now);

                    $this->spawnMiniboss($player, $entity->getLocation(), $quest->getTier());
                }
            }
        }

        // Boss Spawn Check
        if ($quest->isProgressCompleted() && !$quest->isBossSpawned()) {
            $quest->setBossSpawned(true);
            $session->saveSlayer();

            $this->spawnBoss($player, $player->getLocation(), $quest->getSlayerTypeId(), $quest->getTier());
        }
    }

    private function spawnMiniboss(FrostPlayer $player, Location $loc, int $tier): void
    {
        $minibossName = match ($tier) {
            3 => MinibossEntity::SYCOPHANT,
            4 => (mt_rand(1, 100) <= 20) ? MinibossEntity::DEFORMED : MinibossEntity::CHAMPION,
            5 => (mt_rand(1, 100) <= 20) ? MinibossEntity::ATONED_REVENANT : MinibossEntity::ATONED_CHAMPION,
            default => MinibossEntity::SYCOPHANT,
        };

        $entity = new MinibossEntity($loc);
        $entity->configureMiniboss($minibossName, $player->getUniqueId()->toString());
        $entity->spawnToAll();

        $player->sendMessage("§c§lMINIBOSS SPAWNED! §r§eA {$minibossName} has appeared!");
        Utils::playSound($player, 'mob.zombie.say', 1.0, 0.8);
    }

    private function spawnBoss(FrostPlayer $player, Location $loc, string $slayerId, int $tier): void
    {
        $slayer = SlayerAPI::getSlayer($slayerId);
        $tierData = $slayer?->getTier($tier);
        if (null === $tierData) {
            return;
        }

        if (5 === $tier) {
            $boss = new AtonedHorror($loc);
            $boss->configureBoss($tierData->getHealth(), $tierData->getDamage(), $player->getUniqueId()->toString());
        } else {
            $boss = new RevenantHorror($loc);
            $boss->configureBoss($tier, $tierData->getHealth(), $tierData->getDamage(), $player->getUniqueId()->toString());
        }

        $boss->spawnToAll();

        $ev = new SlayerBossSpawnEvent($player, $boss);
        $ev->call();

        $player->sendMessage("§c§lSLAYER BOSS SPAWNED! §r§eThe {$tierData->getBossName()} Tier {$tier} has spawned!");
        Utils::playSound($player, 'mob.enderdragon.growl', 1.0, 1.2);
    }
}
