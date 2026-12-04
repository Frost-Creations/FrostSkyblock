<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\menus\admin;

use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\caches\Zone;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class SetZoneForm
{
    private const REQUIRED_ZONES = [
        'Graveyard',
        'Crypts',
        'Deep Caverns',
        'Jungle',
        'Mythological Ritual',
    ];

    public static function open(FrostPlayer $player): void
    {
        $pos1 = ZoneAPI::getPos1($player);
        $pos2 = ZoneAPI::getPos2($player);

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($pos1, $pos2) {
            if (null === $data) {
                return;
            }

            if (0 === $data) {
                ZoneAPI::giveSelectionWand($player);
                $player->sendMessage('§a§lWAND GIVEN! §r§eLeft-click block for Pos1, Right-click block for Pos2!');
                Utils::playSound($player, 'random.pop');

                return;
            }

            $zoneIndex = $data - 1;
            if (isset(self::REQUIRED_ZONES[$zoneIndex])) {
                $zoneName = self::REQUIRED_ZONES[$zoneIndex];

                if (null === $pos1 || null === $pos2) {
                    $player->sendMessage('§cPlease select Pos1 and Pos2 using the Selection Wand first!');
                    Utils::playSound($player, 'mob.villager.no');
                    self::open($player);

                    return;
                }

                $zone = new Zone($zoneName, $player->getWorld()->getFolderName(), $pos1, $pos2);
                ZoneAPI::setZone($zone);

                $player->sendMessage("§a§lZONE SAVED! §r§eZone '{$zoneName}' saved to zones.json!");
                Utils::playSound($player, 'random.levelup');
            }
        });

        $pos1Str = null !== $pos1 ? "§a{$pos1->getFloorX()}, {$pos1->getFloorY()}, {$pos1->getFloorZ()}" : '§cNot Set';
        $pos2Str = null !== $pos2 ? "§a{$pos2->getFloorX()}, {$pos2->getFloorY()}, {$pos2->getFloorZ()}" : '§cNot Set';

        $form->setTitle('§l§cSlater Zone Setup');
        $form->setContent("§7Current Wand Selection:\n§fPos1: {$pos1Str}\n§fPos2: {$pos2Str}\n\n§7Click a zone below to save your current Pos1 and Pos2 selection to zones.json.");

        $form->addButton('§l§aGet Selection Wand');

        foreach (self::REQUIRED_ZONES as $zoneName) {
            $existing = ZoneAPI::getZone($zoneName);
            $status = null !== $existing ? '§a[Configured]' : '§c[Not Set]';
            $form->addButton("{$zoneName}\n{$status}");
        }

        $player->sendForm($form);
    }
}
