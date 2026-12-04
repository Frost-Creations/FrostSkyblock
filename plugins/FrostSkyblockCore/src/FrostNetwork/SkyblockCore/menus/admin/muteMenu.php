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
use FrostNetwork\SkyblockCore\api\webhook\types\Embed;
use FrostNetwork\SkyblockCore\api\webhook\types\Message;
use FrostNetwork\SkyblockCore\api\webhook\WebhookAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;

class muteMenu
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
            self::muteType($sender, $targetName);
        });

        $form->setTitle('§l§o§n§g§rMute Menu');

        foreach ($eligiblePlayers as $eligiblePlayer) {
            $form->addButton($eligiblePlayer);
        }

        $sender->sendForm($form);
    }

    private static function muteType(FrostPlayer $sender, string $targetName): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $sender, ?int $data) use ($targetName) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::muteReason($sender, $targetName);

                    break;

                case 1:
                    self::tempMute($sender, $targetName);

                    break;
            }
        });

        $form->setTitle('§l§o§n§g§rMute Menu');
        $form->addButton('parment');
        $form->addButton('temp');
        $sender->sendForm($form);
    }

    private static function muteReason(FrostPlayer $sender, string $targetName): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $sender, ?array $data) use ($targetName) {
            if ($data === null ) {
                return;
            }

            if (!CommunicationAPI::isOnline($targetName)) {
                MessageAPI::sendError($sender, 'moderation.player-not-found', ['name' => $targetName]);

                return;
            }

            $reason = (string) $data[0] ?? 'No Reason provided';
            $uuid = Main::getInstance()->getDatabase()->get("{$targetName}.uuid");

            ModerationAPI::mute($uuid, $sender->getName(), $reason);

            MessageAPI::sendSuccess($sender, 'moderation.mute-success', [
                'player' => $targetName,
                'reason' => $reason ?: 'No reason provided',
            ]);

            CommunicationAPI::sendMessageToPlayer('moderation.you-muted', $targetName, [
                'staff' => $sender->getName(),
                'reason' => $reason ?: 'No reason provided',
            ], CommunicationAPI::WARNING);

            ModerationAPI::broadcastToStaff("§4[MUTE] §b{$sender->getName()} §4muted §b{$targetName} §4({$reason})");

            $webhook = new Message();
            $webhook->setContent("");
            $webhook->setAvatar("https://i.ibb.co/9vyMQ0C/logoDM2.png");
            $webhook->setUserName("FrostMute");
            $embed = new Embed();
            $embed->setTitle("FrostMute");
            $embed->setDescription("[MUTE] {$sender->getName()} muted {$targetName} ({$reason})");
            $embed->setColor(0xCC33FF);
            $embed->setFooter("Frost - Mute");
            $embed->setThumbnail("https://juststickers.in/wp-content/uploads/2016/12/mute.png");
            $webhook->setEmbed($embed);

            WebhookAPI::sendWebhook($webhook);
        });

        $form->setTitle('§c§u§s§t§o§m§rMute Menu');
        $form->addInput('Reason...');
        $sender->sendForm($form);
    }

    private static function tempMute(FrostPlayer $sender, string $targetName): void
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

            ModerationAPI::tempMute($uuid, $sender->getName(), $duration, $reason);

            $formattedDuration = ModerationAPI::formatDuration($duration);

            MessageAPI::sendSuccess($sender, 'moderation.tempmute-success', [
                'player' => $targetName,
                'duration' => $formattedDuration,
                'reason' => $reason ?: 'No reason provided',
            ]);

            CommunicationAPI::sendMessageToPlayer('moderation.you-tempmuted', $targetName, [
                'staff' => $sender->getName(),
                'duration' => $formattedDuration,
                'reason' => $reason ?: 'No reason provided',
            ], CommunicationAPI::WARNING);

            ModerationAPI::broadcastToStaff("§c[TEMP MUTE] §b{$sender->getName()} §ctemporarily muted §b{$targetName} §cfor §b{$formattedDuration}");

            $webhook = new Message();
            $webhook->setContent("");
            $webhook->setAvatar("https://i.ibb.co/9vyMQ0C/logoDM2.png");
            $webhook->setUserName("FrostMute");

            $embed = new Embed();
            $embed->setTitle("FrostMute");
            $embed->setDescription("[TEMP MUTE] {$sender->getName()} temporarily muted {$targetName} for {$formattedDuration}");
            $embed->setColor(0xCC33FF);
            $embed->setFooter("Frost - Mute");
            $embed->setThumbnail("https://juststickers.in/wp-content/uploads/2016/12/mute.png");
            $webhook->setEmbed($embed);

            WebhookAPI::sendWebhook($webhook);
        });

        $form->setTitle('§c§u§s§t§o§m§rMuted Menu');
        $form->addInput('Duration 1m, 1h, 1d....');
        $form->addDivider();
        $form->addInput('Reason...');
        $sender->sendForm($form);
    }
}
