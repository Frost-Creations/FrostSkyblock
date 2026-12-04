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

namespace FrostNetwork\SkyblockCore\menus\npc;

use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\visit\visitMenu;
use FrostNetwork\SkyblockCore\menus\visit\visitSettings;
use pocketmine\item\VanillaItems;

class jerryMenu
{
    public static function jerryMenu($player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::jerryPatch($player);

                    break;

                case 1:
                    visitSettings::guestManagement($player);

                    break;

                case 2:
                    visitMenu::visitIsland($player);

                    break;

                case 3:
                    $item = VanillaItems::VILLAGER_SPAWN_EGG();
                    $item->setCustomName('§ejerry Spawn Egg');
                    $item->setLore(["§7Place this egg to spawn jerry.\n\n"]);
                    $item->getNamedTag()->setString('jerry_egg', 'true');
                    $hasjerryEgg = false;
                    foreach ($player->getInventory()->getContents() as $invItem) {
                        if ($invItem->equals($item)) {
                            $hasjerryEgg = true;

                            break;
                        }
                    }

                    if (!$hasjerryEgg) {
                        $player->getInventory()->addItem($item);
                    }

                    break;
            }
        });
        $form->setTitle(LanguageAPI::Translate($player, 'jerry_title'));
        $form->addButton(LanguageAPI::Translate($player, 'jerry_patch'), 'textures/blocks/iron_block');
        $form->addButton(LanguageAPI::Translate($player, 'visters_settings'), 'textures/items/menu.png');
        $form->addButton(LanguageAPI::Translate($player, 'jerry_visit'), 'textures/items/menu.png');
        $form->addButton(LanguageAPI::Translate($player, 'jerry_move'), 'textures/items/menu.png');
        $player->sendForm($form);
    }

    public static function jerryPatch(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
            }
        });
        $form->setTitle(LanguageAPI::Translate($player, 'jerry_patch'));
        $form->setContent("§eVisit the patch notes to see what's new on : §chttps://frostnetwork.xyz/patch-notes");
        $player->sendForm($form);
    }
}
