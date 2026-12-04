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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\sessions\Session;
use FrostNetwork\SkyblockCore\utils\Utils;
use SOFe\AwaitGenerator\Await;

class IslandAPI extends BaseAPI
{
    public static function createIsland(FrostPlayer $player, bool $teleport = false): void
    {
        TimingsAPI::$islandAPI->startTiming();
        $path = self::getSource()->getDataFolder().'cache/island';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator((string) realpath($path)), \RecursiveIteratorIterator::LEAVES_ONLY);

        $path = self::getServer()->getDataPath().'worlds'.DIRECTORY_SEPARATOR.$player->getCurrentProfileID();
        @mkdir($path);
        @mkdir($path.'/db');

        foreach ($files as $file) {
            $filePath = $file->getPath().DIRECTORY_SEPARATOR.$file->getBasename();
            $localPath = substr($filePath, strlen(self::getSource()->getDataFolder().'cache/island'));

            if ($file->isDir()) {
                @mkdir($path.$localPath);

                continue;
            }

            copy($filePath, $path.DIRECTORY_SEPARATOR.$localPath);
        }

        $player->getSession()->setIslandWorld($player->getCurrentProfileID());
        self::getServer()->getWorldManager()->loadWorld($player->getSession()->getIslandWorld());
        $world = self::getServer()->getWorldManager()->getWorldByName($player->getSession()->getIslandWorld());

        if ($teleport) {
            self::teleportToIsland($player);
        }

        TimingsAPI::$islandAPI->stopTiming();
    }

    public static function teleportToIsland(FrostPlayer $player): void
    {
        if (!API::isIslandServer()) {
            Utils::transferToIsland($player);

            return;
        }

        if (is_null($player->getSession()->getIslandWorld())) {
            self::createIsland($player, true);

            return;
        }

        self::getServer()->getWorldManager()->loadWorld($player->getSession()->getIslandWorld());
        $world = self::getServer()->getWorldManager()->getWorldByName($player->getSession()->getIslandWorld());
        if (!is_null($world)) {
            $player->teleport($world->getSpawnLocation());
        }
    }

    public static function isWarpForVisit(FrostPlayer $player): ?string
    {
        return self::getDatabase()->get("warp:island.{$player->getUniqueId()->toString()}") ?? null;
    }

    public static function visitIsland(FrostPlayer $player, string $islandName): void
    {
        if (!self::getVisitSettings($islandName)) {
            $player->sendMessage(LanguageAPI::translate($player, 'island-lock'));

            return;
        }

        if (!API::isIslandServer()) {
            Utils::transferToIsland($player);
            self::getDatabase()->set("warp:island.{$player->getUniqueId()->toString()}", $islandName);

            return;
        }

        if (!is_null(self::isWarpForVisit($player))) {
            self::getDatabase()->delete("warp:island.{$player->getUniqueId()->toString()}");
        }

        if (null === self::getServer()->getWorldManager()->getWorldByName($islandName)) {
            self::getServer()->getWorldManager()->loadWorld($islandName);
        }

        $island = self::getServer()->getWorldManager()->getWorldByName($islandName);

        $guests = $island->getPlayers();
        $players = [];

        foreach ($guests as $guest) {
            if (!$guest instanceof FrostPlayer) {
                continue;
            }
            $profileID = $guest->getCurrentProfileID();
            if ($profileID !== $islandName) {
                $players[] = $guest->getName();
            }
        }

        if (count($players) >= self::getMaxVisitors($islandName)) {
            $player->sendMessage(LanguageAPI::translate($player, 'island-full'));

            return;
        }

        if (self::isBanned($player, $islandName)) {
            $player->sendMessage(LanguageAPI::translate($player, 'island-banned'));

            return;
        }

        $player->teleport($island->getSafeSpawn());

        $members = json_decode($player->getProfileData($islandName)['members'], true);
        $ownerUUID = $player->getProfileData($islandName)['owner'];
        $owner = self::getServer()->getPlayerExact(self::getDatabase()->get("{$ownerUUID}.name"));

        if ($owner instanceof FrostPlayer) {
            $owner->sendMessage(LanguageAPI::translate($owner, 'island-member-join', ['{name}' => $player->getName()]));
        }

        foreach ($members as $member) {
            $member = self::getServer()->getPlayerExact(self::getDatabase()->get("{$member}.name"));
            if ($member instanceof FrostPlayer) {
                $owner->sendMessage(LanguageAPI::translate($owner, 'island-member-join', ['{name}' => $player->getName()]));
            }
        }
    }

    public static function getMaxVisitors(string $islandName): int
    {
        return 1; // todo rank support
    }

    public static function setIslandSpawn(FrostPlayer $player): void
    {
        $profileData = $player->getProfileData($player->getCurrentProfileID());
        if ($player->getUniqueId()->toString() === $profileData['owner']) {
            $player->getWorld()->setSpawnLocation($player->getLocation()->asVector3());
        }
    }

    public static function setVisitSettings(FrostPlayer $player, bool $settings): void
    {
        $player->getSession()->setVisit($settings);
    }

    public static function getVisitSettings(string $islandName): bool
    {
        $island = new Session($islandName);

        return $island->getVisit();
    }

    public static function isBanned(FrostPlayer $player, string $islandName): bool
    {
        $session = new Session($islandName);

        return in_array($player->getUniqueId()->toString(), $session->getBanGuestsList(), true);
    }

    public static function unloadIslandWorld(FrostPlayer $player): void
    {
        $worldName = $player->getSession()->getIslandWorld();
        if ($worldName === null) {
            return;
        }
        $world = self::getServer()->getWorldManager()->getWorldByName($worldName);
        if ($world === null) {
            return;
        }
        Await::f2c(function () use ($world, $player) {
            yield from self::getStd()->sleep(10);
            if (0 === count($world->getPlayers())) {
                $player->despawnIslandEntities();
                self::getServer()->getWorldManager()->unloadWorld($world);
            }
        });
    }

    public static function getIslandWorldName(FrostPlayer $player): ?string
    {
        return $player->getSession()->getIslandWorld();
    }
}
