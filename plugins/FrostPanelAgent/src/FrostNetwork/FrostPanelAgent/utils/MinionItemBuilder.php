<?php

namespace FrostNetwork\FrostPanelAgent\utils;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use ReflectionClass;

class MinionItemBuilder {

    private static function toRoman(int $num): string {
        if (class_exists(Utils::class) && method_exists(Utils::class, 'roman')) {
            try {
                return Utils::roman($num);
            } catch (\Throwable $e) {}
        }
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI'];
        return $map[$num] ?? (string)$num;
    }

    public static function createMinionItem(string $baseMinionName, int $level = 1): ?Item {
        $level = max(1, min(11, $level));
        $cleanBase = strtolower(trim(str_replace(['minions', 'minion', 'log', ' '], ['', '', '', '_'], $baseMinionName)));
        $cleanBase = trim($cleanBase, '_');
        if (empty($cleanBase)) {
            $cleanBase = 'cobblestone';
        }

        // Exact item ID constant from CustomItemIds (e.g. CustomItemIds::ACACIA_1 -> 'frost:acacia_1')
        $constantName = strtoupper($cleanBase) . '_' . $level;
        $itemID = null;

        if (class_exists(CustomItemIds::class)) {
            try {
                $ref = new ReflectionClass(CustomItemIds::class);
                if ($ref->hasConstant($constantName)) {
                    $itemID = $ref->getConstant($constantName);
                }
            } catch (\Throwable $e) {}
        }

        if ($itemID === null) {
            $itemID = "frost:{$cleanBase}_{$level}";
        }

        $item = null;
        if (class_exists(API::class) && method_exists(API::class, 'getItem')) {
            try {
                $item = API::getItem($itemID);
            } catch (\Throwable $e) {}
        }

        if ($item === null) {
            $item = StringToItemParser::getInstance()->parse($itemID);
        }

        if ($item === null) {
            // Fallback to level 1 item
            $fallbackConstant = strtoupper($cleanBase) . '_1';
            if (class_exists(CustomItemIds::class) && defined(CustomItemIds::class . '::' . $fallbackConstant)) {
                $itemID = constant(CustomItemIds::class . '::' . $fallbackConstant);
                try {
                    $item = API::getItem($itemID);
                } catch (\Throwable $e) {}
            }
        }

        if ($item === null) {
            return null;
        }

        // Determine Minion Category Type & TargetId
        $type = 'Miner';
        $targetId = '';
        $blockDisplayName = ucwords(str_replace('_', ' ', $cleanBase));

        if (in_array($cleanBase, ['acacia', 'birch', 'dark_oak', 'jungle', 'oak', 'spruce', 'foraging'], true)) {
            $type = 'Foraging';
            if (!str_contains(strtolower($blockDisplayName), 'log')) {
                $blockDisplayName .= ' Log';
            }
            switch ($cleanBase) {
                case 'acacia': $targetId = VanillaBlocks::ACACIA_LOG()->getName(); break;
                case 'birch': $targetId = VanillaBlocks::BIRCH_LOG()->getName(); break;
                case 'dark_oak': $targetId = VanillaBlocks::DARK_OAK_LOG()->getName(); break;
                case 'jungle': $targetId = VanillaBlocks::JUNGLE_LOG()->getName(); break;
                case 'spruce': $targetId = VanillaBlocks::SPRUCE_LOG()->getName(); break;
                default: $targetId = VanillaBlocks::OAK_LOG()->getName(); break;
            }
        } elseif (in_array($cleanBase, ['carrot', 'potato', 'pumpkin', 'wheat', 'melon', 'sugarcane', 'farmer', 'cocoa', 'cactus'], true)) {
            $type = 'Farmer';
            switch ($cleanBase) {
                case 'pumpkin': $targetId = VanillaBlocks::PUMPKIN()->asItem()->getName(); break;
                case 'wheat': $targetId = VanillaBlocks::WHEAT()->getName(); break;
                case 'carrot': $targetId = VanillaBlocks::CARROTS()->getName(); break;
                case 'melon': $targetId = VanillaBlocks::MELON()->getName(); break;
                case 'sugarcane': $targetId = VanillaBlocks::SUGARCANE()->getName(); break;
                case 'potato': $targetId = VanillaBlocks::POTATOES()->getName(); break;
                case 'cactus': $targetId = VanillaBlocks::CACTUS()->getName(); break;
                default: $targetId = VanillaBlocks::WHEAT()->getName(); break;
            }
        } elseif (in_array($cleanBase, ['zombie', 'skeleton', 'spider', 'cave_spider', 'creeper', 'enderman', 'blaze', 'ghast', 'slayer', 'chicken', 'cow', 'pig', 'sheep'], true)) {
            $type = 'Slayer';
            $targetId = "FrostNetwork\\SkyblockCore\\entitys\\vanillaEntitys\\entity\\" . ($cleanBase === 'cave_spider' ? 'monster\\CaveSpider' : 'monster\\' . ucfirst($cleanBase));
        } elseif ($cleanBase === 'fishing') {
            $type = 'Fishing';
            $targetId = VanillaItems::RAW_FISH()->getName();
        } else {
            // Miner
            $type = 'Miner';
            switch ($cleanBase) {
                case 'cobblestone': $targetId = VanillaBlocks::COBBLESTONE()->asItem()->getName(); break;
                case 'iron': $targetId = VanillaBlocks::IRON_ORE()->asItem()->getName(); break;
                case 'gold': $targetId = VanillaBlocks::GOLD_ORE()->asItem()->getName(); break;
                case 'clay': $targetId = VanillaBlocks::CLAY()->asItem()->getName(); break;
                case 'coal': $targetId = VanillaBlocks::COAL_ORE()->asItem()->getName(); break;
                case 'gravel': $targetId = VanillaBlocks::GRAVEL()->asItem()->getName(); break;
                case 'diamond': $targetId = VanillaBlocks::DIAMOND_ORE()->asItem()->getName(); break;
                case 'obsidian': $targetId = VanillaBlocks::OBSIDIAN()->asItem()->getName(); break;
                case 'redstone': $targetId = VanillaBlocks::REDSTONE_ORE()->asItem()->getName(); break;
                case 'emerald': $targetId = VanillaBlocks::EMERALD_ORE()->asItem()->getName(); break;
                case 'lapis': $targetId = VanillaBlocks::LAPIS_LAZULI_ORE()->asItem()->getName(); break;
                default: $targetId = VanillaBlocks::COBBLESTONE()->asItem()->getName(); break;
            }
        }

        // Exact Custom Name format matching BaseMinion::getEggItem()
        $item->setCustomName('§r§6' . $blockDisplayName . ' Minion §c§l' . self::toRoman($level));

        // Speed & Storage calculations matching BaseMinion
        $speedSeconds = max(10, 48 - (($level - 1) * 3));
        $maxStorage = (int)ceil(($level + 1) * 64);

        // Exact Lore format matching BaseMinion::getEggItem()
        $item->setLore([
            '§r§7Place this minion and it will',
            '§r§7start generating and mining',
            "§r§7{$blockDisplayName}!",
            '§r',
            '§r§7Requires an open',
            "§r§7area to place {$blockDisplayName}.",
            '§r',
            '§r§7Minions also work when you are',
            '§r§7offline!',
            '§r',
            '§r§7Time Between Actions: §a' . $speedSeconds . 's',
            '§r§7Max Storage: §e' . $maxStorage,
            '',
            '§r ',
        ]);

        // Inject Exact NBT Compound Tags matching BaseMinion::getEggItem()
        $skinId = $cleanBase . '_';
        $upgrades = 'Null, Null, Null';

        $nbt = $item->getNamedTag();
        $nbt->setTag('Information', CompoundTag::create()
            ->setInt('Level', $level)
            ->setString('skin', $skinId)
            ->setString('Type', $type)
            ->setString('Upgrades', $upgrades)
            ->setString('TargetId', $targetId)
        );
        $nbt->setString('minion', 'true');
        $item->setNamedTag($nbt);

        return $item;
    }
}
