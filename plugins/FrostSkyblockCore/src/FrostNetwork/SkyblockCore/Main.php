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

namespace FrostNetwork\SkyblockCore;

use CortexPE\Commando\exception\HookAlreadyRegistered;
use CortexPE\Commando\PacketHooker;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\auction\AuctionAPI;
use FrostNetwork\SkyblockCore\api\BankAPI;
use FrostNetwork\SkyblockCore\api\BrewingAPI;
use FrostNetwork\SkyblockCore\api\BlockRegenAPI;
use FrostNetwork\SkyblockCore\api\CalendarAPI;
use FrostNetwork\SkyblockCore\api\collection\CollectionAPI;
use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\CraftingAPI;
use FrostNetwork\SkyblockCore\api\DatabaseAPI;
use FrostNetwork\SkyblockCore\api\enchantment\EnchantmentAPI;
use FrostNetwork\SkyblockCore\api\FishingAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\launchpads\LaunchpadAPI;
use FrostNetwork\SkyblockCore\api\npc\NPCAPI;
use FrostNetwork\SkyblockCore\api\npcquests\NpcQuestAPI;
use FrostNetwork\SkyblockCore\api\objective\ObjectiveAPI;
use FrostNetwork\SkyblockCore\api\pet\PetAPI;
use FrostNetwork\SkyblockCore\api\rank\RankAPI;
use FrostNetwork\SkyblockCore\api\reforge\ReforgeAPI;
use FrostNetwork\SkyblockCore\api\ShopAPI;
use FrostNetwork\SkyblockCore\api\skills\SkillAPI;
use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\api\TimingsAPI;
use FrostNetwork\SkyblockCore\api\trades\TradesAPI;
use FrostNetwork\SkyblockCore\api\worldAPI\IslandGenerator;
use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\blocks\tile\HyperFurnaceTile;
use FrostNetwork\SkyblockCore\blocks\tile\minionChestTile;
use FrostNetwork\SkyblockCore\entitys\minion\farmerMinion\FarmerHandler;
use FrostNetwork\SkyblockCore\entitys\minion\fishingMinion\FishingHandler;
use FrostNetwork\SkyblockCore\entitys\minion\foragingMinion\ForagingHandler;
use FrostNetwork\SkyblockCore\entitys\minion\minerMinion\MinerHandler;
use FrostNetwork\SkyblockCore\entitys\minion\slayer\SlayerHandler;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Chicken;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Cow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Pig;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Sheep;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Skeleton;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Spider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\VanillaEntity;
use FrostNetwork\SkyblockCore\tasks\IslandEntitySpawnTask;
use FrostNetwork\SkyblockCore\tasks\ShopTask;
use FrostNetwork\SkyblockCore\tasks\SlayerMobSpawnTask;
use FrostNetwork\SkyblockCore\utils\Interface\FurnaceInvMenuType;
use FrostNetwork\SkyblockCore\utils\Loaders\Loader;
use FrostNetwork\SkyblockCore\utils\Utils;
use libasynCurl\Curl;
use muqsit\InvMenu\InvMenuHandler;
use pocketmine\block\tile\TileFactory;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\generator\GeneratorManager;
use SOFe\AwaitStd\AwaitStd;

class Main extends PluginBase
{
    use SingletonTrait;

    public const FAKE_ENCH_ID = -1;

    public const INV_MENU_TYPE_FURNACE = 'hyper:furnace';

    public static array $profanities = [];

    private AwaitStd $std;

    private DatabaseAPI $database;

    public function onLoad(): void
    {
        self::$instance = $this;
        spl_autoload_register(function (string $class): void {
            if (str_starts_with($class, "CortexPE\\Commando\\")) {
                $relative = substr($class, strlen("CortexPE\\Commando\\"));
                $file = dirname(__DIR__, 3) . "/vendor/cortexpe/Commando-PM5/Commando-PM5/src/CortexPE/Commando/" . str_replace("\\", "/", $relative) . ".php";
                if (is_file($file)) {
                    require_once $file;
                }
            }
        });
        @mkdir($this->getDataFolder().'cache');
        @mkdir($this->getDataFolder().'cache/island');
        @mkdir($this->getDataFolder().'lang');

        date_default_timezone_set('Asia/Kolkata');

        $this->saveResource('lang/en.yml');
        $this->saveResource('lang/hi.yml');
        $this->saveResource('profanity_filter.wlist');

        LanguageAPI::loadCaches();

        $lines = file($this->getDataFolder().'profanity_filter.wlist', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        self::$profanities = array_values(array_filter(array_map('trim', $lines), fn ($w) => '' !== $w));

        EnchantmentIdMap::getInstance()->register(self::FAKE_ENCH_ID, new Enchantment('Glow', 1, 0xFFFF, 0x0, 1));

        TileFactory::getInstance()->register(minionChestTile::class);
        TileFactory::getInstance()->register(HyperFurnaceTile::class, ['HyperFurnace']);

        GeneratorManager::getInstance()->addGenerator(IslandGenerator::class, 'void', fn () => null, true);

        TimingsAPI::init();
        $this->database = new DatabaseAPI();
    }

    public function getDatabase(): DatabaseAPI
    {
        return $this->database;
    }

    public function getStd(): AwaitStd
    {
        return $this->std;
    }

    /**
     * @throws HookAlreadyRegistered
     */
    protected function onEnable(): void
    {
        self::$instance = $this;
        $this->std = AwaitStd::init($this);

        if (class_exists(InvMenuHandler::class) && !InvMenuHandler::isRegistered()) {
            InvMenuHandler::register($this);
        }

        // if (class_exists(PacketHooker::class) && !PacketHooker::isRegistered()) {
        //     PacketHooker::register($this);
        // }

        if (!Curl::isRegistered()) {
            Curl::register($this);
        }

        EnchantmentAPI::registerEnchantments();
        Loader::init();
        BlockRegenAPI::init();
        LaunchpadAPI::init();
        VanillaEntity::init();
        FishingAPI::init();
        SkillAPI::init();
        CollectionAPI::init();
        PetAPI::init();
        TradesAPI::init();
        NpcQuestAPI::init();
        SlayerAPI::init();
        ZoneAPI::init();

        CommunicationAPI::init();

        MinerHandler::init();
        FarmerHandler::init();
        ForagingHandler::init();
        SlayerHandler::init();
        FishingHandler::init();
        BankAPI::init();
        ReforgeAPI::init();
        ShopAPI::init();

        $this->reloadConfig();

        $entityClasses = [
            Zombie::class,
            Creeper::class,
            Spider::class,
            Sheep::class,
            Pig::class,
            Cow::class,
            Skeleton::class,
            Chicken::class,
        ];

        if (API::isIslandServer()) {
            $this->getScheduler()->scheduleRepeatingTask(new IslandEntitySpawnTask(10, $entityClasses), 120);
        }

        $this->getScheduler()->scheduleRepeatingTask(new SlayerMobSpawnTask(), 40);
        $this->getScheduler()->scheduleRepeatingTask(new ShopTask(), 20 * 40);

        CraftingAPI::registerRecipes();
        BrewingAPI::registerRecipes();
        RankAPI::registerRanks();
        NPCAPI::registerNPCs();
        ObjectiveAPI::registerObjectives();
        CalendarAPI::registerCalendar();
        AuctionAPI::loadListings();

        InvMenuHandler::getTypeRegistry()->register(self::INV_MENU_TYPE_FURNACE, new FurnaceInvMenuType());
    }

    protected function onDisable(): void
    {
        foreach ($this->getServer()->getOnlinePlayers() as $player) {
            if ($player instanceof FrostPlayer) {
                $player->removeCurrentWindow(); // To prevent any issues with open inventories!!
                $player->disconnect('server is restarting');
            }
        }

        foreach (Utils::$importantTasks as $importantTask) {
            $importantTask->run();
        }

        BlockRegenAPI::close();
        BankAPI::saveBank();
        ShopAPI::saveData();
        AuctionAPI::saveListings();
        CraftingAPI::saveRecipesInDatabase();
    }
}
