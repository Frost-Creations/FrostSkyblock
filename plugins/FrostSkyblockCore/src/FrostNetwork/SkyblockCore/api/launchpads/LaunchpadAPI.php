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

namespace FrostNetwork\SkyblockCore\api\launchpads;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\tasks\LaunchPadTeleportTask;
use pocketmine\color\Color;
use pocketmine\event\EventPriority;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\math\Vector3;
use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\world\particle\DustParticle;
use pocketmine\world\particle\HugeExplodeParticle;
use pocketmine\world\sound\GhastShootSound;
use SOFe\AwaitGenerator\Await;

class LaunchpadAPI extends BaseAPI
{
    private static Config $config;

    private static array $pads = [];

    public static function init(): void
    {
        self::$config = new Config(self::getDataFolder().'launchpads.json');

        foreach (self::$config->get('pads', []) as $pad) {
            $object = Launchpad::fromJson($pad);

            self::addLaunchpad($object);
        }

        Server::getInstance()->getPluginManager()->registerEvent(
            PlayerMoveEvent::class,
            \Closure::fromCallable([LaunchpadAPI::class, 'onMove']),
            EventPriority::HIGHEST,
            self::getSource(),
        );
    }

    public static function onMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();
        if ($event->getFrom()->floor()->asVector3()->equals($event->getTo()->floor()->asVector3())) {
            return;
        }

        $pos = $player->getPosition()->floor()->subtract(0, 1, 0);
        $launchpad = null;
        foreach (self::$pads as $pad) {
            if ($pad->isInArea($pos)) {
                $launchpad = $pad;

                break;
            }
        }
        if (!$launchpad instanceof Launchpad) {
            return;
        }

        $diff = $launchpad->target->subtractVector($launchpad->center);
        $force = $launchpad->center->distance($launchpad->target) / 9;
        $world = $player->getWorld();
        $origin = $player->getPosition();

        $world->addSound($origin, new GhastShootSound());
        $world->addParticle($pos->asVector3(), new HugeExplodeParticle());

        if ($force > 8) {
            $player->knockBack($diff->x, $diff->z, 8, 2.3);
            Await::f2c(function () use ($player, $force, $launchpad) {
                yield from self::getStd()->sleep(10);
                $diff = $launchpad->target->subtractVector($player->getPosition());
                $force = $player->getPosition()->distance($launchpad->target) / 11.8;
                foreach (self::getLine($launchpad->center, $launchpad->target, 0.5) as $point) {
                    $player->getWorld()->addParticle($point->asVector3(), new DustParticle(new Color(0, 239, 255)));
                }
                $player->knockBack($diff->x, $diff->z, $force, 1.5);
            });
        } else {
            $player->knockBack($diff->x, $diff->z, $force, 2.3);
            foreach (self::getLine($launchpad->center, $launchpad->target, 0.5) as $point) {
                $world->addParticle($point->asVector3(), new DustParticle(new Color(0, 239, 255)));
            }
        }
    }

    public static function getLine(Vector3 $from, Vector3 $to, float $addition): array
    {
        $direction = $to->subtractVector($from);
        $locations = [];

        for ($d = $addition; $d < $direction->length(); $d += $addition) {
            $locations[] = (clone $from)->addVector((clone $direction)->normalize()->multiply($d));
        }

        return $locations;
    }

    public static function addLaunchpad(Launchpad $launchpad): void
    {
        self::$pads[$launchpad->name] = $launchpad;
        self::$config->set('pads', self::$pads);
        self::$config->save();
    }

    public static function getPads(): array
    {
        return self::$pads;
    }

    public static function removePad(string $name): void
    {
        if (isset(self::$pads[$name])) {
            unset(self::$pads[$name]);
        }
    }
}
