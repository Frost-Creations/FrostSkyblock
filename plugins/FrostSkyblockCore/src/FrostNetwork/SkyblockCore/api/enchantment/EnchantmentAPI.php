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

namespace FrostNetwork\SkyblockCore\api\enchantment;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\enchantment\encs\AutoSmelterEnchantment;
use FrostNetwork\SkyblockCore\api\enchantment\encs\ExecuteEnchantment;
use FrostNetwork\SkyblockCore\api\enchantment\encs\GrowthEnchantment;
use FrostNetwork\SkyblockCore\api\enchantment\encs\ProtectionEnchantment;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\AvailableEnchantmentRegistry;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\enchantment\ItemFlags;
use pocketmine\item\enchantment\StringToEnchantmentParser;
use pocketmine\item\Item;

class EnchantmentAPI extends BaseAPI
{
    use EnchantmentTrait;

    public static function registerEnchantments(): void
    {
        self::register(self::AUTO_SMELTER, 'auto_smelter', new AutoSmelterEnchantment('auto smelter', 1, ItemFlags::ALL, ItemFlags::NONE, 1, self::AUTO_SMELTER), [ItemEnchantmentTags::PICKAXE]);
        self::register(self::GROWTH, 'growth', new GrowthEnchantment('growth', 1, ItemFlags::ALL, ItemFlags::NONE, 5, self::GROWTH), [ItemEnchantmentTags::ARMOR]);
        self::register(self::PROTECTION, 'frost_protection', new ProtectionEnchantment('protection', 1, ItemFlags::ALL, ItemFlags::NONE, 10, self::PROTECTION), [ItemEnchantmentTags::ARMOR]);
        self::register(self::EXECUTE, 'execute', new ExecuteEnchantment('execute', 1, ItemFlags::ALL, ItemFlags::NONE, 6, self::EXECUTE), [ItemEnchantmentTags::SWORD]);
    }

    public static function register(int $id, string $name, Enchantment $enchantment, array $tag): void
    {
        EnchantmentIdMap::getInstance()->register($id, $enchantment);
        AvailableEnchantmentRegistry::getInstance()->register($enchantment, $tag, []);
        StringToEnchantmentParser::getInstance()->register($name, fn () => $enchantment);
    }

    public static function addEnchantment(Item $item, int $id, FrostPlayer $player): void
    {
        $item->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId($id)));
        $player->getInventory()->addItem($item);
    }
}
