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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\blocks\hyperFurnace;
use FrostNetwork\SkyblockCore\blocks\tile\minionChestTile;
use FrostNetwork\SkyblockCore\entitys\minion\farmerMinion\FarmerMinion;
use FrostNetwork\SkyblockCore\entitys\minion\fishingMinion\FishingMinion;
use FrostNetwork\SkyblockCore\entitys\minion\foragingMinion\ForagingMinion;
use FrostNetwork\SkyblockCore\entitys\minion\minerMinion\MinerMinion;
use FrostNetwork\SkyblockCore\entitys\minion\slayer\SlayerMinion;
use FrostNetwork\SkyblockCore\entitys\npc\JerryNPC;
use FrostNetwork\SkyblockCore\entitys\npc\NpcHuman;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\world\ChunkUnloadEvent;
use pocketmine\math\Vector2;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\MoveActorAbsolutePacket;
use pocketmine\network\mcpe\protocol\MovePlayerPacket;

class EntityListener implements Listener
{
    private const NAME = [
        7 => ['§rSmall Storage', ''],
        14 => ['§r§aMedium Storage', ''],
        21 => ['§r§1Large Storage', ''],
    ];

    public function __construct()
    {
        // NOOP
    }

    public function onInteraction(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $item = $event->getItem();
        $block = $event->getBlock();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if ('true' === $item->getNamedTag()->getString('zone_wand', '')) {
            $event->cancel();
            $pos = $block->getPosition()->asVector3();
            if ($event->getAction() === PlayerInteractEvent::LEFT_CLICK_BLOCK) {
                \FrostNetwork\SkyblockCore\api\ZoneAPI::setPos1($player, $pos);
                $player->sendMessage("§a§lPOS1 SET! §r§e({$pos->getFloorX()}, {$pos->getFloorY()}, {$pos->getFloorZ()})");
                Utils::playSound($player, 'random.pop');
            } else {
                \FrostNetwork\SkyblockCore\api\ZoneAPI::setPos2($player, $pos);
                $player->sendMessage("§a§lPOS2 SET! §r§e({$pos->getFloorX()}, {$pos->getFloorY()}, {$pos->getFloorZ()})");
                Utils::playSound($player, 'random.pop');
            }

            return;
        }

        if ('true' === $item->getNamedTag()->getString('minion', '')) {
            if ($player->getWorld()->getFolderName() === $player->getCurrentProfileID()) {
                $this->handleMinionPlacement($player, $item, $block, $event);
            }

            return;
        }

        if (($player->getCurrentProfileID() === $player->getWorld()->getFolderName()) && 'true' === $item->getNamedTag()->getString('jerry_egg', '')) {
            $this->handlejerryPlacement($player, $item, $block);
            $event->cancel();

            return;
        }

        if ('true' === $item->getNamedTag()->getString('jerry_egg', '')) {
            $event->cancel();

            return;
        }

        if ((PlayerInteractEvent::RIGHT_CLICK_BLOCK === $event->getAction()) && $player->getWorld()->getFolderName() === $player->getCurrentProfileID()) {
            $position = $block->getPosition();
            $world = $position->getWorld();
            $tile = $world->getTile($position);
            if ($tile instanceof minionChestTile) {
                $event->cancel();
                $tile->openInv($player);
            }
        }
    }

    public function onBreak(BlockBreakEvent $event): void
    {
        $block = $event->getBlock();
        $position = $block->getPosition();
        $world = $position->getWorld();
        $tile = $world->getTile($position);
        if ($tile instanceof minionChestTile) {
            $inv = $tile->getInv();
            foreach (array_reverse($inv->getContents(), true) as $_ => $item) {
                $world->dropItem($position, $item);
                $inv->removeItem($item);
            }
            $item = API::getItem('frost:minionchest');
            $slots = $tile->getSlots();
            $name = self::NAME[$slots];
            $item->setCustomName($name[0]);
            $item->setLore([
                '§r§7Place this chest next to a',
                '§r§7minion and the minion will store',
                '§r§7items inside once its storage is',
                '§r§7full!',
                '§r',
                "§r§7Storage space: §a{$slots} §7slots",
                '§r'.$name[1],
            ]);
            $item->getNamedTag()->setInt('slots', $slots);
            $event->setDrops([$item]);
        }

        $furnace = [];
        if ($block instanceof hyperFurnace) {
            $items = $event->getDrops();
            foreach ($items as $item) {
                $item->setCustomName('§r§aHyper Furnace');
                $item->setLore(['§r§7Smelts Items Instantly', '', '']);
                $furnace[] = $item;
            }
            $event->setDrops($furnace);
        }
    }

    public function onPlace(BlockPlaceEvent $event): void
    {
        $item = $event->getItem();
        $player = $event->getPlayer();

        foreach ($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]) {
            $namedTag = $item->getNamedTag();
            if (null !== $namedTag->getTag('slots')) {
                $pos = new Vector3($x, $y, $z);
                $world = $player->getWorld();

                $tile = new minionChestTile($world, $pos);
                $tile->setSlot($namedTag->getInt('slots'));
                $world->addTile($tile);
            }
        }
    }

    public function onMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();

        if ($event->getFrom()->distance($event->getTo()) < 0.1) {
            return;
        }

        $maxDistance = 6;
        $nearbyEntities = $player->getWorld()->getNearbyEntities($player->getBoundingBox()->expandedCopy($maxDistance, $maxDistance, $maxDistance), $player);

        foreach ($nearbyEntities as $entity) {
            if ($entity instanceof JerryNPC) {
                $angle = atan2($player->getLocation()->z - $entity->getLocation()->z, $player->getLocation()->x - $entity->getLocation()->x);
                $yaw = (($angle * 180) / M_PI) - 90;
                $angle = atan2((new Vector2($entity->getLocation()->x, $entity->getLocation()->z))->distance(new Vector2($player->getLocation()->x, $player->getLocation()->z)), $player->getLocation()->y - $entity->getLocation()->y);
                $pitch = (($angle * 180) / M_PI) - 90;

                $pk = new MoveActorAbsolutePacket();
                $pk->actorRuntimeId = $entity->getId();
                $pk->position = $entity->getLocation()->asVector3();
                $pk->pitch = $pitch;
                $pk->yaw = $yaw;
                $pk->headYaw = $yaw;
                $player->getNetworkSession()->sendDataPacket($pk);
            }

            if ($entity instanceof NpcHuman) {
                $angle = atan2($player->getLocation()->z - $entity->getLocation()->z, $player->getLocation()->x - $entity->getLocation()->x);
                $yaw = (($angle * 180) / M_PI) - 90;
                $angle = atan2((new Vector2($entity->getLocation()->x, $entity->getLocation()->z))->distance(new Vector2($player->getLocation()->x, $player->getLocation()->z)), $player->getLocation()->y - $entity->getLocation()->y);
                $pitch = (($angle * 180) / M_PI) - 90;

                if ($entity instanceof NpcHuman) {
                    $pk = new MovePlayerPacket();
                    $pk->actorRuntimeId = $entity->getId();
                    $pk->position = $entity->getLocation()->add(0, $entity->getEyeHeight(), 0);
                    $pk->yaw = $yaw;
                    $pk->pitch = $pitch;
                    $pk->headYaw = $yaw;
                    $pk->onGround = $entity->onGround;
                    $player->getNetworkSession()->sendDataPacket($pk);
                }
            }
        }
    }

    public function onChunkUnload(ChunkUnloadEvent $event): void
    {
        $World = $event->getWorld();
        $ChunkX = $event->getChunkX();
        $ChunkZ = $event->getChunkZ();
        $Entities = $World->getChunkEntities($ChunkX, $ChunkZ);
        foreach ($Entities as $Entity) {
            if ($Entity instanceof Mob) {
                $Entity->flagForDespawn();
            }
        }
    }

    private function handleMinionPlacement(FrostPlayer $player, $item, $block, PlayerInteractEvent $event): void
    {
        if (API::getMinionCount($player) >= $player->getSession()->getMinionLimit()) {
            $player->sendMessage('§cYou Reached Your Minion Limit Check Minion Collection For More Limit.');

            return;
        }

        try {
            $nbt = $item->getNamedTag();
            $innerInfo = $nbt->getCompoundTag('Information');
            $data = CompoundTag::create()->setTag(
                'Information',
                CompoundTag::create()
                    ->setInt('Level', $innerInfo->getInt('Level'))
                    ->setString('Type', $innerInfo->getString('Type'))
                    ->setString('Upgrades', $innerInfo->getString('Upgrades'))
                    ->setString('Resources', 'null')
                    ->setString('TargetId', $innerInfo->getString('TargetId'))
                    ->setString('skin', $innerInfo->getString('skin'))
                    ->setString('customskin', 'Null')
                    ->setString('Fuel', 'Null')
            );
            $data->setInt('lastSave', -1);

            $skinID = $innerInfo->getString('skin');
            $skin = $skinID.$innerInfo->getInt('Level');
            $skinFile = rtrim($skinID, '_');

            $position = $block->getPosition();
            $workerItem = $player->getInventory()->getItemInHand();
            $player->getInventory()->setItemInHand($workerItem->setCount($workerItem->getCount() - 1));

            $skinPath = Main::getInstance()->getDataFolder()."minion/{$skinFile}/{$skin}.png";
            $geometryPath = Main::getInstance()->getDataFolder().'minion/minion.geo.json';

            if (!file_exists($skinPath) || !file_exists($geometryPath)) {
                // Log error or notify player
                return;
            }

            $bytes = Utils::calculateSkinBytes($skinPath);
            $minionSkin = new Skin('Minion', $bytes, '', 'geometry.minion', file_get_contents($geometryPath));
            $location = new Location(
                (float) ($position->getX() + 0.5),
                (float) ($position->getY() + 1),
                (float) ($position->getZ() + 0.5),
                $position->getWorld(),
                0.0,
                0.0
            );

            $entity = null;

            switch ($innerInfo->getString('Type')) {
                case 'Miner':
                    $entity = new MinerMinion($location, $minionSkin, $data);

                    break;

                case 'Farmer':
                    $entity = new FarmerMinion($location, $minionSkin, $data);

                    break;

                case 'Foraging':
                    $entity = new ForagingMinion($location, $minionSkin, $data);

                    break;

                case 'Fishing':
                    $entity = new FishingMinion($location, $minionSkin, $data);

                    break;

                case 'Slayer':
                    $entity = new SlayerMinion($location, $minionSkin, $data);

                    break;
            }

            $entity?->spawnToAll();
            $event->cancel();
            $player->sendMessage('§rYou Placed §e(§6'.API::getMinionCount($player).'§r/§c'.$player->getSession()->getMinionLimit().'§e)§r!');
        } catch (\Throwable $e) {
            // Log error
        }
    }

    private function handlejerryPlacement(FrostPlayer $player, $item, $block): void
    {
        try {
            $world = $player->getWorld();

            foreach ($world->getEntities() as $entity) {
                if ($entity instanceof JerryNPC) {
                    $entity->close();
                }
            }

            $player->getInventory()->removeItem($item);

            $position = $block->getPosition();
            $location = new Location(
                $position->getX() + 0.5,
                $position->getY() + 1,
                $position->getZ() + 0.5,
                $position->getWorld(),
                0.0,
                0.0
            );

            $jerry = new JerryNPC($location);
            $jerry->setNameTag("§e§ljerry\nClick To Talk");
            $jerry->setNameTagAlwaysVisible(true);
            $jerry->spawnToAll();
        } catch (\Throwable $e) {
            // Log error
        }
    }
}
