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

namespace FrostNetwork\SkyblockCore\commands\players;

use CortexPE\Commando\BaseCommand;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\commands\players\Economy\AddSubCommand;
use FrostNetwork\SkyblockCore\commands\players\Economy\BalanceSubCommand;
use FrostNetwork\SkyblockCore\commands\players\Economy\RemoveSubCommand;
use FrostNetwork\SkyblockCore\commands\players\Economy\SetSubCommand;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\command\CommandSender;

class EconomyCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'economy', 'Manage player economy.', ['eco']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        if (!$sender->hasPermission('economy.cmd')) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'no-permission'));

            return;
        }

        $sender->sendMessage(LanguageAPI::translate($sender, 'economy.usage'));
    }

    public function getPermission(): string
    {
        return 'economy.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerSubCommand(new BalanceSubCommand('balance', 'Check your balance'));
        $this->registerSubCommand(new AddSubCommand('add', 'Add money to a player'));
        $this->registerSubCommand(new RemoveSubCommand('remove', 'Remove money from a player'));
        $this->registerSubCommand(new SetSubCommand('set', "Set a player's money"));
    }
}
