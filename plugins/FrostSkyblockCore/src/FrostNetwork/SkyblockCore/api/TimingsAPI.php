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

use pocketmine\timings\Timings;
use pocketmine\timings\TimingsHandler;

final class TimingsAPI extends BaseAPI
{
    public static TimingsHandler $databaseAPI;
    public static TimingsHandler $islandAPI;

    public static TimingsHandler $entityAiTick;

    public static TimingsHandler $pathfinding;

    public static TimingsHandler $navigation;

    public static TimingsHandler $goalSelector;
    public static TimingsHandler $goalSelectorCleanup;
    public static TimingsHandler $goalSelectorUpdate;
    public static TimingsHandler $goalSelectorTick;

    public static function init(): void
    {
        self::$databaseAPI = new TimingsHandler('database Tick', group: Timings::GROUP_MINECRAFT);
        self::$islandAPI = new TimingsHandler('island tick', group: Timings::GROUP_MINECRAFT);

        self::$entityAiTick = new TimingsHandler('Entity AI Tick', group: Timings::GROUP_BREAKDOWN);

        self::$pathfinding = new TimingsHandler('Entity Pathfinding', group: Timings::GROUP_BREAKDOWN);

        self::$navigation = new TimingsHandler('Entity Navigation', group: Timings::GROUP_BREAKDOWN);

        self::$goalSelector = new TimingsHandler('Entity Goal Selector', group: Timings::GROUP_BREAKDOWN);
        self::$goalSelectorCleanup = new TimingsHandler('Entity Goal Selector - Cleanup', self::$goalSelector, group: Timings::GROUP_BREAKDOWN);
        self::$goalSelectorUpdate = new TimingsHandler('Entity Goal Selector - Update', self::$goalSelector, group: Timings::GROUP_BREAKDOWN);
        self::$goalSelectorTick = new TimingsHandler('Entity Goal Selector - Tick', self::$goalSelector, group: Timings::GROUP_BREAKDOWN);
    }
}
