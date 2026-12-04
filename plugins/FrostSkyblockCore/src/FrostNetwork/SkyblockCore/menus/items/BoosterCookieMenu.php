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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\auction\AuctionMainMenu;
use FrostNetwork\SkyblockCore\menus\bank\BankMenu;
use FrostNetwork\SkyblockCore\menus\bazaar\BazaarMainMenu;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\player\Player;

class BoosterCookieMenu
{
    public static function open(FrostPlayer $player): void
    {
        $session = $player->getSession();
        $hasCookie = $session->hasBoosterCookie();
        $statusText = $hasCookie ? '§a§lACTIVE' : '§c§lINACTIVE';
        $timeText = $hasCookie ? Utils::formatTime($session->getBoosterCookieTimeRemaining()) : '§7None';

        $content = "§fStatus: {$statusText}\n" .
                   "§fDuration Remaining: §e{$timeText}\n\n" .
                   "§d§lCookie Buff Perks:\n" .
                   "§r§7• Keep 100% Coins & Effects on Death\n" .
                   "§r§7• +10 Magic Find\n" .
                   "§r§7• +25 Skill Wisdom (+25% Skill XP)\n" .
                   "§r§7• Permanent Flight on Islands (/fly)\n" .
                   "§r§7• AFK Immunity on Islands\n" .
                   "§r§7• Remote Command Access (/ah, /bz, /bank, /cookie)\n";

        $form = new FrostSimpleForm(function (Player $player, ?int $data) use ($session) {
            if (null === $data || !$player instanceof FrostPlayer) {
                return;
            }

            switch ($data) {
                case 0:
                    $cookieItem = API::getItem(CustomItemIds::BOOSTER_COOKIE);
                    if ($cookieItem !== null && $player->getInventory()->contains($cookieItem)) {
                        $player->getInventory()->removeItem($cookieItem->setCount(1));
                        $session->addBoosterCookieTime(345600);
                        $flavors = ['Sweet!', 'Delicious!', 'Savory!', 'Yummy!', 'Tasty!', 'Delectable!', 'Scrumptious!', 'Delightful!', 'Divine!'];
                        $flavor = $flavors[array_rand($flavors)];
                        $player->sendMessage("§aYou consumed a Booster Cookie! §e[{$flavor}]");
                        Utils::playSound($player, 'random.eat', 1.0, 1.0);
                        Utils::playSound($player, 'random.burp', 1.0, 1.0);
                        self::open($player);
                    } else {
                        $player->sendMessage('§cYou do not have a Booster Cookie in your inventory!');
                    }
                    break;

                case 1:
                    new AuctionMainMenu($player);
                    break;

                case 2:
                    new BazaarMainMenu($player);
                    break;

                case 3:
                    BankMenu::mainMenu($player);
                    break;
            }
        });

        $form->setTitle('§d§lBooster Cookie');
        $form->setContent($content);
        $form->addButton("§lConsume Booster Cookie\n§r§7+4 Days Buff", 'textures/items/items/booster_cookie');
        $form->addButton("§lAuction House (/ah)\n§r§7Remote Access", 'textures/gui/container/auction');
        $form->addButton("§lBazaar (/bz)\n§r§7Remote Access", 'textures/gui/container/trade');
        $form->addButton("§lBank (/bank)\n§r§7Remote Access", 'textures/gui/container/minionchest');
        $form->addButton("§c§lClose\n§r§7Exit Menu", 'textures/ui/btn_close');

        $player->sendForm($form);
    }
}
