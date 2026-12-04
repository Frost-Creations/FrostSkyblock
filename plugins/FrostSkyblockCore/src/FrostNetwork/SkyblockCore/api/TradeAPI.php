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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class TradeAPI extends BaseAPI
{
    private static array $tradeRequest = [];

    public static function addTradeRequest(FrostPlayer $player, FrostPlayer $target): void
    {
        $data = self::$tradeRequest[$player->getName()] ?? [];
        $data[] = $target->getName();
        self::$tradeRequest[$player->getName()] = $data;

        Utils::executeLater(function () use ($player, $target) {
            $name = $player->getName();
            self::tradeCancel($name, $target);
        }, 60 * 20);

        $player->sendToasts('§eTrade request', "§rsuccessfully send trade request to {$target->getName()}");
        $target->sendToasts('§eTrade request', "§rRecive trade request from {$player->getName()}");
    }

    public static function tradeCancel(string $name, FrostPlayer $target): void
    {
        if (isset(self::$tradeRequest[$name])) {
            self::$tradeRequest[$name] = array_filter(self::$tradeRequest[$name], fn ($v) => $v !== $target->getName());
        }
    }

    public static function hasTradeRequest(FrostPlayer $player, FrostPlayer $target): bool
    {
        if (!isset(self::$tradeRequest[$player->getName()])) {
            return false;
        }

        return in_array($target->getName(), self::$tradeRequest[$player->getName()], true);
    }
}
