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

namespace FrostNetwork\SkyblockCore\utils\Loaders;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\listeners\BrewingListener;
use FrostNetwork\SkyBlockCore\listeners\EnchantListener;
use FrostNetwork\SkyBlockCore\listeners\EntityListener;
use FrostNetwork\SkyBlockCore\listeners\EventListener;
use FrostNetwork\SkyBlockCore\listeners\FishingListener;
use FrostNetwork\SkyblockCore\listeners\FrostListener;
use FrostNetwork\SkyBlockCore\listeners\HubListener;
use FrostNetwork\SkyBlockCore\listeners\IslandListener;
use FrostNetwork\SkyblockCore\listeners\ModerationListener;
use FrostNetwork\SkyblockCore\listeners\PetListener;
use FrostNetwork\SkyblockCore\listeners\PotionListener;
use FrostNetwork\SkyblockCore\listeners\SlayerListener;
use FrostNetwork\SkyblockCore\Main;

final class ListenersLoader
{
    public static function init(): void
    {
        $listeners = [
            new EventListener(),
            new EntityListener(),
            new FishingListener(),
            new EnchantListener(),
            new FrostListener(),
            new ModerationListener(),
            new SlayerListener(),
            new BrewingListener(),
            new PotionListener(),
            new PetListener(),
        ];

        if (API::isHubServer()) {
            $listeners[] = new HubListener();
        }

        if (API::isIslandServer()) {
            $listeners[] = new IslandListener();
        }

        foreach ($listeners as $event) {
            Main::getInstance()->getServer()->getPluginManager()->registerEvents($event, Main::getInstance());
        }

        $count = count($listeners);
        Main::getInstance()->getLogger()->info("§c{$count}§f event register !");
    }
}
