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

namespace FrostNetwork\SkyblockCore\menus\admin;

use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\api\moderation\ModerationAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;

class banMenu
{
    public static function send(FrostPlayer $sender): void
    {
        $players = CommunicationAPI::getOnlinePlayersList();
        $eligiblePlayers = [];

        foreach ($players as $onlinePlayer) {
            if ($sender->getName() !== $onlinePlayer) {
                $eligiblePlayers[] = $onlinePlayer;
            }
        }

        $form = new FrostSimpleForm(function (FrostPlayer $sender, ?int $data) use ($eligiblePlayers) {
            if (null === $data) {
                return;
            }
            $targetName = $eligiblePlayers[$data];
            self::banType($sender, $targetName);
        });

        $form->setTitle('§l§o§n§g§rBan Menu');

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $form->addButton($eligiblePlayer);
        }

        $sender->sendForm($form);
    }

    public static function unBan(FrostPlayer $player): void
    {
        $allBans = ModerationAPI::getAllBans();
        $banData = [];

        foreach ($allBans as $ban) {
            $banData = $ban;

            break;
        }

        $form = new FrostSimpleForm(function (FrostPlayer $sender, ?int $data) use ($banData) {
            if (null === $data) {
                return;
            }

            $uuid = $banData[$data]['uuid'];
            $playerName = $banData[$data]['name'];

            ModerationAPI::unban($uuid);
            MessageAPI::sendSuccess($sender, 'moderation.unban-success', ['player' => $playerName]);
            ModerationAPI::broadcastToStaff("§a[UNBAN] §b{$sender->getName()} §aunbanned §b{$playerName}");
        });
        $form->setTitle('§l§o§n§g§rBan Menu');
        foreach ($banData['name'] as $banPlayers) {
            $form->addButton($banPlayers);
        }
        $player->sendForm($form);
    }

    private static function banType(FrostPlayer $sender, string $targetName): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $sender, ?int $data) use ($targetName) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::banReason($sender, $targetName);

                    break;

                case 1:
                    self::tempBan($sender, $targetName);

                    break;
            }
        });

        $form->setTitle('§l§o§n§g§rBan Menu');
        $form->addButton('parment');
        $form->addButton('temp');
        $sender->sendForm($form);
    }

    private static function banReason(FrostPlayer $sender, string $targetName): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $sender, ?array $data) use ($targetName) {
            if ($data === null ) {
                return;
            }
            
            if (!CommunicationAPI::isOnline($targetName)) {
                MessageAPI::sendError($sender, 'moderation.player-not-found', ['name' => $targetName]);

                return;
            }

            $reason = (string) $data[0] ?? 'No Reason Provide';
            $uuid = Main::getInstance()->getDatabase()->get("{$targetName}.uuid");

            ModerationAPI::ban($uuid, $targetName, $sender->getName(), $reason);

            MessageAPI::sendSuccess($sender, 'moderation.ban-success', [
                'player' => $targetName,
                'reason' => $reason ?: 'No reason provided',
            ]);

            CommunicationAPI::sendMessageToPlayer('moderation.you-banned', $targetName, [
                'staff' => $sender->getName(),
                'reason' => $reason ?: 'No reason provided',
            ], CommunicationAPI::WARNING);

            ModerationAPI::broadcastToStaff("§4[BAN] §b{$sender->getName()} §4banned §b{$targetName} §4({$reason})");
        });

        $form->setTitle('§c§u§s§t§o§m§rBan Menu');
        $form->addInput('Reason...');
        $sender->sendForm($form);
    }

    private static function tempBan(FrostPlayer $sender, string $targetName): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $sender, ?array $data) use ($targetName) {
            if ($data === null ) {
                return;
            }

            $durationStr = $data[0];
            $reason = (string) $data[2] ?? 'No Reason Provided';
            $duration = ModerationAPI::parseDuration($durationStr);

            if (null === $duration) {
                MessageAPI::sendError($sender, 'moderation.invalid-duration', ['format' => '1d, 2h, 30m, 60s']);

                return;
            }

            if (!CommunicationAPI::isOnline($targetName)) {
                MessageAPI::sendError($sender, 'moderation.player-not-found', ['name' => $targetName]);

                return;
            }

            $uuid = Main::getInstance()->getDatabase()->get("{$targetName}.uuid");

            ModerationAPI::tempBan($uuid, $targetName, $sender->getName(), $duration, $reason);

            $formattedDuration = ModerationAPI::formatDuration($duration);

            MessageAPI::sendSuccess($sender, 'moderation.tempban-success', [
                'player' => $targetName,
                'duration' => $formattedDuration,
                'reason' => $reason ?: 'No reason provided',
            ]);

            CommunicationAPI::sendMessageToPlayer('moderation.you-tempbanned', $targetName, [
                'staff' => $sender->getName(),
                'duration' => $formattedDuration,
                'reason' => $reason ?: 'No reason provided',
            ], CommunicationAPI::WARNING);

            ModerationAPI::broadcastToStaff("§c[TEMP BAN] §b{$sender->getName()} §ctemporarily banned §b{$targetName} §cfor §b{$formattedDuration}");
        });

        $form->setTitle('§c§u§s§t§o§m§rBan Menu');
        $form->addInput('Duration 1m, 1h, 1d....');
        $form->addDivider();
        $form->addInput('Reason...');
        $sender->sendForm($form);
    }
}
