<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\commands\staff;

use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\admin\banMenu;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;

class UnbanCommand extends Command
{
    public function __construct()
    {
        parent::__construct('unban', 'Unban a player', '/unban <player>');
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

        banMenu::unBan($sender);

        return true;
    }
}
