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

namespace FrostNetwork\SkyblockCore\api\objective\objectives;

use FrostNetwork\SkyblockCore\api\objective\ObjectiveAPI;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\event\EventPriority;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\Server;

class CraftTable extends Objective
{
    public function __construct()
    {
        Server::getInstance()->getPluginManager()->registerEvent(CraftItemEvent::class, \Closure::fromCallable([$this, 'onCraft']), EventPriority::HIGHEST, Main::getInstance());

        parent::__construct('craft-table', 'Craft A WorkBench');
    }

    public function onCraft(CraftItemEvent $event): void
    {
        $player = $event->getPlayer();
        $outputs = $event->getOutputs();
        $id = $this->getId();
        $name = $this->getName();

        foreach ($outputs as $output) {
            if ($output->isNull()) {
                continue;
            }

            if (-10094 === $output->getTypeId()
            && !ObjectiveAPI::hasCompletedObjective($player, $id)
            && ObjectiveAPI::getCurrentObjective($player)->getId() === $id) {
                ObjectiveAPI::addCompletedObjective($player, $id, $name);
            }
        }
    }
}
