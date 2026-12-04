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

use FrostNetwork\SkyblockCore\api\AccessoryAPI;
use FrostNetwork\SkyblockCore\api\BlockRegenAPI;
use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\ExplorationAPI;
use FrostNetwork\SkyblockCore\api\IslandAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\skills\FarmingSkill;
use FrostNetwork\SkyblockCore\api\skills\ForagingSkill;
use FrostNetwork\SkyblockCore\api\skills\MiningSkill;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityTrampleFarmlandEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\math\AxisAlignedBB;
use pocketmine\Server;
use pocketmine\world\World;

class HubListener implements Listener
{
    public function onJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof FrostPlayer) {
            $player->setCooldown($player, 3);
        }
        CommunicationAPI::warpPlayer($player);
    }

    public function onEntityDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();

        if (!$entity instanceof FrostPlayer) {
            return;
        }

        $worldName = $entity->getWorld()->getFolderName();

        $event->cancel();

        if (EntityDamageEvent::CAUSE_VOID === $event->getCause()) {
            $world = $entity->getWorld();
            $entity->teleport($world->getSpawnLocation());
            $entity->sendMessage(LanguageAPI::Translate($entity, 'void_dead'));

            Utils::executeLater(function () use ($entity): void {
                Utils::playSound($entity, 'random.anvil_land');
            });
        }
    }

    public function onInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $worldName = $player->getPosition()->getWorld()->getFolderName();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if (Server::getInstance()->isOp($player->getName())) {
            return;
        }

        $event->cancel();
    }

    public function onMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();
        $worldName = $player->getPosition()->getWorld()->getFolderName();
        $block = $player->getWorld()->getBlock($player->getPosition());

        if (!$player instanceof FrostPlayer) {
            return;
        }

        ExplorationAPI::onDiscovered($player);
        AccessoryAPI::affinityAccessory($player);

        if ('End Portal' === $block->getName()) {
            if (!$player->isOnCooldown($player)) {
                IslandAPI::teleportToIsland($player);
                $player->setCooldown($player, 5);
            }
        }
    }

    public function onPlace(BlockPlaceEvent $event): void
    {
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if (Server::getInstance()->isOp($player->getName())) {
            return;
        }

        $event->cancel();
    }

    public function onPlayerTrample(EntityTrampleFarmlandEvent $event): void
    {
        $event->cancel();
    }

    public function onBlockBreak(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        $block = $event->getBlock();
        $blocks = $event->getBlock();

        $forest = new AxisAlignedBB(-481.00, (float) World::Y_MIN, -493.00, -225.00, (float) World::Y_MAX, -113.00);
        $Mine = new AxisAlignedBB(244.00, (float) World::Y_MIN, -22.00, 476.00, (float) World::Y_MAX, 276.00);

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if ($Mine->isVectorInXZ($player->getPosition()) && in_array($block->getTypeId(), BlockRegenAPI::$mineBlocks)) {
            BlockRegenAPI::mineBlockRespawn($block, $blocks->getPosition());

            return;
        }

        if ($forest->isVectorInXZ($player->getPosition()) && in_array($block->getTypeId(), BlockRegenAPI::$forest)) {
            BlockRegenAPI::mineBlockRespawn($block, $block->getPosition());

            return;
        }

        if (in_array($block->getTypeId(), BlockRegenAPI::$farming)) {
            BlockRegenAPI::mineBlockRespawn($block, $block->getPosition());

            return;
        }

        if (FarmingSkill::getXpByCrop($block->getTypeId()) > 0) {
            $player->getSession()->increaseSkillXp(FarmingSkill::id(), FarmingSkill::getXpByCrop($block->getTypeId()));
        } elseif (MiningSkill::getXpDropByBlock($block) > 0) {
            $player->getSession()->increaseSkillXp(MiningSkill::id(), MiningSkill::getXpDropByBlock($block));
        } elseif (ForagingSkill::getXpDropByBlock($block) > 0) {
            $player->getSession()->increaseSkillXp(ForagingSkill::id(), ForagingSkill::getXpDropByBlock($block));
        }

        if (Server::getInstance()->isOp($player->getName())) {
            return;
        }

        $event->cancel();
    }
}
