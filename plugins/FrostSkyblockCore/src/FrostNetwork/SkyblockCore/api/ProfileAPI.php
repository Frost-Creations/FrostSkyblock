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

use FrostNetwork\SkyblockCore\api\collection\MinionCollection;
use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\worldAPI\WorldAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\Server;
use Random\RandomException;

class ProfileAPI extends BaseAPI
{
    private const PROFILE_NAMES = [
        'apple',
        'banana',
        'blueberry',
        'coconut',
        'carrot',
        'grapes',
        'kiwi',
        'lemon',
        'lime',
        'mango',
        'orange',
        'papaya',
        'peach',
        'pear',
        'pineapple',
        'potato',
        'raspberry',
        'strawberry',
        'tomato',
        'watermelon',
        'zucchini',
    ];

    private static array $permissions = [
        'place' => true,
        'break' => true,
        'interact' => true,
        'minion' => false,
        'drop' => true,
        'wand' => true,
        'bank' => true,
        'jerry' => true,
    ];

    /**
     * @throws \JsonException|RandomException
     */
    public static function createProfile(FrostPlayer $owner, bool $save = false, string $type = 'default'): string
    {
        if ($save) {
            $owner->saveProfiles();
        }

        $id = bin2hex(random_bytes(16));

        $profiles = $owner->getProfiles();
        $profiles[] = $id;

        $data = [
            'name' => ucwords(self::PROFILE_NAMES[array_rand(self::PROFILE_NAMES)]),
            'members' => json_encode([]),
            'owner' => $owner->getUniqueId()->toString(),
            'creationUnix' => date('d/m/Y H:i:s'),
            'type' => $type,
        ];

        $owner->setCurrentProfileID($id);
        $owner->setProfileData($id, $data);
        $owner->setProfiles($profiles);
        $owner->setSession($id);
        $owner->getSession()->loadAll();

        $code = substr(strtoupper(md5(uniqid('', true))), 0, 6);

        self::getDatabase()->set("{$owner->getName()}.uuid", $owner->getUniqueId()->toString());
        self::getDatabase()->set("{$owner->getUniqueId()->toString()}.name", $owner->getName());

        self::getDatabase()->set("{$code}", $owner->getUniqueId()->toString());
        self::getDatabase()->set("{$owner->getUniqueId()->toString()}", $code);

        MinionCollection::addMinionCollection($owner, API::getItem(CustomItemIds::COBBLESTONE_1));

        $owner->getInventory()->clearAll();
        $owner->getArmorInventory()->clearAll();
        $owner->getOffHandInventory()->clearAll();
        $owner->getEnderInventory()->clearAll();
        $owner->getXpManager()->setXpAndProgress(0, 0);
        $owner->getEffects()->clear();
        $owner->getInventory()->setItem(8, API::getItem(CustomItemIds::SKYBLOCK_MENU));

        if (API::isIslandServer()) {
            IslandAPI::createIsland($owner);
        }

        if ($save) {
            IslandAPI::teleportToIsland($owner);
            $owner->sendMessage(LanguageAPI::translate($owner, 'join.message', ['{profile}' => self::getProfileName($owner), '{id}' => $owner->getCurrentProfileID()]));
        }

        $owner->updateLoginTime();

        return $id;
    }

    /**
     * @throws \JsonException
     */
    public static function switchProfile(FrostPlayer $player, string $profileId): void
    {
        $player->updateLogoutTime();

        $player->saveProfiles();

        $player->setCurrentProfileID($profileId);
        $player->setSession($profileId);
        $player->getSession()->loadAll();

        $player->getEffects()->clear();

        $effects = $player->getSession()->getProfileEffects();

        foreach ($effects as $effect) {
            $player->getEffects()->add($effect);
        }

        $player->getSession()->setSpeed($player->getSession()->getSpeed());

        $player->sendMessage(LanguageAPI::translate($player, 'join.message', ['{profile}' => self::getProfileName($player), '{id}' => $player->getCurrentProfileID()]));

        $player->updateLoginTime();

        IslandAPI::teleportToIsland($player);

        self::loadDecodeInventory($player, $profileId);
    }

    public static function deleteProfile(FrostPlayer $player, string $profileId): void
    {
        $profiles = $player->getProfiles();

        $name = $player->getProfileData($profileId)['name'];

        $newProfiles = Utils::removeKeyFromArray($profiles, $profileId);
        $player->setProfiles($newProfiles);

        self::getDatabase()->delete("{$profileId}.inv");
        self::getDatabase()->delete("{$profileId}.uuid");
        self::getDatabase()->delete("{$profileId}.data");

        $world = Server::getInstance()->getWorldManager()->getWorldByName($profileId);
        if (Server::getInstance()->getWorldManager()->isWorldLoaded($profileId)) {
            Server::getInstance()->getWorldManager()->unloadWorld($world);
        }

        $worldPath = Server::getInstance()->getDataPath().'worlds'.DIRECTORY_SEPARATOR.$profileId;
        if (is_dir($worldPath)) {
            WorldAPI::deleteDirectory($worldPath);
        }

        $player->sendMessage(LanguageAPI::translate($player, 'profile-deleted', ['{profile}' => $name]));
    }

    public static function addCoopRequest(string $player, FrostPlayer $target): void
    {
        $redis = self::getDatabase()->getRedis();

        $sender = $player;
        $targetName = $target->getName();
        $key = "coop:invites:{$sender}";

        $redis->sAdd($key, $targetName);

        Utils::executeLater(static function () use ($redis, $key, $targetName) {
            if ($redis->sIsMember($key, $targetName)) {
                $redis->sRem($key, $targetName);
            }
        }, 60 * 20);

        CommunicationAPI::sendMessageToPlayer("profilemenu.coop-invite-received", $player, ['{player}' => $sender]);
    }

    public static function getCoopRequests(string $playerName): array
    {
        return self::getDatabase()->getRedis()->smembers("coop:invites:{$playerName}") ?? [];
    }

    /**
     * @throws \JsonException
     */
    public static function accpetCoopRequest(FrostPlayer $player, string $name): void
    {
        $player->saveProfiles();

        $uuid = self::getDatabase()->get("{$name}.uuid");
        $id = self::getDatabase()->get("profile.{$uuid}.id");

        $data = json_decode(self::getDatabase()->get("{$id}.data"), true, 512);
        $members = json_decode($data['members'], true, 512);
        $members[] = $player->getUniqueId()->toString();

        $data['members'] = json_encode($members);

        self::getDatabase()->set("{$id}.data", json_encode($data));

        $player->setPermissions($id, $player->getUniqueId()->toString(), self::$permissions);

        $profiles = $player->getProfiles();
        $profiles[] = $id;

        $player->setCurrentProfileID($id);
        $player->setProfiles($profiles);

        $player->setSession($id);
        $player->getSession()->loadAll();

        $player->getInventory()->clearAll();
        $player->getArmorInventory()->clearAll();
        $player->getOffHandInventory()->clearAll();
        $player->getEnderInventory()->clearAll();
        $player->getXpManager()->setXpAndProgress(0, 0);
        $player->getEffects()->clear();
        $player->getInventory()->setItem(8, API::getItem(CustomItemIds::SKYBLOCK_MENU));

        $playerName = $player->getName();
        if (self::getDatabase()->getRedis()->sIsMember("coop:invites:{$playerName}", $name)) {
            self::getDatabase()->getRedis()->sRem("coop:invites:{$playerName}", $name);
        }

        IslandAPI::teleportToIsland($player);

        $player->sendMessage(LanguageAPI::translate($player, 'coop.join', ['{profile}' => $name]));

        $target = Server::getInstance()->getPlayerExact($name);
        if ($target instanceof FrostPlayer) {
            $target->sendMessage(LanguageAPI::translate($target, 'coop.join-you', ['{player}' => $player->getName()]));
        }
    }

    public static function removeMember(FrostPlayer $player, string $name): void
    {
        $uuid = self::getDatabase()->get("{$name}.uuid");

        $data = $player->getProfileData($player->getCurrentProfileID());
        $members = json_decode($data['members'], true);
        $members = Utils::removeKeyFromArray($members, $uuid);
        $data['members'] = json_encode($members);

        $player->setProfileData($player->getCurrentProfileID(), $data);

        $uuid = self::getDatabase()->get("{$name}.uuid");
        $playerID = $player->getCurrentProfileID();
        $id = self::getDatabase()->get("profile.{$uuid}.id");

        $profiles = json_decode(self::getDatabase()->get("profile.{$uuid}.profiles"), true);
        $profiles = Utils::removeKeyFromArray($profiles, $playerID);
        self::getDatabase()->set("profile.{$uuid}.profiles", json_encode($profiles));

        self::getDatabase()->delete("{$playerID}.permissions.{$uuid}");

        $player->sendMessage(LanguageAPI::translate($player, 'coop.you-kick', ['{player}' => $name]));

        if ($playerID === $id) {
            if (CommunicationAPI::isOnline($name)) {
                CommunicationAPI::sendMessageToPlayer('coop.kick', $name, ['{player}' => $player->getName()]);
                CommunicationAPI::kickCoopPlayer($uuid);
                self::getDatabase()->delete("profile.{$uuid}.id");
                return;
            }
        }
    }

    public static function getEncodeInventory(FrostPlayer $player): array
    {
        return [
            'armor' => Utils::encodeContentsToB64($player->getArmorInventory()->getContents()),
            'inventory' => Utils::encodeContentsToB64($player->getInventory()->getContents()),
            'offhand' => Utils::encodeContentsToB64($player->getOffHandInventory()->getContents()),
            'enderchest' => Utils::encodeContentsToB64($player->getEnderInventory()->getContents()),
            'level' => $player->getXpManager()->getXpLevel(),
            'progress' => $player->getXpManager()->getXpProgress(),
        ];
    }

    /**
     * @throws \JsonException
     */
    public static function trasferOwnership(FrostPlayer $player, string $name): void
    {
        $uuid = self::getDatabase()->get("{$name}.uuid");

        $id = $player->getCurrentProfileID();

        $data = $player->getProfileData($id);
        $data['owner'] = $uuid;

        $profileName = $data['name'];
        $member = json_decode($data['members'], true, 512);
        $members = Utils::removeKeyFromArray($member, $uuid);
        $members[] = $player->getUniqueId()->toString();

        $data['members'] = json_encode($members);

        $player->setProfileData($id, $data);
        $player->setPermissions($id, $player->getUniqueId()->toString(), self::$permissions);

        $player->sendMessage('§eTransferred ownership to §a'.$name);
        $target = Server::getInstance()->getPlayerExact($name);
        if ($target instanceof FrostPlayer) {
            $target->sendMessage('§eYou are now the owner of §a'.$profileName);
        }
    }

    public static function leaveProfile(FrostPlayer $player, string $profileId): void
    {
        $profiles = $player->getProfiles();
        $newProfiles = Utils::removeKeyFromArray($profiles, $profileId);
        $player->setProfiles($newProfiles);

        $data = json_decode(self::getDatabase()->get("{$profileId}.data"), true);
        $members = json_decode($data['members'], true);
        $newMembers = json_encode(Utils::removeKeyFromArray($members, $player->getUniqueId()->toString()));
        $data['members'] = $newMembers;
        $name = $data['name'];

        self::getDatabase()->set("{$profileId}.data", json_encode($data));
        self::getDatabase()->delete("{$profileId}.permissions.{$player->getUniqueId()->toString()}");

        MessageAPI::sendSuccess($player, 'coop.leave', ['{profile}' => $name]);

        Utils::transferToIsland($player);
    }

    public static function loadDecodeInventory(FrostPlayer $player, string $id): void
    {
        $data = json_decode(self::getDatabase()->get("{$id}.{$player->getUniqueId()->toString()}.inv") ?? '[]', true);

        if (empty($data)) {
            return;
        }

        $armor = Utils::decodeContentsToB64($data['armor']);
        $inventory = Utils::decodeContentsToB64($data['inventory']);
        $offhand = Utils::decodeContentsToB64($data['offhand']);
        $enderchest = Utils::decodeContentsToB64($data['enderchest']);
        $level = $data['level'];
        $progress = $data['progress'];

        $player->getArmorInventory()->setContents($armor);
        $player->getInventory()->setContents($inventory);
        $player->getOffHandInventory()->setContents($offhand);
        $player->getEnderInventory()->setContents($enderchest);
        $player->getXpManager()->setXpAndProgress($level, $progress);
    }

    public static function hasProfilePermissions(FrostPlayer $player, string $permission): bool
    {
        $id = $player->getCurrentProfileID();
        $profileData = $player->getProfileData($id);

        if (null === $profileData) {
            return false;
        }

        $ownerUuid = $profileData['owner'];
        $permissions = $player->getPermissions($id, $player->getUniqueId()->toString());

        if ($player->getUniqueId()->toString() === $ownerUuid) {
            return true;
        }

        return $permissions[$permission] ?? false;
    }

    public static function getProfileLimit(string $uuid, ?FrostPlayer $player = null): int
    {
        if (null !== $player) {
            $rank = $player->getSession()->getRank()->getName();
        } else {
            $rank = self::getDatabase()->get("rank.{$uuid}");
        }

        switch ($rank) {
            default:
                $value = 2;

                break;
        }

        return $value;
    }

    public static function getProfileName(FrostPlayer $player): string
    {
        $id = $player->getCurrentProfileID();
        $profileData = $player->getProfileData($id);

        return $profileData['name'] ?? 'Unknown';
    }
}
