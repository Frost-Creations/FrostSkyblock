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

class EconomyLogAPI extends BaseAPI
{
    public static function logTransaction(FrostPlayer $player, string $type, float $amount, string $action, string $source = 'unknown'): void
    {
        $profileId = $player->getCurrentProfileID();
        $timestamp = time();
        $logKey = "economy_log:{$profileId}";

        $logEntry = [
            'timestamp' => $timestamp,
            'type' => $type,
            'action' => $action,
            'amount' => $amount,
            'source' => $source,
            'balance_after' => 'money' === $type ? EconomyAPI::getMoney($player) : EconomyAPI::getGems($player),
        ];

        $existingLogs = self::getDatabase()->get($logKey);
        $logs = $existingLogs ? json_decode($existingLogs, true) : [];

        $logs[] = $logEntry;

        if (count($logs) > 100) {
            $logs = array_slice($logs, -100);
        }

        self::getDatabase()->set($logKey, json_encode($logs));
    }

    public static function getLogs(string $profileId): array
    {
        $logKey = "economy_log:{$profileId}";
        $logs = self::getDatabase()->get($logKey);

        return $logs ? json_decode($logs, true) : [];
    }
}
