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

use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\accessory\accessoryMenu;
use FrostNetwork\SkyblockCore\menus\bank\BankMenu;
use FrostNetwork\SkyblockCore\menus\calendar\CalendarMenu;
use FrostNetwork\SkyblockCore\menus\collection\CollectionMenu;
use FrostNetwork\SkyblockCore\menus\pet\PetMenu;
use FrostNetwork\SkyblockCore\menus\profile\profileMenu;
use FrostNetwork\SkyblockCore\menus\recipe\recipeMenu;
use FrostNetwork\SkyblockCore\menus\skills\SkillsBrowseMenu;
use FrostNetwork\SkyblockCore\menus\states\statesMenu;
use FrostNetwork\SkyblockCore\menus\trade\TradesViewMenu;
use FrostNetwork\SkyblockCore\menus\travels\FastTravel;

class SkyblockMenu
{
    public static function send(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    statesMenu::menu($player);

                    break;

                case 1:
                    (new SkillsBrowseMenu($player));

                    break;

                case 2:
                    FastTravel::travel($player);

                    break;

                case 3:
                    (new CollectionMenu($player));

                    break;

                case 4:
                    recipeMenu::viewRecipeMenu($player);

                    break;

                case 5:
                    (new TradesViewMenu($player));

                    break;

                case 6:
                    if ($player->getSession()->getAccessoriesSlots() <= 0) {
                        $player->sendMessage('§cYou Need Redstone II In Collection Level For Unlock This.');

                        return;
                    }

                    new accessoryMenu($player);

                    break;

                case 7:
                    BankMenu::mainMenu($player);

                    break;

                case 8:
                    PetMenu::open($player);

                    break;

                case 9:
                    CalendarMenu::calendar($player);

                    break;

                case 10:
                    profileMenu::send($player);

                    break;
            }
        });
        $form->setTitle('§g§r§i§d'.LanguageAPI::Translate($player, 'skyblockmenu.title'));
        $form->setContent(LanguageAPI::Translate($player, 'skyblockmenu.content'));
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.statistics'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.your-skill'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.fast-travel'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.collections'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.recipe-book'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.trade'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.accessory'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.personal-bank'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.quest'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.calendar'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'skyblockmenu.account'), 'textures/blocks/iron_block');
        $player->sendForm($form);
    }
}
