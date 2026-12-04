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
use FrostNetwork\SkyblockCore\tasks\ActionBarTask;
use FrostNetwork\SkyblockCore\tasks\AntiAfkTask;
use FrostNetwork\SkyblockCore\tasks\PlayerCoopKick;
use FrostNetwork\SkyblockCore\tasks\ScoreBoardTask;
use FrostNetwork\SkyblockCore\tasks\StatsRegenTask;
use FrostNetwork\SkyblockCore\tasks\TempRankTask;

class TaskAPI extends BaseAPI
{
    private static array $tasks = [];

    public static function registerPlayerTask(FrostPlayer $player): void
    {
        self::registerPlayerTasks($player);
    }

    public static function registerPlayerTasks(FrostPlayer $player): void
    {
        self::$tasks[$player->getUniqueId()->toString()]['action'] = self::getSource()->getScheduler()->scheduleRepeatingTask(new ActionBarTask($player), 10);
        self::$tasks[$player->getUniqueId()->toString()]['status'] = self::getSource()->getScheduler()->scheduleRepeatingTask(new StatsRegenTask($player), 40);
        self::$tasks[$player->getUniqueId()->toString()]['scoreboard'] = self::getSource()->getScheduler()->scheduleRepeatingTask(new ScoreBoardTask($player), 10);
        self::$tasks[$player->getUniqueId()->toString()]['rank'] = self::getSource()->getScheduler()->scheduleRepeatingTask(new TempRankTask($player), 40);
        self::$tasks[$player->getUniqueId()->toString()]['afk'] = self::getSource()->getScheduler()->scheduleRepeatingTask(new AntiAfkTask($player), 20);
        self::$tasks[$player->getUniqueId()->toString()]['coop'] = self::getSource()->getScheduler()->scheduleRepeatingTask(new PlayerCoopKick($player), 20);
    }

    public static function removePlayerTask(FrostPlayer $player): void
    {
        $playerID = $player->getUniqueId()->toString();
        if (isset(self::$tasks[$playerID])) {
            foreach (self::$tasks[$playerID] as $task) {
                $task->cancel();
            }
            unset(self::$tasks[$playerID]);
        }
    }
}
