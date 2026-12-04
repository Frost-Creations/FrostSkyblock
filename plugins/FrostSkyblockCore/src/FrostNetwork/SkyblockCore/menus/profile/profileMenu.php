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

namespace FrostNetwork\SkyblockCore\menus\profile;

use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\IslandAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\sessions\Session;

class profileMenu
{
    public static function send(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            $profiles = $player->getProfiles();
            if (0 === $data) {
                if (count($profiles) < ProfileAPI::getProfileLimit($player->getUniqueId()->toString(), $player)) {
                    self::profileTypes($player);
                } else {
                    $player->sendMessage(LanguageAPI::Translate($player, 'profilemenu.limit'));
                }
            } else {
                $selectedIndex = $data - 1;
                if (isset($profiles[$selectedIndex])) {
                    $profileId = $profiles[$selectedIndex];

                    if ($profileId === $player->getCurrentProfileID()) {
                        if (ProfileAPI::hasProfilePermissions($player, '')) {
                            self::currentProfile($player);

                            return;
                        }

                        self::leaveProfile($player, $profileId);

                        return;
                    }
                    self::switchProfile($player, $profileId);
                }
            }
        });

        $form->setTitle('§l§o§n§g'.LanguageAPI::Translate($player, 'profilemenu.title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.content'));
        $form->addButton(LanguageAPI::Translate($player, 'profilemenu.create')."\n§bClick To Create");

        $profiles = $player->getProfiles();
        foreach ($profiles as $profileId) {
            if (!is_string($profileId)) {
                continue;
            }

            $profileData = $player->getProfileData($profileId);
            $profileName = $profileData['name'] ?? 'Unknown';
            $prefix = ($player->getCurrentProfileID() === $profileId) ? ' §e(Current)' : '';
            $form->addButton("{$profileName}{$prefix} \n§bClick To Open Menu");
        }

        $player->sendForm($form);
    }

    public static function inviteCoops(FrostPlayer $player): void
    {
        $players = CommunicationAPI::getOnlinePlayersList();
        $eligiblePlayers = [];

        foreach ($players as $onlinePlayer) {
            $uuid = Main::getInstance()->getDatabase()->get("{$onlinePlayer}.uuid");
            $id = Main::getInstance()->getDatabase()->get("profile.{$uuid}.id");
            $profile = Main::getInstance()->getDatabase()->get("profile.{$uuid}.profiles") ?? '[]';
            $profiles = json_decode($profile, true);
            $session = new Session($id);

            if (ProfileAPI::getProfileLimit($uuid) > count($profiles) && $player->getName() !== $onlinePlayer) {
                $eligiblePlayers[] = $onlinePlayer;
            }
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($eligiblePlayers) {
            if (null === $data) {
                return;
            }

            $selectedPlayer = $eligiblePlayers[$data];
            ProfileAPI::addCoopRequest($selectedPlayer, $player);
            MessageAPI::sendSuccess($player, 'profilemenu.coop-invite-sent', ['{player}' => $selectedPlayer]);
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.coop-invite-title'));

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $form->addButton($eligiblePlayer);
        }
        $player->sendForm($form);
    }

    public static function visitorSettings(FrostPlayer $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            if (null === $data) {
                return;
            }

            IslandAPI::setVisitSettings($player, $data[0]);
        });
        $form->setTitle('§c§u§s§t§o§m'.LanguageAPI::Translate($player, 'profilemenu.visitor-title'));
        $form->addToggle('Visiters Settings', IslandAPI::getVisitSettings($player->getCurrentProfileID()));
        $player->sendForm($form);
    }

    public static function coopRequests(FrostPlayer $player): void
    {
        $requets = [];
        $requets = ProfileAPI::getCoopRequests($player->getName());

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($requets) {
            if (null === $data) {
                return;
            }

            $name = $requets[$data];
            ProfileAPI::accpetCoopRequest($player, $name);
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.coop-request-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.coop-request-content'));

        foreach ($requets as $request) {
            $form->addButton($request);
        }

        $player->sendForm($form);
    }

    private static function switchProfile(FrostPlayer $player, string $profileId): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($profileId) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    ProfileAPI::switchProfile($player, $profileId);

                    break;

                case 1:
                    if (ProfileAPI::hasProfilePermissions($player, 'owner')) {
                        if (0 == count(json_decode($player->getProfileData($profileId)['members'], true))) {
                            self::deleteProfile($player, $profileId);

                            return;
                        }

                        $player->sendMessage(LanguageAPI::translate($player, 'cant-delete-profile'));

                        return;
                    }

                    break;
            }
        });

        $profileType = $player->getProfileData($profileId)['type'];
        $uuid = $player->getUniqueId()->toString();
        $economy = json_decode(Main::getInstance()->getDatabase()->get("{$profileId}.{$uuid}.economy") ?? '[]', true);
        $money = $economy['money'] ?? 0;
        $createUnix = $player->getProfileData($profileId)['creationUnix'];
        $playtime = gmdate('H:i:s', $player->getPlayTime($profileId));
        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.switch-title'));
        $form->setContent("§rProfile Type: §e{$profileType} \n\n§rYour Balance: §e{$money}\n\n§e{$createUnix}\n\n§rPlayTime: §e{$playtime}\n");
        $form->addButton(LanguageAPI::Translate($player, 'profilemenu.switch'));

        if (ProfileAPI::hasProfilePermissions($player, 'owner')) {
            $form->addButton(LanguageAPI::Translate($player, 'profilemenu.delete'));
        } else {
            $form->addButton(LanguageAPI::Translate($player, 'profilemenu.leave'));
        }

        $player->sendForm($form);
    }

    private static function profileTypes(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    ProfileAPI::createProfile($player, true, 'default');

                    break;

                case 1:
                    ProfileAPI::createProfile($player, true, 'ironman');

                    break;
            }
        });
        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.type-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.type-content'));
        $form->addButton('Default');
        $form->addButton('IronMan');
        $player->sendForm($form);
    }

    private static function leaveProfile(FrostPlayer $player, string $profileId): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($profileId) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    ProfileAPI::leaveProfile($player, $profileId);

                    break;

                case 1:
                    self::send($player);

                    break;
            }
        });
        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.leave-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.leave-content'));
        $form->addButton('Yes');
        $form->addButton('No');
        $player->sendForm($form);
    }

    private static function deleteProfile(FrostPlayer $player, string $profileId): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($profileId) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    ProfileAPI::deleteProfile($player, $profileId);

                    break;

                case 1:
                    self::send($player);

                    break;
            }
        });
        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.delete-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.delete-content'));
        $form->addButton('Yes');
        $form->addButton('No');
        $player->sendForm($form);
    }

    private static function currentProfile(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::coopSettings($player);

                    break;

                case 1:
                    self::visitorSettings($player);

                    break;

                case 2:
                    self::changeSpawnPoint($player);

                    break;

                case 3:
                    self::trasferOwnerShip($player);

                    break;
            }
        });

        $profileId = $player->getCurrentProfileID();
        $profileType = $player->getProfileData($profileId)['type'];
        $money = EconomyAPI::getMoney($player);
        $creationUnix = $player->getProfileData($profileId)['creationUnix'];
        $playtime = gmdate('H:i:s', $player->getPlayTime());
        $form->setTitle('§l§o§n§g'.LanguageAPI::Translate($player, 'profilemenu.current-title'));
        $form->setContent("§rProfile Type: §e{$profileType} \n\n§rYour Balance: §e{$money}\n\n§rCreate on: §e{$creationUnix}\n\n§rPlayTime: §e{$playtime}\n");
        $form->addButton('Coop Settings');
        $form->addButton('Visitor Settings');
        $form->addButton('Change Spawn Point');
        $form->addButton('Trasfer Ownership');
        $player->sendForm($form);
    }

    private static function changeSpawnPoint(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    if (EconomyAPI::getMoney($player) >= 10000) {
                        EconomyAPI::removeMoney($player, 10000, 'island spawn change');
                        IslandAPI::setIslandSpawn($player);
                        $player->sendMessage(LanguageAPI::translate($player, 'spawn-set'));

                        return;
                    }
                    $player->sendMessage(LanguageAPI::translate($player, 'no-money'));

                    break;
            }
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.change-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.change-content', ['{location}' => $player->getLocation()]));
        $form->addButton('Change Spawn');
        $player->sendForm($form);
    }

    private static function coopSettings(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::manageCoops($player);

                    break;

                case 1:
                    self::inviteCoops($player);

                    break;

                case 2:
                    self::kickCoops($player);

                    break;
            }
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.coop-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.coop-content'));
        $form->addButton('Manage Coops');
        $form->addButton('Invite Coops');
        $form->addButton('Kick Coops');
        $player->sendForm($form);
    }

    private static function manageCoops(FrostPlayer $player): void
    {
        if (0 == count(json_decode($player->getProfileData($player->getCurrentProfileID())['members'], true))) {
            $player->sendMessage(LanguageAPI::translate($player, 'no-members'));

            return;
        }

        $players = json_decode($player->getProfileData($player->getCurrentProfileID())['members'], true);

        $eligiblePlayers = [];

        foreach ($players as $onlinePlayer) {
            $eligiblePlayers[] = $onlinePlayer;
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($eligiblePlayers) {
            if (null === $data) {
                return;
            }

            $selectedPlayer = $eligiblePlayers[$data];
            self::setPermission($player, $selectedPlayer);
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.manager-title'));

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $name = Main::getInstance()->getDatabase()->get("{$eligiblePlayer}.name");
            $form->addButton($name);
        }

        $player->sendForm($form);
    }

    private static function trasferOwnerShip(FrostPlayer $player): void
    {
        if (0 == count(json_decode($player->getProfileData($player->getCurrentProfileID())['members'], true))) {
            $player->sendMessage(LanguageAPI::translate($player, 'no-members'));

            return;
        }

        $players = json_decode($player->getProfileData($player->getCurrentProfileID())['members'], true);

        $eligiblePlayers = [];

        foreach ($players as $onlinePlayer) {
            $eligiblePlayers[] = $onlinePlayer;
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($eligiblePlayers) {
            if (null === $data) {
                return;
            }

            $selectedPlayer = $eligiblePlayers[$data];
            $name = Main::getInstance()->getDatabase()->get("{$selectedPlayer}.name");
            self::trasferOwnerShipConfrom($player, $name);
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.trasfer-title'));

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $name = Main::getInstance()->getDatabase()->get("{$eligiblePlayer}.name");
            $form->addButton($name);
        }

        $player->sendForm($form);
    }

    private static function trasferOwnerShipConfrom(FrostPlayer $player, string $name): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($name) {
            if (null === $data) {
                return;
            }

            if (0 === $data) {
                ProfileAPI::trasferOwnerShip($player, $name);
            }
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.owner-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.owner-content', ['{player}' => $name]));
        $form->addButton('Yes');
        $form->addButton('No');
        $player->sendForm($form);
    }

    private static function kickCoops(FrostPlayer $player): void
    {
        if (0 == count(json_decode($player->getProfileData($player->getCurrentProfileID())['members'], true))) {
            $player->sendMessage(LanguageAPI::translate($player, 'no-members'));

            return;
        }

        $players = json_decode($player->getProfileData($player->getCurrentProfileID())['members'], true);

        $eligiblePlayers = [];

        foreach ($players as $onlinePlayer) {
            $eligiblePlayers[] = $onlinePlayer;
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($eligiblePlayers) {
            if (null === $data) {
                return;
            }

            $selectedPlayer = $eligiblePlayers[$data];
            $name = Main::getInstance()->getDatabase()->get("{$selectedPlayer}.name");
            self::kickCoopsConfrom($player, $name);
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.kick-title'));

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $name = Main::getInstance()->getDatabase()->get("{$eligiblePlayer}.name");
            $form->addButton($name);
        }

        $player->sendForm($form);
    }

    private static function kickCoopsConfrom(FrostPlayer $player, string $name): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($name) {
            if (null === $data) {
                return;
            }

            if (0 === $data) {
                ProfileAPI::removeMember($player, $name);
            }
        });

        $form->setTitle(LanguageAPI::Translate($player, 'profilemenu.kick-title'));
        $form->setContent(LanguageAPI::Translate($player, 'profilemenu.kick-content', ['{player}' => $name]));
        $form->addButton('Yes');
        $form->addButton('No');
        $player->sendForm($form);
    }

    private static function setPermission(FrostPlayer $player, string $uuid): void
    {
        $permissions = $player->getPermissions($player->getCurrentProfileID(), $uuid);

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($permissions, $uuid) {
            if (null === $data) {
                return;
            }

            $permissions['place'] = $data[0];
            $permissions['break'] = $data[1];
            $permissions['interact'] = $data[2];
            $permissions['minion'] = $data[3];
            $permissions['drop'] = $data[4];
            $permissions['wand'] = $data[5];
            $permissions['bank'] = $data[6];

            $player->setPermissions($player->getCurrentProfileID(), $uuid, $permissions);
        });
        $form->setTitle('§c§u§s§t§o§m'.LanguageAPI::Translate($player, 'profilemenu.permission-title'));
        $form->addToggle('Block Place', $permissions['place'] ?? false);
        $form->addToggle('Block Break', $permissions['break'] ?? false);
        $form->addToggle('Interaction', $permissions['interact'] ?? false);
        $form->addToggle('Minion Menu', $permissions['minion'] ?? false);
        $form->addToggle('Items Drop', $permissions['drop'] ?? false);
        $form->addToggle('BuilderWand', $permissions['wand'] ?? false);
        $form->addToggle('Bank', $permissions['bank'] ?? false);
        $player->sendForm($form);
    }
}
