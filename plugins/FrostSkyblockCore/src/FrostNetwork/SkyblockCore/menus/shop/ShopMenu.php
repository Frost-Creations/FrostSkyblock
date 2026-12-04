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

namespace FrostNetwork\SkyblockCore\menus\shop;

use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;

class ShopMenu
{
    public static function shopMenu(FrostPlayer $player)
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    AdventurerShop::shopMenu($player);

                    break;

                case 1:
                    ArmorsmithShop::shopMenu($player);

                    break;

                case 2:
                    BuilderShop::shopMenu($player);

                    break;

                case 3:
                    FishingShop::shopMenu($player);

                    break;

                case 4:
                    GoldForgerShop::shopMenu($player);

                    break;

                case 5:
                    IronForgerShop::shopMenu($player);

                    break;

                case 6:
                    WeaponsmithShop::shopMenu($player);
            }
        });
        $form->setTitle('§s§h§o§p§rShopMenu');
        $form->setContent('Welcome to the Shop! Choose an option below:');
        $form->addButton('Adventurer Shop', 'textures/items/rotten_flesh');
        $form->addButton('Armor Shop', 'textures/items/iron_helmet');
        $form->addButton('Builder Shop', 'textures/blocks/cobblestone');
        $form->addButton('Fishing Shop', 'textures/items/fish_raw');
        $form->addButton('Gold Forger', 'textures/items/gold_ingot');
        $form->addButton('Iron Forger', 'textures/items/iron_ingot');
        $form->addButton('Weaponsmith Shop', 'textures/items/iron_sword');
        $player->sendForm($form);
    }
}
