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

namespace FrostNetwork\SkyblockCore\commands\staff;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use FrostNetwork\SkyblockCore\api\BrewingAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\crafting\AddBrewRecipe;
use FrostNetwork\SkyblockCore\menus\crafting\ViewBrewRecipe;
use pocketmine\command\CommandSender;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;

class BrewRecipeCommand extends BaseCommand
{
    public function __construct()
    {
        parent::__construct(Main::getInstance(), 'brewrecipe', 'Add, delete, or view brewing recipes.', []);
    }

    public function onRun(CommandSender|FrostPlayer $sender, string $aliasUsed, array $args): void
    {
        if (!isset($args['work']) || !isset($args['name'])) {
            $sender->sendMessage('§cUsage: /brewrecipe <add|del|view> <name>');
            return;
        }

        switch (strtolower($args['work'])) {
            case 'add':
                new AddBrewRecipe($sender, $args['name']);

                break;

            case 'del':
                BrewingAPI::removeBrewingRecipeByName($args['name']);
                $sender->sendMessage("§aRemoved brewing recipe §e{$args['name']}§a.");

                break;

            case 'view':
                $recipe = BrewingAPI::getBrewingRecipeByName($args['name']);
                if (null !== $recipe) {
                    new ViewBrewRecipe($sender, $recipe);
                } else {
                    $sender->sendMessage('§cBrewing recipe not found!');
                }

                break;

            default:
                $sender->sendMessage('§cSubcommand must be add, del, or view.');

                break;
        }
    }

    public function getPermission(): string
    {
        return 'brewrecipe.cmd';
    }

    protected function prepare(): void
    {
        $permManager = PermissionManager::getInstance();
        if ($permManager->getPermission($this->getPermission()) === null) {
            $permManager->addPermission(new Permission($this->getPermission(), 'Permission for /brewrecipe command'));
        }
        $this->setPermission($this->getPermission());
        $this->registerArgument(0, new RawStringArgument('work'));
        $this->registerArgument(1, new RawStringArgument('name'));
    }
}
