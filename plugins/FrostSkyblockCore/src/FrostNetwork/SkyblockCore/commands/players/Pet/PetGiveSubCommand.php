<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\commands\players\Pet;

use CortexPE\Commando\args\IntegerArgument;
use CortexPE\Commando\args\PlayerArgument;
use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseSubCommand;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\pet\PetAPI;
use FrostNetwork\SkyblockCore\api\pet\PetRarity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\skyblockItems\PetItem;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class PetGiveSubCommand extends BaseSubCommand
{
    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        if (!$sender->hasPermission('pet.admin')) {
            $sender->sendMessage('§cYou do not have permission to use this subcommand.');
            return;
        }

        $targetName = $args['player'];
        $typeId = strtolower($args['petType']);
        $rarity = strtoupper($args['rarity'] ?? PetRarity::LEGENDARY);
        $level = (int) ($args['level'] ?? 1);

        $target = Server::getInstance()->getPlayerExact($targetName);
        if (!$target instanceof FrostPlayer) {
            $sender->sendMessage("§cPlayer {$targetName} not found.");
            return;
        }

        $pet = PetAPI::createPet($typeId, $rarity, $level);
        if (null === $pet) {
            $available = implode(', ', array_keys(PetAPI::getAllPetTypes()));
            $sender->sendMessage("§cInvalid pet type '{$typeId}'. Available: {$available}");
            return;
        }

        $item = PetItem::createItem($pet);
        API::giveItemsToPlayer($target, $item);

        $sender->sendMessage("§aGave {$pet->getType()?->getName()} to {$target->getName()}.");
        $target->sendMessage("§aYou received a {$pet->getType()?->getName()} item!");
    }

    protected function prepare(): void
    {
        $this->setPermission('pet.admin');
        $this->registerArgument(0, new PlayerArgument('player', false));
        $this->registerArgument(1, new RawStringArgument('petType', false));
        $this->registerArgument(2, new RawStringArgument('rarity', true));
        $this->registerArgument(3, new IntegerArgument('level', true));
    }
}
