<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\commands\staff;

use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\args\IntegerArgument;
use CortexPE\Commando\args\TextArgument;
use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\AtonedHorror;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\RevenantHorror;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\command\CommandSender;

class SpawnSlayerCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'spawnslayer', 'Spawn a Slayer boss for testing', ['slayerspawn', 'testslayer']);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof FrostPlayer) {
            $sender->sendMessage('§cThis command can only be used in-game.');
            return;
        }

        $tier = (int) ($args['tier'] ?? 1);
        $tier = max(1, min(5, $tier));

        $slayerId = $args['type'] ?? 'zombie';
        $slayer = SlayerAPI::getSlayer($slayerId);
        $tierData = $slayer?->getTier($tier);

        if (null === $tierData) {
            $sender->sendMessage("§cInvalid Slayer tier {$tier} for type {$slayerId}!");
            return;
        }

        $loc = $sender->getLocation();

        if (5 === $tier) {
            $boss = new AtonedHorror($loc);
            $boss->configureBoss($tierData->getHealth(), $tierData->getDamage(), $sender->getUniqueId()->toString());
        } else {
            $boss = new RevenantHorror($loc);
            $boss->configureBoss($tier, $tierData->getHealth(), $tierData->getDamage(), $sender->getUniqueId()->toString());
        }

        $boss->spawnToAll();

        $sender->sendMessage("§a§lSUCCESS! §r§eSpawned §c{$tierData->getBossName()} Tier {$tier} §eat your location!");
    }

    public function getPermission(): string
    {
        return 'spawnslayer.cmd';
    }

    protected function prepare(): void
    {
        $this->setPermission($this->getPermission());
        $this->registerArgument(0, new IntegerArgument('tier', true));
        $this->registerArgument(1, new TextArgument('type', true));
    }
}
