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

namespace FrostNetwork\SkyblockCore\commands\players\Economy;

use CortexPE\Commando\args\FloatArgument;
use CortexPE\Commando\args\PlayerArgument;
use CortexPE\Commando\BaseSubCommand;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class RemoveSubCommand extends BaseSubCommand
{
    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        if (!$sender->hasPermission('economy.admin')) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'no-permission'));

            return;
        }

        $playerName = $args['player'];
        $amount = $args['amount'];

        if ($amount <= 0) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'economy.invalid-amount'));

            return;
        }

        $player = Server::getInstance()->getPlayerExact($playerName);
        if (null === $player) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'economy.player-not-found'));

            return;
        }

        $currentBalance = EconomyAPI::getMoney($player);
        if ($currentBalance < $amount) {
            $sender->sendMessage(LanguageAPI::translate($sender, 'economy.insufficient-funds'));

            return;
        }

        EconomyAPI::removeMoney($player, $amount, 'command');
        $sender->sendMessage(LanguageAPI::translate($sender, 'economy.remove-success', ['{player}' => $playerName, '{amount}' => $amount]));
        $player->sendMessage(LanguageAPI::translate($player, 'economy.remove-receive', ['{amount}' => $amount]));
    }

    protected function prepare(): void
    {
        $this->setPermission('economy.admin');
        $this->registerArgument(0, new PlayerArgument('player', false));
        $this->registerArgument(1, new FloatArgument('amount'));
    }
}
