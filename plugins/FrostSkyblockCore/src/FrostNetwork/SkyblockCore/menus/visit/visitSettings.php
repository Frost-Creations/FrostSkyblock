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

namespace FrostNetwork\SkyblockCore\menus\visit;

use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostModalForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\profile\profileMenu;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\Server;

class visitSettings
{
    public static function guestManagement(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $result): void {
            if (null === $result) {
                return;
            }

            switch ($result) {
                case 0:
                    self::unBanGuest($player);

                    break;

                case 1:
                    self::visitManage($player);

                    break;

                case 2:
                    profileMenu::visitorSettings($player);

                    break;
            }
        });

        $form->setTitle('§l§o§n§g§rGuest Management');
        $form->setContent('§7Manage Your Island Guests!');
        $form->addButton("§rUnban Guest\n§l§d» §r§8Click To Unban");
        $form->addButton("§rManage Guest\n§l§d» §r§8Click To Manage");
        $form->addButton("§rVisit Settings\n§l§d» §r§8Click To Manage");
        $player->sendForm($form);
    }

    private static function visitManage(FrostPlayer $player): void
    {
        $guests = [];
        $island = $player->getSession()->getIslandWorld();
        $world = Server::getInstance()->getWorldManager()->getWorldByName($island);
        $guest = $world->getPlayers();

        foreach ($guest as $players) {
            if (!$players instanceof FrostPlayer) {
                continue;
            }
            if ($players->getCurrentProfileID() !== $island) {
                $guests[] = $players;
            }
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($guests) {
            if (null === $data) {
                return;
            }

            $guest = $guests[$data];
            self::managerGuest($player, $guest);
        });

        $form->setTitle('§l§o§n§g§rGuest Management');
        $form->setContent('§7Manage Your Island Guests.');
        foreach ($guests as $guest) {
            $form->addButton($guest->getName());
        }
        $player->sendForm($form);
    }

    private static function managerGuest(FrostPlayer $player, FrostPlayer $guest): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($guest) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    $guest->sendMessage(LanguageAPI::translate($guest, 'visit-settings.kicked-from-island', ['player' => $player->getName()]));
                    Utils::playSound($guest, 'random.anvil_land');
                    $player->sendMessage(LanguageAPI::translate($player, 'visit-settings.kicked-player', ['guest' => $guest->getName()]));
                    Utils::transferToHub($guest);

                    break;

                case 1:
                    self::confirmBanGuest($player, $guest);

                    break;

                case 2:
                    self::visitManage($player);

                    break;
            }
        });

        $form->setTitle("§l§o§n§g§rManage {$guest->getName()}");
        $form->setContent('§7Manage Your Island Guests.');
        $form->addButton("§rKick\n§l§d» §r§8Click To Kick");
        $form->addButton("§rBan\n§l§d» §r§8Click To Ban");
        $form->addButton("§rBack\n§l§d» §r§8Click To Back");
        $player->sendForm($form);
    }

    private static function unBanGuest(FrostPlayer $player): void
    {
        $names = [];
        $bans = $player->getSession()->getBanGuestsList();
        foreach ($bans as $ban) {
            $names[] = Main::getInstance()->getDatabase()->get("{$ban}.name");
        }

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($names) {
            if (null === $data) {
                return;
            }

            $ban = $names[$data];
            $uuid = Main::getInstance()->getDatabase()->get("{$ban}.uuid");
            $player->getSession()->removeBanGuest($uuid);
            $player->sendMessage(LanguageAPI::translate($player, 'visit-settings.unbanned', ['ban' => $ban]));
        });

        $form->setTitle('§l§o§n§g§rUnban Guests');
        foreach ($names as $name) {
            $form->addButton($name);
        }
        $player->sendForm($form);
    }

    private static function confirmBanGuest(FrostPlayer $player, FrostPlayer $guest): void
    {
        $form = new FrostModalForm(function (FrostPlayer $player, ?bool $data) use ($guest) {
            if (null === $data) {
                return;
            }

            if ($data) {
                $player->getSession()->addBanGuest($guest->getUniqueId()->toString());
                $guest->sendMessage(LanguageAPI::translate($guest, 'visit-settings.banned-from-island', ['player' => $player->getName()]));
                $player->sendMessage(LanguageAPI::translate($player, 'visit-settings.banned-player', ['guest' => $guest->getName()]));
                Utils::playSound($guest, 'random.anvil_land');
                Utils::transferToHub($guest);
            }
        });
        $form->setTitle('§l§o§n§g§§rConfirm');
        $form->setContent("§7Are you sure you wish to ban {$guest->getName()}?");
        $form->setButton1('Yes');
        $form->setButton2('No');
        $player->sendForm($form);
    }
}
