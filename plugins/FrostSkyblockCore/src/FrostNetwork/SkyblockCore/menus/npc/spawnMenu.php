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

use FrostNetwork\SkyblockCore\entitys\npc\npcs\AdamNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\BankNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\ElizabethNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WeaponSmithNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WumpusNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WumpusChristmasNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WumpusEasterNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WumpusHalloweenNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WumpusLeprechaunNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WumpusSummerNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\LoreAdventurer2NPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\GaredNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\JadeNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\LukeNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\RennaNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\SelericNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WalterNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\YekrutNPC;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;

class spawnMenu
{
    public static function sendTo(FrostPlayer $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data): void {
            if (null === $data || !isset($data[0], $data[1])) {
                return;
            }

            $name = trim((string) $data[0]);
            if ('' === $name) {
                $player->sendMessage('§c❌ NPC name cannot be empty!');

                return;
            }

            $name = str_replace(['&', '{line}'], ['§', "\n"], $name);
            $entityIndex = (int) $data[1];

            $npcClasses = [
                YekrutNPC::class,
                GaredNPC::class,
                SelericNPC::class,
                JadeNPC::class,
                AdamNPC::class,
                LukeNPC::class,
                RennaNPC::class,
                WalterNPC::class,
                BankNPC::class,
                WeaponSmithNPC::class,
                ElizabethNPC::class,
                WumpusNPC::class,
                WumpusChristmasNPC::class,
                WumpusEasterNPC::class,
                WumpusHalloweenNPC::class,
                WumpusLeprechaunNPC::class,
                WumpusSummerNPC::class,
                LoreAdventurer2NPC::class,
            ];

            if (!isset($npcClasses[$entityIndex])) {
                $player->sendMessage('§c❌ Unknown NPC type!');

                return;
            }

            $class = $npcClasses[$entityIndex];
            $world = $player->getWorld();
            foreach ($world->getEntities() as $existing) {
                if ($existing instanceof $class) {
                    $existing->flagForDespawn();
                }
            }

            $entity = new $class($player->getLocation());
            $entity->setNameTag($name);
            $entity->spawnToAll();

            $entity->setCanSaveWithChunk(true);

            $player->sendMessage('§a✔ Old NPC removed & New NPC spawned!');
        });

        $form->setTitle('§l§bNPC Spawner');
        $form->addInput('NPC Name (Use & for color)');
        $form->addDropdown('Entity Type', [
            'YekrutNPC',
            'GaredNPC',
            'SelericNPC',
            'JadeNPC',
            'AdamNPC',
            'LukeNPC',
            'RennaNPC',
            'WalterNPC',
            'BankNPC',
            'WeaponSmithNPC',
            'ElizabethNPC',
            'WumpusNPC',
            'WumpusChristmasNPC',
            'WumpusEasterNPC',
            'WumpusHalloweenNPC',
            'WumpusLeprechaunNPC',
            'WumpusSummerNPC',
            'LoreAdventurer2NPC',
        ]);
        $form->addLabel('§7Enter details to spawn NPC at your location.');

        $player->sendForm($form);
    }
}
