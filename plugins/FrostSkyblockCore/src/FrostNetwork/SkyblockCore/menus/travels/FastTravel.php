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

namespace FrostNetwork\SkyblockCore\menus\travels;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\IslandAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\Server;
use pocketmine\world\Position;
use pocketmine\world\sound\EndermanTeleportSound;

class FastTravel
{
    /** @var array<string, array{x:int,y:int,z:int,world:string,title:string}> */
    private const LOCATIONS = [
        'mine' => [
            'x' => 350,
            'y' => 120,
            'z' => 124,
            'world' => 'default',
            'title' => 'Mine',
        ],
        'farm' => [
            'x' => 63,
            'y' => 94,
            'z' => 228,
            'world' => 'default',
            'title' => 'Farm',
        ],
        'forest' => [
            'x' => -266,
            'y' => 92,
            'z' => -119,
            'world' => 'default',
            'title' => 'Forest',
        ],
        'graveyard' => [
            'x' => -293,
            'y' => 89,
            'z' => 23,
            'world' => 'default',
            'title' => 'Graveyard',
        ],

        'bank' => [
            'x' => -3,
            'y' => 94,
            'z' => -6,
            'world' => 'default',
            'title' => 'Bank',
        ],
        'auction' => [
            'x' => 61,
            'y' => 90,
            'z' => 14,
            'world' => 'default',
            'title' => 'Auction House',
        ],
        'market' => [
            'x' => -108,
            'y' => 89,
            'z' => 53,
            'world' => 'default',
            'title' => 'Market',
        ],
    ];

    public static function travel(FrostPlayer $player): void
    {
        $world = Server::getInstance()->getWorldManager()->getDefaultWorld();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    IslandAPI::teleportToIsland($player);

                    break;

                case 1:
                    self::village($player);

                    break;

                case 2:
                    self::teleportToArea($player, 'mine');

                    break;

                case 3:
                    self::teleportToArea($player, 'farm');

                    break;

                case 4:
                    self::teleportToArea($player, 'forest');

                    break;

                case 5:
                    self::teleportToArea($player, 'graveyard');

                    break;
            }
        });

        $form->setTitle('§l§o§n§g§rFast Travel');
        $form->setContent('§7Select the area to telepelort.');
        $form->addButton("§lPRIVATE ISLAND\n§l§d» §r§8Click To Travel");
        $form->addButton("§lPALM VILLAGE\n§l§d» §r§8Click To Travel");
        $form->addButton("§lMINE ISLAND\n§l§d» §r§8Click To Travel");
        $form->addButton("§lFARM ISLAND\n§l§d» §r§8Click To Travel");
        $form->addButton("§lFOREST ISLAND\n§l§d» §r§8Click To Travel");
        $form->addButton("§lGRAVEYARD ISLAND\n§l§d» §r§8Click To Travel");
        $player->sendForm($form);
    }

    public static function teleportToArea(FrostPlayer $player, string $areaKey): void
    {
        if (!isset(self::LOCATIONS[$areaKey])) {
            LiftTravel::teleportToLevel($player, (int) $areaKey);

            return;
        }

        if (!$player->getSession()->getExploration($areaKey)) {
            $player->sendToasts(
                '§c§l'.ucfirst($areaKey),
                '§rYou have not discovered this area yet!'
            );

            return;
        }

        if (!API::isHubServer()) {
            CommunicationAPI::setPlayerWarp($player, $areaKey);
            Utils::transferToHub($player);

            return;
        }

        $data = self::LOCATIONS[$areaKey];

        $world = Server::getInstance()
            ->getWorldManager()
            ->getWorldByName($data['world'])
            ?? Server::getInstance()->getWorldManager()->getDefaultWorld()
        ;

        $position = new Position($data['x'], $data['y'], $data['z'], $world);

        $player->teleport($position);
        $player->sendTitle('§b§l'.$data['title'], '§aTeleported!');
        $world->addSound($position, new EndermanTeleportSound());
    }

    private static function village(FrostPlayer $player): void
    {
        $world = Server::getInstance()->getWorldManager()->getDefaultWorld();
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    Server::getInstance()->dispatchCommand($player, 'hub');

                    break;

                case 1:
                    self::teleportToArea($player, 'bank');

                    break;

                case 2:
                    self::teleportToArea($player, 'auction');

                    break;

                case 3:
                    self::teleportToArea($player, 'market');

                    break;
            }
        });

        $form->setTitle('§l§o§n§g§rVillage Travel');
        $form->setContent('§7Select the area to telepelort.');
        $form->addButton("§lVILLAGE CENTER\n§l§d» §r§8Click To Travel");
        $form->addButton("§lBANK\n§l§d» §r§8Click To Travel");
        $form->addButton("§lAUCTION HOUSE\n§l§d» §r§8Click To Travel");
        $form->addButton("§lMARKET\n§l§d» §r§8Click To Travel");
        $player->sendForm($form);
    }
}
