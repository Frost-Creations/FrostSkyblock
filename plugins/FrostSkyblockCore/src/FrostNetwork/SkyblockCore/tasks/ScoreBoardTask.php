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

namespace FrostNetwork\SkyblockCore\tasks;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\CalendarAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\objective\ObjectiveAPI;
use FrostNetwork\SkyblockCore\api\ScoreBoardAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\scheduler\Task;

class ScoreBoardTask extends Task
{
    private string $serverIp;
    private FrostPlayer $frostPlayer;

    public function __construct(FrostPlayer $frostPlayer)
    {
        $this->serverIp = 'play.frostnetwork.net';
        $this->frostPlayer = $frostPlayer;
    }

    public function onRun(): void
    {
        $this->updateScoreboard($this->frostPlayer);
    }

    private function updateScoreboard(FrostPlayer $player): void
    {
        $data = [
            'balance' => EconomyAPI::getScoreBoard($player),
            'time' => CalendarAPI::getCurrentSeason().' '.(string) CalendarAPI::getCurrentDay().'',
            'clock' => CalendarAPI::getCurrentTime(),
            'objective' => ObjectiveAPI::getCurrentObjective($player)?->getName(),
            'area' => API::getPlayerWorld($player),
        ];

        ScoreBoardAPI::removeScoreboard($player, 'ScoreBoard');
        ScoreBoardAPI::createScoreboard($player, 'fr.frost.scoreboard', 'ScoreBoard');

        $objectiveLines = [];

        if (API::isHubServer()) {
            if (!ObjectiveAPI::hasCompletedObjective($player, 'jade')) {
                $objectiveLines = ['§r §0  ', '§rObjective:   ', "§e{$data['objective']}      §r"];
            }
        } else {
            if (!ObjectiveAPI::hasCompletedObjective($player, 'go-to-portal')) {
                $objectiveLines = ['§r §0  ', '§rObjective:   ', "§e{$data['objective']}      §r"];
            }
        }

        $lines = [
            '§r §4 §5',
            '§r',
            "§r {$data['time']}",
            "§7 {$data['clock']}",
            '§e §1',
            "§r{$data['area']}",
            '§b §c §r',
            "§rPurse: §6{$data['balance']}",
        ];

        $ipLines = ['§r §8  ', "§r§e{$this->serverIp} "];

        $lines = array_merge($lines, $objectiveLines, $ipLines);

        foreach ($lines as $index => $line) {
            ScoreBoardAPI::setScoreboardEntry($player, $index, $line, 'ScoreBoard');
        }
    }
}
