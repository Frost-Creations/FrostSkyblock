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
use FrostNetwork\SkyblockCore\api\worldAPI\IslandGenerator;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\world\generator\GeneratorManager;
use pocketmine\world\WorldCreationOptions;

class CreateWorldSubCommand extends BaseSubCommand
{
    public function __construct()
    {
        parent::__construct('create', 'Create a new world', ['c']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        $worldName = $args['world_name'];
        $generator = $args['generator'] ?? 'void';

        if (Server::getInstance()->getWorldManager()->isWorldGenerated($worldName)) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'world.create.already_exists', ['world' => $worldName]));

            return;
        }

        $worldManager = Server::getInstance()->getWorldManager();
        $options = new WorldCreationOptions();
        $options->setGeneratorClass(GeneratorManager::getInstance()->getGenerator($generator)?->getGeneratorClass() ?? IslandGenerator::class);

        $worldManager->generateWorld($worldName, $options);
        $sender->sendMessage(LanguageAPI::translate($sender, 'world.create.success', ['world' => $worldName]));
    }

    public function getPermission(): string
    {
        return 'world.create.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerArgument(0, new RawStringArgument('world_name'));
        $this->registerArgument(1, new RawStringArgument('generator', true));
    }
}
