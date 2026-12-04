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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\item\VanillaItems;

class AdventurerShop
{
    public static function shopMenu(FrostPlayer $player)
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, VanillaItems::ROTTEN_FLESH());

                    break;

                case 1:
                    BuyMenu::buyMenu($player, VanillaItems::BONE());

                    break;

                case 2:
                    BuyMenu::buyMenu($player, VanillaItems::STRING());

                    break;

                case 3:
                    BuyMenu::buyMenu($player, VanillaItems::SLIMEBALL());

                    break;

                case 4:
                    BuyMenu::buyMenu($player, VanillaItems::GUNPOWDER());

                    break;

                case 5:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::ZOMBIE_TALISMAN));

                    break;

                case 6:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::SKELETON_TALISMAN));

                    break;

                case 7:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::VILLAGE_AFFINITY_TALISMAN));

                    break;

                case 8:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::MINE_AFFINITY_TALISMAN));

                    break;

                case 9:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::INTIMIDATION_TALISMAN));

                    break;

                case 10:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::SCAVENGER_TALISMAN));

                    break;

                case 11:
                    (new SellMenu($player));

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rAdventurerShop');
        $form->setContent('(1) Welcome to the Adventurer Shop! Choose an option below:');
        $form->addButton('Rotten Flesh', 'textures/items/rotten_flesh');
        $form->addButton('Bone', 'textures/items/bone');
        $form->addButton('String', 'textures/items/string');
        $form->addButton('Slimeball', 'textures/items/slimeball');
        $form->addButton('Gunpowder', 'textures/items/gunpowder');
        $form->addButton('Zombie Talisman', 'textures/items/accessorys/zombie_talisman');
        $form->addButton('Skeleton Talisman', 'textures/items/accessorys/skeleton_talisman');
        $form->addButton('Village Affinity Talisman', 'textures/items/accessorys/village_affinity_talisman');
        $form->addButton('Mine Affinity Talisman', 'textures/items/accessorys/mine_affinity_talisman');
        $form->addButton('Intimidation Talisman', 'textures/items/accessorys/intimidation_talisman');
        $form->addButton('Scavenger Talisman', 'textures/items/accessorys/scavenger_talisman');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $player->sendForm($form);
    }
}
