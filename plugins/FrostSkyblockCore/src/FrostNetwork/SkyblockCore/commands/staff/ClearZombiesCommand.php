<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

use CortexPE\Commando\BaseCommand;
use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class ClearZombiesCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'clearzombies', 'Despawn excess zombies in Slayer zones', ['killzombies', 'despawnzombies']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        $zones = ZoneAPI::getZones();
        $worldManager = Server::getInstance()->getWorldManager();
        $cleared = 0;

        foreach ($zones as $zone) {
            $world = $worldManager->getWorldByName($zone->world);
            if (null === $world || !$world->isLoaded()) {
                continue;
            }

            $mobsInZone = 0;
            foreach ($world->getEntities() as $entity) {
                if ($entity instanceof Zombie) {
                    $pos = $entity->getPosition();
                    if ($zone->bb->isVectorInside($pos)) {
                        ++$mobsInZone;
                        if ($mobsInZone > 6) {
                            $entity->flagForDespawn();
                            ++$cleared;
                        }
                    } else {
                        $entity->flagForDespawn();
                        ++$cleared;
                    }
                }
            }
        }

        $sender->sendMessage("§a§lSUCCESS! §r§eDespawned §c{$cleared} §ezombies across all Slayer zones.");
    }

    public function getPermission(): string
    {
        return 'clearzombies.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
    }
}
