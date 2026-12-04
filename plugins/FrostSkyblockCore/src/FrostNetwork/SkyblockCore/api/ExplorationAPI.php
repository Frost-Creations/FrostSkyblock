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
use pocketmine\math\AxisAlignedBB;
use pocketmine\world\World;

class ExplorationAPI extends BaseAPI
{
    public static function onDiscovered(FrostPlayer $player): void
    {
        $pos = $player->getPosition();

        $farming = new AxisAlignedBB(7.00, (float) World::Y_MIN, 204.00, 159.00, (float) World::Y_MAX, 373.00);
        $forest = new AxisAlignedBB(-481.00, (float) World::Y_MIN, -493.00, -225.00, (float) World::Y_MAX, -113.00);
        $mine = new AxisAlignedBB(244.00, (float) World::Y_MIN, -22.00, 476.00, (float) World::Y_MAX, 276.00);
        $gravyad = new AxisAlignedBB(-441.00, (float) World::Y_MIN, -64.00, -269.00, (float) World::Y_MAX, 82.00);
        $bank = new AxisAlignedBB(-13.00, (float) World::Y_MIN, -17.00, 4.00, (float) World::Y_MAX, -5.00);
        $auction = new AxisAlignedBB(47.00, (float) World::Y_MIN, -8.00, 84.00, (float) World::Y_MAX, 14.00);
        $market = new AxisAlignedBB(-260.00, (float) World::Y_MIN, 38.00, -104.00, (float) World::Y_MAX, 141.00);

        if ($bank->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('bank')) {
                return;
            }
            $player->getSession()->setExploration('bank', true);
            $player->sendTitle('§b§lBank', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($auction->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('auction')) {
                return;
            }
            $player->getSession()->setExploration('auction', true);
            $player->sendTitle('§b§lAuction House', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($market->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('market')) {
                return;
            }
            $player->getSession()->setExploration('market', true);
            $player->sendTitle('§b§lMarket', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($farming->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('farm')) {
                return;
            }
            $player->getSession()->setExploration('farm', true);
            $player->sendTitle('§b§lFarm', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($forest->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('forest')) {
                return;
            }
            $player->getSession()->setExploration('forest', true);
            $player->sendTitle('§b§lForest', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($mine->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('mine')) {
                return;
            }
            $player->getSession()->setExploration('mine', true);
            $player->sendTitle('§b§lMine', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($gravyad->isVectorInXZ($pos)) {
            if ($player->getSession()->getExploration('gravyad')) {
                return;
            }
            $player->getSession()->setExploration('gravyad', true);
            $player->sendTitle('§b§lGraveyard', '§aNew Zone Discovered!');
            Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);

            // todo sendMessage!!
            return;
        }

        if ($player->getSession()->getExploration('village')) {
            return;
        }

        $player->getSession()->setExploration('village', true);
        $player->sendTitle('§b§lVillage', '§aNew Zone Discovered!');
        Utils::playSound($player, 'Challenge_Complete', 1.0, 0.90);
        // todo sendMessage!!
    }
}
