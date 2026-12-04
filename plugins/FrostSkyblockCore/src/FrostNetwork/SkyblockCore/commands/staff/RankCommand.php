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

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use FrostNetwork\SkyblockCore\api\rank\RankAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class RankCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'rank', 'set rank of a player.', []);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        $username = $args['username'];
        $rankName = $args['rank'];
        $time = $args['time'] ?? null;
        $duration = null !== $time ? Utils::parseDuration($time) : null;

        $player = Server::getInstance()->getPlayerExact($username);

        if (!$player instanceof FrostPlayer) {
            $sender->sendMessage("§cPlayer '$username' was not found or is offline!");

            return;
        }

        $rank = RankAPI::getRankByName($rankName);

        if (null === $rank) {
            $available = implode(', ', array_map(fn($r) => $r->getName(), RankAPI::getRanks()));
            $sender->sendMessage("§cInvalid rank '$rankName'! Available ranks: §e$available");

            return;
        }

        $player->getSession()->setRank($rank);
        $player->getSession()->setTemporaryTime($duration);

        $sender->sendMessage("§aSuccessfully set {$player->getName()}'s rank to §e{$rank->getName()}" . (null !== $time ? " for {$time}" : "") . "!");
    }

    public function getPermission(): string
    {
        return 'rank.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerArgument(0, new RawStringArgument('username'));
        $this->registerArgument(1, new RawStringArgument('rank'));
        $this->registerArgument(2, new RawStringArgument('time', true));
    }
}
