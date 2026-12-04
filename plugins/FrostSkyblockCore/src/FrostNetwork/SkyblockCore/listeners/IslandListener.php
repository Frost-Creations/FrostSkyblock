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

namespace FrostNetwork\SkyblockCore\listeners;

use FrostNetwork\SkyblockCore\api\BuilderWandAPI;
use FrostNetwork\SkyblockCore\api\IslandAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\api\skills\FarmingSkill;
use FrostNetwork\SkyblockCore\api\skills\ForagingSkill;
use FrostNetwork\SkyblockCore\api\skills\MiningSkill;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\skyblockItems\BuilderWandItem;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\language\languageMenu;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityTeleportEvent;
use pocketmine\event\entity\EntityTrampleFarmlandEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\Server;

class IslandListener implements Listener
{
    public function onJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if (is_null(Main::getInstance()->getDatabase()->get("join:{$player->getUniqueId()->toString()}.joinTime"))) {
            languageMenu::sendTo($player);
            Main::getInstance()->getDatabase()->set("join:{$player->getUniqueId()->toString()}.joinTime", time());
        }

        if (!is_null(IslandAPI::isWarpForVisit($player))) {
            IslandAPI::visitIsland($player, IslandAPI::isWarpForVisit($player));

            return;
        }

        IslandAPI::teleportToIsland($player);
    }

    public function onLeft(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();
        IslandAPI::unloadIslandWorld($player);
    }

    public function onInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $worldName = $player->getWorld()->getFolderName();

        $islandWorld = IslandAPI::getIslandWorldName($player);

        if ($worldName === $islandWorld && ProfileAPI::hasProfilePermissions($player, 'interact')) {
            return;
        }

        $event->cancel();
    }

    public function onWandInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $worldName = $player->getWorld()->getFolderName();
        $block = $event->getBlock();
        $face = $event->getFace();
        $action = $event->getAction();

        $islandWorld = IslandAPI::getIslandWorldName($player);

        if ($worldName !== $islandWorld && !ProfileAPI::hasProfilePermissions($player, 'wand')) {
            return;
        }

        if (!$player->getInventory()->getItemInHand() instanceof BuilderWandItem) {
            return;
        }

        switch ($action) {
            case PlayerInteractEvent::LEFT_CLICK_BLOCK:
                BuilderWandAPI::handleWandBuild($player, $block, $face);

                break;
        }
    }

    public function onBreak(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        $worldName = $player->getWorld()->getFolderName();
        $block = $event->getBlock();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $islandWorld = IslandAPI::getIslandWorldName($player);

        if ($worldName === $islandWorld && ProfileAPI::hasProfilePermissions($player, 'break')) {
            if (FarmingSkill::getXpByCrop($block->getTypeId()) > 0) {
                $player->getSession()->increaseSkillXp(FarmingSkill::id(), FarmingSkill::getXpByCrop($block->getTypeId()));
            } elseif (MiningSkill::getXpDropByBlock($block) > 0) {
                $player->getSession()->increaseSkillXp(MiningSkill::id(), MiningSkill::getXpDropByBlock($block));
            } elseif (ForagingSkill::getXpDropByBlock($block) > 0) {
                $player->getSession()->increaseSkillXp(ForagingSkill::id(), ForagingSkill::getXpDropByBlock($block));
            }

            return;
        }

        $event->cancel();
    }

    public function onPlayerDropItem(PlayerDropItemEvent $event): void
    {
        $player = $event->getPlayer();

        $worldName = $player->getWorld()->getFolderName();
        $islandWorld = IslandAPI::getIslandWorldName($player);

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if ($worldName === $islandWorld && ProfileAPI::hasProfilePermissions($player, 'drop')) {
            return;
        }

        $event->cancel();
    }

    public function onEntityDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();

        if (!$entity instanceof FrostPlayer) {
            return;
        }

        $worldName = $entity->getWorld()->getFolderName();
        $islandWorld = IslandAPI::getIslandWorldName($entity);

        $event->cancel();

        if ($worldName === $islandWorld) {
            $entity->damagePlayer($event->getFinalDamage());
        }

        if (EntityDamageEvent::CAUSE_VOID === $event->getCause()) {
            $world = $entity->getWorld();
            $entity->teleport($world->getSpawnLocation());
            $entity->sendMessage(LanguageAPI::Translate($entity, 'void_dead'));

            Utils::executeLater(function () use ($entity): void {
                Utils::playSound($entity, 'random.anvil_land');
            }, 1);

            return;
        }

        if ($worldName === $islandWorld) {
            return;
        }

        $event->cancel();
    }

    public function onPlace(BlockPlaceEvent $event): void
    {
        $player = $event->getPlayer();
        $worldName = $player->getWorld()->getFolderName();

        $islandWorld = IslandAPI::getIslandWorldName($player);

        if ($worldName === $islandWorld && ProfileAPI::hasProfilePermissions($player, 'place')) {
            return;
        }

        $event->cancel();
    }

    public function onPlayerTrample(EntityTrampleFarmlandEvent $event): void
    {
        $player = $event->getEntity();
        $worldName = $player->getWorld()->getFolderName();
        $islandWorld = IslandAPI::getIslandWorldName($player);

        if ($worldName === $islandWorld) {
            return;
        }

        $event->cancel();
    }

    public function onEntityTeleport(EntityTeleportEvent $event): void
    {
        $entity = $event->getEntity();
        $to = $event->getTo();
        $world = $to->getWorld();

        if (!$entity instanceof FrostPlayer) {
            return;
        }

        if (!$entity->isFlying()) {
            return;
        }
        if (Server::getInstance()->isOp($entity->getName())) {
            return;
        }

        $entity->setFlying(false);
        $entity->setAllowFlight(false);
        $entity->sendMessage(' §eYour Fly Disabled Now!');
    }
}
