<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\commands\staff;

use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\api\moderation\ModerationAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;

class UnmuteCommand extends Command
{
    public function __construct()
    {
        parent::__construct('unmute', 'Unmute a player', '/unmute <player>');
        $this->setPermission('admin.cmd');
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool
    {
        if (!$sender instanceof FrostPlayer) {
            $sender->sendMessage('§cThis command can only be used in-game.');

            return false;
        }

        if (!$sender->hasPermission('admin.cmd')) {
            MessageAPI::sendError($sender, 'no-permission');

            return false;
        }

        if (count($args) < 1) {
            $sender->sendMessage('§cUsage: /unmute <player>');

            return false;
        }

        $targetName = $args[0];
        if (!CommunicationAPI::isOnline($targetName)) {
            MessageAPI::sendError($sender, 'moderation.player-not-found', ['name' => $targetName]);

            return false;
        }

        $uuid = Main::getInstance()->getDatabase()->get("{$targetName}.uuid");

        if (!ModerationAPI::isMuted($uuid)) {
            MessageAPI::sendError($sender, 'moderation.not-muted', ['player' => $targetName]);

            return false;
        }

        ModerationAPI::unmute($uuid);

        MessageAPI::sendSuccess($sender, 'moderation.unmute-success', ['player' => $targetName]);

        CommunicationAPI::sendMessageToPlayer('moderation.you-unmuted', $targetName, ['staff' => $sender->getName()], CommunicationAPI::SUCCESS);

        ModerationAPI::broadcastToStaff("§a[UNMUTE] §b{$sender->getName()} §aunmuted §b{$targetName}");

        return true;
    }
}
