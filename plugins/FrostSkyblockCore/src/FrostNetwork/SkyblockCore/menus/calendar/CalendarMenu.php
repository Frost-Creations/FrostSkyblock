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

namespace FrostNetwork\SkyblockCore\menus\calendar;

use FrostNetwork\SkyblockCore\api\CalendarAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\items\SkyblockMenu;

class CalendarMenu
{
    public static function calendar(FrostPlayer $player): void
    {
        $time = CalendarAPI::getCurrentTime();
        $year = CalendarAPI::getCurrentYear();
        $season = CalendarAPI::getCurrentSeason().' '.CalendarAPI::getCurrentDay();
        $month = CalendarAPI::getCurrentMonthName();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }
            if (0 === $data) {
                SkyblockMenu::send($player);
            }
        });
        $form->setTitle('§l§o§n§g§rCalendar');
        $form->setContent("§7Skyblock have 4 seasons, and these seasonal changes affect how game goes on.\n\n§7Current Time : §e{$time}\n§7Current Year : §e{$year}\n§7Current Season : §e{$season}\n§7Current Month : §e{$month}\n\n§7EVENTS:\n§cComing soon!");
        $form->addButton("§lBACK\n§l§d» §r§8Click To back");
        $player->sendForm($form);
    }
}
