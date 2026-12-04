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

namespace FrostNetwork\SkyblockCore\menus\logs;

use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\EconomyLogAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;

class EconomyLogMenu
{
    public static function showPlayerSelectionForm(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            if (0 === $data) {
                self::showOnlinePlayersForm($player);
            } elseif (1 === $data) {
                self::showOfflinePlayerInputForm($player);
            }
        });

        $form->setTitle('§l§o§n§g§rEconomy Logs');
        $form->setContent('§7Select how to view logs:');
        $form->addButton('§aOnline Players', 'textures/ui/refresh_light');
        $form->addButton('§cOffline Players', 'textures/ui/redX1');

        $player->sendForm($form);
    }

    private static function showOnlinePlayersForm(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            $onlinePlayers = CommunicationAPI::getOnlinePlayersList();
            $selectedPlayer = array_values($onlinePlayers)[$data];

            self::showProfileSelectionForm($player, $selectedPlayer);
        });

        $form->setTitle('§l§o§n§g§rOnline Players');
        $form->setContent('§7Select a player:');

        foreach (CommunicationAPI::getOnlinePlayersList() as $onlinePlayer) {
            $form->addButton('§e'.$onlinePlayer);
        }

        $player->sendForm($form);
    }

    private static function showOfflinePlayerInputForm(FrostPlayer $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            if (null === $data) {
                return;
            }

            $targetName = $data[0] ?? '';
            if (empty($targetName)) {
                $player->sendMessage('§cPlease enter a valid player name.');

                return;
            }

            self::showProfileSelectionForm($player, $targetName);
        });

        $form->setTitle('§l§o§n§g§rOffline Player');
        $form->addInput('§7Player Name:', 'Enter player name');

        $player->sendForm($form);
    }

    private static function showProfileSelectionForm(FrostPlayer $player, string $targetName): void
    {
        $database = Main::getInstance()->getDatabase();
        $uuid = $database->get("{$targetName}.uuid");

        if (!$uuid) {
            $player->sendMessage('§cPlayer not found.');

            return;
        }

        $profiles = json_decode($database->get("profile.{$uuid}.profiles"), true);

        if (!$profiles) {
            $player->sendMessage('§cNo profiles found for this player.');

            return;
        }

        $profileIds = $profiles;
        if (!$profileIds || !is_array($profileIds)) {
            $player->sendMessage('§cInvalid profile data.');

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

            self::showLogsForm($player, $selectedProfileId);
        });

        $form->setTitle('§l§o§n§g§rPlayer Profiles');
        $form->setContent('§7Select a profile:');

        foreach ($profileIds as $profileId) {
            $profileData = $database->get("{$profileId}.data");
            $data = json_decode($profileData, true);
            $name = $data['name'] ?? 'Unknown Profile';
            $form->addButton('§e'.$name);
        }

        $player->sendForm($form);
    }

    private static function showLogsForm(FrostPlayer $player, string $profileId): void
    {
        $logs = EconomyLogAPI::getLogs($profileId);

        if (empty($logs)) {
            $player->sendMessage('§cNo economy logs found for this profile.');

            return;
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {});

        $form->setTitle('§l§o§n§g§rEconomy Logs');
        $content = "§7All transactions:\n\n";

        $allLogs = array_reverse($logs);

        foreach ($allLogs as $log) {
            $timestamp = date('d/m/Y H:i', $log['timestamp']);
            $type = ucfirst($log['type']);
            $action = 'add' === $log['action'] ? '§a+' : '§c-';
            $amount = number_format($log['amount'], 2);
            $balance = number_format($log['balance_after'], 2);

            $content .= "§e{$timestamp} §7- §f{$type} {$action}{$amount} §7(Bal: {$balance}) §8[{$log['source']}]\n";
        }

        $form->setContent($content);
        $form->addButton('§cClose');

        $player->sendForm($form);
    }
}
