<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\menus\pet;

use FrostNetwork\SkyblockCore\api\pet\Pet;
use FrostNetwork\SkyblockCore\api\pet\PetRarity;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class PetMenu
{
    public static function open(FrostPlayer $player): void
    {
        $session = $player->getSession();
        $pets = array_values($session->getPets());
        $activePet = $session->getActivePet();

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($pets, $activePet) {
            if (null === $data) {
                return;
            }

            $session = $player->getSession();

            // Button 0: Despawn or Close
            if ($activePet !== null) {
                if (0 === $data) {
                    $session->setActivePet(null);
                    $player->sendMessage('§aDespawned your active pet!');
                    Utils::playSound($player, 'note.bass', 1.0, 1.0);
                    self::open($player);
                    return;
                }
                $petIndex = $data - 1;
            } else {
                $petIndex = $data;
            }

            if (isset($pets[$petIndex])) {
                $pet = $pets[$petIndex];
                if ($pet->isActive()) {
                    $session->setActivePet(null);
                    $player->sendMessage('§eDespawned ' . $pet->getType()?->getName() . '!');
                } else {
                    $session->setActivePet($pet->getUuid());
                    $player->sendMessage('§aSummoned ' . $pet->getType()?->getName() . '!');
                }
                Utils::playSound($player, 'random.orb', 1.0, 1.2);
                self::open($player);
            }
        });

        $content = "§r§7Manage your unlocked pets and summon/despawn them.\n\n";
        if ($activePet !== null) {
            $type = $activePet->getType();
            $rarityColor = PetRarity::getColor($activePet->getRarity());
            $content .= "§r§aActive Pet: " . $rarityColor . "§l" . ($type?->getName() ?? 'Pet') . " §r§7(Lvl " . $activePet->getLevel() . ")\n";
        } else {
            $content .= "§r§cActive Pet: None\n";
        }

        $form->setTitle('§l§8Pets Menu');
        $form->setContent($content);

        if ($activePet !== null) {
            $form->addButton('§c§lDespawn Active Pet');
        }

        foreach ($pets as $pet) {
            $type = $pet->getType();
            $rarityColor = PetRarity::getColor($pet->getRarity());
            $status = $pet->isActive() ? ' §a[ACTIVE]' : ' §e[Click to Summon]';
            $form->addButton("§8[Lvl " . $pet->getLevel() . "] " . $rarityColor . "§l" . ($type?->getName() ?? 'Pet') . "\n" . $status);
        }

        $player->sendForm($form);
    }
}
