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

namespace FrostNetwork\SkyblockCore\commands\staff;

use CortexPE\Commando\BaseCommand;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\commands\staff\world\CreateWorldSubCommand;
use FrostNetwork\SkyblockCore\commands\staff\world\DeleteWorldSubCommand;
use FrostNetwork\SkyblockCore\commands\staff\world\ListWorldsSubCommand;
use FrostNetwork\SkyblockCore\commands\staff\world\LoadWorldSubCommand;
use FrostNetwork\SkyblockCore\commands\staff\world\TeleportWorldSubCommand;
use FrostNetwork\SkyblockCore\commands\staff\world\UnloadWorldSubCommand;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\command\CommandSender;

class WorldCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'world', 'Manage worlds', ['mw']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        $sender->sendMessage(LanguageAPI::translate($sender, 'world.usage'));
    }

    public function getPermission(): string
    {
        return 'world.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerSubCommand(new CreateWorldSubCommand());
        $this->registerSubCommand(new DeleteWorldSubCommand());
        $this->registerSubCommand(new TeleportWorldSubCommand());
        $this->registerSubCommand(new ListWorldsSubCommand());
        $this->registerSubCommand(new LoadWorldSubCommand());
        $this->registerSubCommand(new UnloadWorldSubCommand());
    }
}
