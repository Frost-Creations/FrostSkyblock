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
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class TeleportWorldSubCommand extends BaseSubCommand
{
    public function __construct()
    {
        parent::__construct('teleport', 'Teleport to a world', ['tp', 'goto']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        $worldName = $args['world_name'];
        $playerName = $args['player'] ?? null;

        $worldManager = Server::getInstance()->getWorldManager();
        if (!$worldManager->isWorldGenerated($worldName)) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'world.teleport.not_found', ['world' => $worldName]));

            return;
        }

        $world = $worldManager->getWorldByName($worldName);
        if (null === $world) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'world.teleport.not_loaded', ['world' => $worldName]));

            return;
        }

        if (null !== $playerName) {
            $targetPlayer = Server::getInstance()->getPlayerExact($playerName);
            if (!$targetPlayer instanceof FrostPlayer) {
                $sender->sendMessage(LanguageAPI::translate($sender, 'world.teleport.player_not_found', ['player' => $playerName]));

                return;
            }
            $targetPlayer->teleport($world->getSpawnLocation());
            $sender->sendMessage(LanguageAPI::translate($sender, 'world.teleport.player_success', ['player' => $playerName, 'world' => $worldName]));
        } else {
            if (!$sender instanceof FrostPlayer) {
                $sender->sendMessage(LanguageAPI::translate($sender, 'world.teleport.console_error'));

                return;
            }
            $sender->teleport($world->getSpawnLocation());
            $sender->sendMessage(LanguageAPI::translate($sender, 'world.teleport.self_success', ['world' => $worldName]));
        }
    }

    public function getPermission(): string
    {
        return 'world.teleport.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerArgument(0, new RawStringArgument('world_name'));
        $this->registerArgument(1, new RawStringArgument('player', true));
    }
}
