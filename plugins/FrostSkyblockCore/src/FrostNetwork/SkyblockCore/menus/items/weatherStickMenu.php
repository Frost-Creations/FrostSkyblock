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

namespace FrostNetwork\SkyblockCore\menus\items;

use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelEvent;

class weatherStickMenu
{
    public static function stickMenu(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $result): void {
            if (null === $result) {
                return;
            }

            switch ($result) {
                case 0:
                    $packet = new LevelEventPacket();
                    $packet->eventId = LevelEvent::START_THUNDER;
                    $packet->position = null;
                    $packet->eventData = 10000;
                    $player->getNetworkSession()->sendDataPacket($packet);
                    $player->sendMessage('§eYou have changed the weather to: §bThundering.');

                    break;

                case 1:
                    $packet = new LevelEventPacket();
                    $packet->eventId = LevelEvent::START_RAIN;
                    $packet->position = null;
                    $packet->eventData = 10000;
                    $player->getNetworkSession()->sendDataPacket($packet);
                    $player->sendMessage('§eYou have changed the weather to: §bRaining.');

                    break;

                case 2:
                    $packet = new LevelEventPacket();
                    $packet->eventId = LevelEvent::STOP_THUNDER;
                    $packet->position = null;
                    $packet->eventData = 10000;
                    $player->getNetworkSession()->sendDataPacket($packet);

                    $packet = new LevelEventPacket();
                    $packet->eventId = LevelEvent::STOP_RAIN;
                    $packet->position = null;
                    $packet->eventData = 10000;
                    $player->getNetworkSession()->sendDataPacket($packet);
                    $player->sendMessage('§eYou have changed the weather to: §bSunny.');

                    break;
            }
        });

        $form->setTitle('§l§o§n§g§rWeather Stick');
        $form->setContent("§7set your island weather\n\n§cWARNING: §7Its not complete yet. the weather is only change for you & reset when you rejoin.");
        $form->addButton('Thundering');
        $form->addButton('Raining');
        $form->addButton('Sunny');
        $player->sendForm($form);
    }
}
