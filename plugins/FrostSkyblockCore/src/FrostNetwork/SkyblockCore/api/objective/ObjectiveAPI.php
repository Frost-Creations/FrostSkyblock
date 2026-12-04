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

namespace FrostNetwork\SkyblockCore\api\objective;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\objective\objectives\BreakLog;
use FrostNetwork\SkyblockCore\api\objective\objectives\CraftPickaxe;
use FrostNetwork\SkyblockCore\api\objective\objectives\CraftTable;
use FrostNetwork\SkyblockCore\api\objective\objectives\GoToPortal;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Adam;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Gared;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Jade;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Luke;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Renna;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Seleric;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Walter;
use FrostNetwork\SkyblockCore\api\objective\objectives\npcQuest\Yekrut;
use FrostNetwork\SkyblockCore\api\objective\objectives\Objective;
use FrostNetwork\SkyblockCore\api\objective\objectives\TalkToJerry;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class ObjectiveAPI extends BaseAPI
{
    private static array $objectives = [];

    public static function registerObjectives(): void
    {
        self::$objectives[0] = new BreakLog();
        self::$objectives[1] = new CraftTable();
        self::$objectives[2] = new CraftPickaxe();
        self::$objectives[3] = new TalkToJerry();
        self::$objectives[4] = new GoToPortal();
        self::$objectives[5] = new Yekrut();
        self::$objectives[6] = new Gared();
        self::$objectives[7] = new Seleric();
        self::$objectives[8] = new Adam();
        self::$objectives[9] = new Renna();
        self::$objectives[10] = new Walter();
        self::$objectives[11] = new Luke();
        self::$objectives[12] = new Jade();
    }

    public static function addCompletedObjective(FrostPlayer $player, string $objectiveId, string $objectiveName): void
    {
        $session = $player->getSession();

        $objectives = $session->getObjectives();
        $objectives[] = $objectiveId;
        $session->setObjectives($objectives);

        Utils::playSound($player, 'random.levelup');

        $player->sendMessage(implode("\n", ['§r', '§r§l§6» QUEST COMPLETED «', "§r§r {$objectiveName}", '§r']));
    }

    public static function hasCompletedObjective(FrostPlayer $player, string $objectiveId): bool
    {
        $session = $player->getSession();
        $completedObjectives = $session->getObjectives();

        return in_array($objectiveId, $completedObjectives);
    }

    public static function getCurrentObjective(FrostPlayer $player): ?Objective
    {
        $session = $player->getSession();
        $completedObjectives = $session->getObjectives();

        $objective = null;

        $index = count($completedObjectives);
        if (array_key_exists($index, self::$objectives)) {
            $objective = self::$objectives[$index];
        }

        return $objective;
    }
}
