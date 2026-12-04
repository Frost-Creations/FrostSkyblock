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

namespace FrostNetwork\SkyblockCore\utils\Loaders;

use FrostNetwork\SkyblockCore\commands\players\AuctionCommand;
use FrostNetwork\SkyblockCore\commands\players\BankCommand;
use FrostNetwork\SkyblockCore\commands\players\BazaarCommand;
use FrostNetwork\SkyblockCore\commands\players\CoopCommand;
use FrostNetwork\SkyblockCore\commands\players\CookieCommand;
use FrostNetwork\SkyblockCore\commands\players\DiscordCommand;
use FrostNetwork\SkyblockCore\commands\players\EconomyCommand;
use FrostNetwork\SkyblockCore\commands\players\FlyCommand;
use FrostNetwork\SkyblockCore\commands\players\GemsCommand;
use FrostNetwork\SkyblockCore\commands\players\HubCommand;
use FrostNetwork\SkyblockCore\commands\players\LanguageCommand;
use FrostNetwork\SkyblockCore\commands\players\PetCommand;
use FrostNetwork\SkyblockCore\commands\players\PotionCommand;
use FrostNetwork\SkyblockCore\commands\players\SettingsCommand;
use FrostNetwork\SkyblockCore\commands\players\ShopCommand;
use FrostNetwork\SkyblockCore\commands\players\SlayerCommand;
use FrostNetwork\SkyblockCore\commands\players\VaultCommand;
use FrostNetwork\SkyblockCore\commands\players\VisitCommand;
use FrostNetwork\SkyblockCore\commands\players\WandUndo;
use FrostNetwork\SkyblockCore\commands\staff\AdminItemsCommand;
use FrostNetwork\SkyblockCore\commands\staff\BanCommand;
use FrostNetwork\SkyblockCore\commands\staff\BrewRecipeCommand;
use FrostNetwork\SkyblockCore\commands\staff\ClearZombiesCommand;
use FrostNetwork\SkyblockCore\commands\staff\CustomEnchant;
use FrostNetwork\SkyblockCore\commands\staff\GodModeCommand;
use FrostNetwork\SkyblockCore\commands\staff\GlobalTitleCommand;
use FrostNetwork\SkyblockCore\commands\staff\LaunchpadCreateCommand;
use FrostNetwork\SkyblockCore\commands\staff\LogsCommand;
use FrostNetwork\SkyblockCore\commands\staff\MuteCommand;
use FrostNetwork\SkyblockCore\commands\staff\NpcSpawn;
use FrostNetwork\SkyblockCore\commands\staff\RankCommand;
use FrostNetwork\SkyblockCore\commands\staff\RecipeCommand;
use FrostNetwork\SkyblockCore\commands\staff\SetZoneCommand;
use FrostNetwork\SkyblockCore\commands\staff\SpawnSlayerCommand;
use FrostNetwork\SkyblockCore\commands\staff\UnbanCommand;
use FrostNetwork\SkyblockCore\commands\staff\UnmuteCommand;
use FrostNetwork\SkyblockCore\commands\staff\WipeCommand;
use FrostNetwork\SkyblockCore\commands\staff\WorldCommand;
use FrostNetwork\SkyblockCore\Main;

final class CommandsLoader
{
    public static function init(): void
    {
        $Commands = [
            new LanguageCommand(),
            new HubCommand(),
            new EconomyCommand(),
            new RecipeCommand(),
            new BrewRecipeCommand(),
            new VaultCommand(),
            new GemsCommand(),
            new PotionCommand(),
            new LaunchpadCreateCommand(),
            new RankCommand(),
            new FlyCommand(),
            new PetCommand(),
            new AdminItemsCommand(),
            new LogsCommand(),
            new WorldCommand(),
            new BazaarCommand(),
            new CoopCommand(),
            new SettingsCommand(),
            new VisitCommand(),
            new AuctionCommand(),
            new CookieCommand(),
            new WandUndo(),
            new CustomEnchant(),
            new NpcSpawn(),
            new ShopCommand(),
            new SlayerCommand(),
            new SetZoneCommand(),
            new DiscordCommand(),
            new GlobalTitleCommand(),
            new BankCommand(),
            new BanCommand(),
            new UnbanCommand(),
            new MuteCommand(),
            new UnmuteCommand(),
            new WipeCommand(),
            new ClearZombiesCommand(),
            new SpawnSlayerCommand(),
            new GodModeCommand(),
        ];

        foreach ($Commands as $cmd) {
            Main::getInstance()->getServer()->getCommandMap()->register('frost', $cmd);
        }

        $count = count($Commands);
        Main::getInstance()->getLogger()->info("§c{$count}§f commands register !");
    }
}
