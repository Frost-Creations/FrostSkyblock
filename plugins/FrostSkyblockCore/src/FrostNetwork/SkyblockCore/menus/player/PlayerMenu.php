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

namespace FrostNetwork\SkyblockCore\menus\player;

use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\IslandAPI;
use FrostNetwork\SkyblockCore\api\TradeAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\trade\TradeMenu;
use FrostNetwork\SkyblockCore\utils\Utils;

class PlayerMenu
{
    public static function menu(FrostPlayer $player, FrostPlayer $victim): void
    {
        $money = EconomyAPI::getMoney($victim);
        $profile = $victim->getProfileData($victim->getCurrentProfileID())['name'];
        $playTime = gmdate('H:i:s', $victim->getPlayTime());
        $device = Utils::getPlayerPlatform($victim);
        $firstPlay = gmdate('d/m/y', $victim->getFirstPlayed());
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($victim) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    new PlayerEquipmentMenu($player, $victim);

                    break;

                case 1:
                    IslandAPI::visitIsland($player, $victim->getCurrentProfileID());

                    break;

                case 2:
                    if (TradeAPI::hasTradeRequest($victim, $player)) {
                        new TradeMenu($player, $victim);
                        TradeAPI::tradeCancel($victim->getName(), $player);
                    } else {
                        if (!TradeAPI::hasTradeRequest($player, $victim)) {
                            TradeAPI::addTradeRequest($player, $victim);
                        } else {
                            $player->sendMessage('Already Send A Request!');
                        }
                    }

                    break;
            }
        });

        $form->setTitle("§l§o§n§g§r{$victim->getName()}`s Menu");
        $form->setContent("§7Money : §6{$money}\n§7first Join : §a{$firstPlay}\n\n§7Profile : §e{$profile}\n§7Play Time : §e{$playTime}\n§7Device : §e{$device}");
        $form->addButton("§lplayer equipment\n§l§d» §r§8Click To open");
        $form->addButton("§lvisit island\n§l§d» §r§8Click To visit");
        if (TradeAPI::hasTradeRequest($victim, $player)) {
            $form->addButton("§lAccpet Trade\n§l§d» §r§8Click To accept");
        } else {
            $form->addButton("§lRequest Trade\n§l§d» §r§8Click To request");
        }
        $player->sendForm($form);
    }
}
