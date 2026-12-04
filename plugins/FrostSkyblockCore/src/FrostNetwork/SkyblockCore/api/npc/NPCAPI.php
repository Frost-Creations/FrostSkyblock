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

namespace FrostNetwork\SkyblockCore\api\npc;

use customiesdevs\customies\entity\CustomiesEntityFactory;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\entitys\npc\JerryNPC;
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
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

class NPCAPI extends BaseAPI
{
    public static function registerNPCs(): void
    {
        EntityFactory::getInstance()->register(JerryNPC::class, function (World $world, CompoundTag $nbt): JerryNPC {
            return new JerryNPC(EntityDataHelper::parseLocation($nbt, $world), $nbt);
        }, ['entity:jerry', 'jerry']);

        CustomiesEntityFactory::getInstance()->registerEntity(YekrutNPC::class, 'mule:tiny_vu');
        CustomiesEntityFactory::getInstance()->registerEntity(GaredNPC::class, 'frost:npc_quest2_red');
        CustomiesEntityFactory::getInstance()->registerEntity(SelericNPC::class, 'mule:wam_creeper');
        CustomiesEntityFactory::getInstance()->registerEntity(JadeNPC::class, 'mule:tiny_iron_golem');
        CustomiesEntityFactory::getInstance()->registerEntity(AdamNPC::class, 'mule:tiny_vu_adventurer');
        CustomiesEntityFactory::getInstance()->registerEntity(LukeNPC::class, 'mule:tiny_jens');
        CustomiesEntityFactory::getInstance()->registerEntity(RennaNPC::class, 'mule:tiny_agnes');
        CustomiesEntityFactory::getInstance()->registerEntity(WalterNPC::class, 'mule:tiny_zombie');
        CustomiesEntityFactory::getInstance()->registerEntity(BankNPC::class, 'frost:npc_bank');
        CustomiesEntityFactory::getInstance()->registerEntity(WeaponSmithNPC::class, 'frost:npc_weaponsmith2');
        CustomiesEntityFactory::getInstance()->registerEntity(ElizabethNPC::class, 'frost:npc_elizabeth');
        CustomiesEntityFactory::getInstance()->registerEntity(WumpusNPC::class, 'frost:npc_wumpus');
        CustomiesEntityFactory::getInstance()->registerEntity(WumpusChristmasNPC::class, 'frost:npc_wumpus_christmas');
        CustomiesEntityFactory::getInstance()->registerEntity(WumpusEasterNPC::class, 'frost:npc_wumpus_easter');
        CustomiesEntityFactory::getInstance()->registerEntity(WumpusHalloweenNPC::class, 'frost:npc_wumpus_halloween');
        CustomiesEntityFactory::getInstance()->registerEntity(WumpusLeprechaunNPC::class, 'frost:npc_wumpus_leprechaun');
        CustomiesEntityFactory::getInstance()->registerEntity(WumpusSummerNPC::class, 'frost:npc_wumpus_summer');
        CustomiesEntityFactory::getInstance()->registerEntity(LoreAdventurer2NPC::class, 'noxcrew.fwo:lore_adventurer_pet');
    }
}
