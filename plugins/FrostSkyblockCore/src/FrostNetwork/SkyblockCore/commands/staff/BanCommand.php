<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\commands\staff;

use CortexPE\Commando\BaseCommand;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\admin\banMenu;
use pocketmine\command\CommandSender;

class BanCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'ban', 'Ban a player');
    }

    public function prepare(): void
    {
        $this->setPermission($this->getPermission());
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof FrostPlayer) {
            $sender->sendMessage('§cThis command can only be used in-game.');

            return;
        }

        if (!$sender->hasPermission('admin.cmd')) {
            MessageAPI::sendError($sender, 'no-permission');

            return;
        }

        banMenu::send($sender);
    }

    public function getPermission(): string
    {
        return 'admin.cmd';
    }
}
