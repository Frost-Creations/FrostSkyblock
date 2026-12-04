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

namespace FrostNetwork\SkyblockCore\commands\staff\world;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseSubCommand;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\worldAPI\WorldAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class DeleteWorldSubCommand extends BaseSubCommand
{
    public function __construct()
    {
        parent::__construct('delete', 'Delete an existing world', ['del', 'remove']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        $worldName = $args['world_name'];

        $worldManager = Server::getInstance()->getWorldManager();
        if (!$worldManager->isWorldGenerated($worldName)) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'world.delete.not_found', ['world' => $worldName]));

            return;
        }

        $world = $worldManager->getWorldByName($worldName);
        if (null !== $world) {
            foreach ($world->getPlayers() as $player) {
                $player->teleport($worldManager->getDefaultWorld()->getSpawnLocation());
            }
            $worldManager->unloadWorld($world);
        }

        $worldPath = Server::getInstance()->getDataPath().'worlds'.DIRECTORY_SEPARATOR.$worldName;
        if (is_dir($worldPath)) {
            WorldAPI::deleteDirectory($worldPath);
        }

        $sender->sendMessage(LanguageAPI::translate($sender, 'world.delete.success', ['world' => $worldName]));
    }

    public function getPermission(): string
    {
        return 'world.delete.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerArgument(0, new RawStringArgument('world_name'));
    }
}
