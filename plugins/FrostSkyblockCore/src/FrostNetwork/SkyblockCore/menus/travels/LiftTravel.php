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
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\Server;
use pocketmine\world\Position;
use pocketmine\world\sound\EndermanTeleportSound;

class LiftTravel
{
    /**
     * Lift levels registry.
     *
     * @var array<int, array{x:int,y:int,z:int,title:string}>
     */
    private const LEVELS = [
        0 => [
            'x' => 381,
            'y' => 107,
            'z' => 124,
            'title' => 'COAL Mine',
        ],
        1 => [
            'x' => 409,
            'y' => 88,
            'z' => 186,
            'title' => 'IRON Mine',
        ],
        2 => [
            'x' => 371,
            'y' => 62,
            'z' => 162,
            'title' => 'GOLD Mine',
        ],
        3 => [
            'x' => 407,
            'y' => 41,
            'z' => 179,
            'title' => 'REDSTONE Mine',
        ],
        4 => [
            'x' => 321,
            'y' => 31,
            'z' => 125,
            'title' => 'EMERALD Mine',
        ],
        5 => [
            'x' => 376,
            'y' => 17,
            'z' => 134,
            'title' => 'DIAMOND Mine',
        ],
    ];

    public static function travel(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data): void {
            if (null === $data) {
                return;
            }

            self::teleportToLevel($player, $data);
        });

        $form->setTitle('§l§o§n§g§rLift Mine');

        foreach (self::LEVELS as $level) {
            $form->addButton("§l{$level['title']}\n§l§d» §r§8Click To Travel");
        }

        $player->sendForm($form);
    }

    public static function teleportToLevel(FrostPlayer $player, int $index): void
    {
        if (!API::isHubServer()) {
            CommunicationAPI::setPlayerWarp($player, (string) $index);
            Utils::transferToHub($player);

            return;
        }

        if (!isset(self::LEVELS[$index])) {
            $player->sendMessage('§cInvalid lift destination.');

            return;
        }

        $data = self::LEVELS[$index];

        $world = Server::getInstance()
            ->getWorldManager()
            ->getDefaultWorld()
        ;

        $position = new Position($data['x'], $data['y'], $data['z'], $world);

        $player->teleport($position);
        $player->sendTitle('§b§l'.$data['title'], '§aTeleported!');
        $world->addSound($position, new EndermanTeleportSound());
    }
}
