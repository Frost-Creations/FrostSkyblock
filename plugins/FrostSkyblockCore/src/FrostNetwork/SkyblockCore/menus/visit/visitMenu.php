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

namespace FrostNetwork\SkyblockCore\menus\visit;

use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\IslandAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;

class visitMenu
{
    public static function visitIsland(FrostPlayer $player): void
    {
        $players = CommunicationAPI::getOnlinePlayersList();
        $eligiblePlayers = [];

        foreach ($players as $onlinePlayer) {
            if ($player->getName() !== $onlinePlayer) {
                $eligiblePlayers[] = $onlinePlayer;
            }
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($eligiblePlayers) {
            if (null === $data) {
                return;
            }

            $selectedPlayer = $eligiblePlayers[$data];
            self::Visit($player, $selectedPlayer);
        });

        $form->setTitle('§l§o§n§g§rVisit Menu');

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $form->addButton($eligiblePlayer);
        }
        $player->sendForm($form);
    }

    public static function Visit(FrostPlayer $player, string $targetName): void
    {
        $database = Main::getInstance()->getDatabase();
        $uuid = $database->get("{$targetName}.uuid");

        if (!$uuid) {
            $player->sendMessage(LanguageAPI::translate($player, 'visit-menu.player-not-found'));

            return;
        }

        $profiles = json_decode($database->get("profile.{$uuid}.profiles"), true);
        $currentProfile = $database->get("profile.{$uuid}.id");

        if (!$profiles) {
            $player->sendMessage(LanguageAPI::translate($player, 'visit-menu.no-profiles-found'));

            return;
        }

        $profileIds = $profiles;
        if (!$profileIds || !is_array($profileIds)) {
            $player->sendMessage(LanguageAPI::translate($player, 'visit-menu.invalid-profile-data'));

            return;
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($profileIds) {
            if (null === $data) {
                return;
            }

            $selectedProfileId = $profileIds[$data] ?? null;
            if (!$selectedProfileId) {
                return;
            }

            IslandAPI::visitIsland($player, $selectedProfileId);
        });

        $form->setTitle('§l§o§n§g§rPlayer Profiles');
        $form->setContent('§7Select a profile:');

        foreach ($profileIds as $profileId) {
            $profileData = $database->get("{$profileId}.data");
            $data = json_decode($profileData, true);
            $name = $data['name'] ?? 'Unknown Profile';
            $current = $currentProfile === $profileId ? '§aCurrent' : '';
            $bool = '§aVisit '.(IslandAPI::getVisitSettings($profileId) ? '§aEnabled' : '§cDisabled');
            $form->addButton("§e{$name} {$current}\n{$bool}");
        }

        $player->sendForm($form);
    }
}
