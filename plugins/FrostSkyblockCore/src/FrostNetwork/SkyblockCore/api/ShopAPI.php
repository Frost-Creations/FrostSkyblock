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

namespace FrostNetwork\SkyblockCore\api;

class ShopAPI extends BaseAPI
{
    private static array $itemLimits = [];

    public static function init(): void
    {
        $data = self::getDatabase()->get('shop-limits') ?? '[]';
        self::$itemLimits = json_decode($data, true) ?: [];
    }

    public static function saveData(): void
    {
        self::getDatabase()->set('shop-limits', json_encode(self::$itemLimits));
    }

    public static function increaseItemLimit(string $uuid, string $itemName, int $amount): void
    {
        self::$itemLimits[$uuid][$itemName] = (self::$itemLimits[$uuid][$itemName] ?? 0) + $amount;
    }

    public static function decreaseItemLimit(string $uuid, string $itemName, int $amount): void
    {
        if (!in_array($itemName, array_keys(self::isLimitedItem()))) {
            return;
        }

        if (!isset(self::$itemLimits[$uuid][$itemName])) {
            self::$itemLimits[$uuid][$itemName] = self::isLimitedItem()[$itemName];
        }

        self::$itemLimits[$uuid][$itemName] = max(0, self::$itemLimits[$uuid][$itemName] - $amount);
    }

    public static function deleteItemLimit(): void
    {
        self::getDatabase()->delete('shop-limits');
        self::$itemLimits = [];
    }

    public static function getItemLimit(string $uuid, string $itemName): ?int
    {
        return self::$itemLimits[$uuid][$itemName] ?? (self::isLimitedItem()[$itemName] ?? null);
    }

    public static function getItemPrice(): array
    {
        return [
            'Rotten Flesh' => 8,
            'Bone' => 8,
            'String' => 10,
            'Slimeball' => 14,
            'Gunpowder' => 10,
            'Zombie Talisman' => 500,
            'Skeleton Talisman' => 500,
            'Village Affinity Talisman' => 2500,
            'Mine Affinity Talisman' => 2500,
            'Intimidation Talisman' => 10000,
            'Scavenger Talisman' => 10000,
            'Diamond Helmet' => 350,
            'Diamond Chestplate' => 440,
            'Diamond Leggings' => 400,
            'Diamond Boots' => 320,
            'Iron Helmet' => 15,
            'Iron Chestplate' => 25,
            'Iron Leggings' => 30,
            'Iron Boots' => 30,
            'Leather Cap' => 10,
            'Leather Tunic' => 15,
            'Leather Pants' => 20,
            'Leather Boots' => 15,

            'Oak Planks' => 2,
            'Spruce Planks' => 2,
            'Birch Planks' => 2,
            'Jungle Planks' => 2,
            'Dark Oak Planks' => 2,
            'Acacia Planks' => 2,

            'Oak Door' => 2,
            'Spruce Door' => 2,
            'Birch Door' => 2,
            'Jungle Door' => 2,
            'Dark Oak Door' => 2,
            'Acacia Door' => 2,

            'Oak Slab' => 2,
            'Spruce Slab' => 2,
            'Birch Slab' => 2,
            'Jungle Slab' => 2,
            'Dark Oak Slab' => 2,
            'Acacia Slab' => 2,

            'Oak Stairs' => 2,
            'Spruce Stairs' => 2,
            'Birch Stairs' => 2,
            'Jungle Stairs' => 2,
            'Dark Oak Stairs' => 2,
            'Acacia Stairs' => 2,

            'Oak Fence' => 2,
            'Spruce Fence' => 2,
            'Birch Fence' => 2,
            'Jungle Fence' => 2,
            'Dark Oak Fence' => 2,
            'Acacia Fence' => 2,

            'Oak Fence Gate' => 2,
            'Spruce Fence Gate' => 2,
            'Birch Fence Gate' => 2,
            'Jungle Fence Gate' => 2,
            'Dark Oak Fence Gate' => 2,
            'Acacia Fence Gate' => 2,

            'Wooden Trapdoor' => 4,
            'Torch' => 2,
            'Wooden Button' => 2,
            'Oak Sign' => 2,
            'Ladder' => 2,
            'Crafting Table' => 2,
            'Chest' => 4,
            'Bookshelf' => 100,

            'Stone' => 2,
            'Cobblestone' => 2,
            'Stone Slab' => 2,
            'Cobblestone Slab' => 2,
            'Cobblestone Stairs' => 2,

            'Stone Bricks' => 2,
            'Stone Brick Slab' => 2,
            'Stone Brick Stairs' => 2,

            'Sand' => 2,
            'Sandstone' => 6,
            'Smooth Sandstone' => 6,
            'Chiseled Sandstone' => 6,
            'Sandstone Slab' => 2,
            'Sandstone Stairs' => 4,

            'Dirt' => 2,
            'Grass Block' => 2,
            'Podzol' => 10,

            'Granite' => 4,
            'Polished Granite' => 4,
            'Diorite' => 4,
            'Polished Diorite' => 4,
            'Andesite' => 4,
            'Polished Andesite' => 4,

            'Ice' => 1,
            'Obsidian' => 99,

            'Iron Door' => 24,

            'Oak Leaves' => 4,
            'Spruce Leaves' => 4,
            'Birch Leaves' => 4,
            'Jungle Leaves' => 4,
            'Dark Oak Leaves' => 4,
            'Acacia Leaves' => 4,

            'Long Grass' => 4,
            'Double Tallgrass' => 2,
            'Flower Pot' => 2,

            'Oak Sapling' => 2,
            'Spruce Sapling' => 2,
            'Birch Sapling' => 2,
            'Jungle Sapling' => 2,
            'Dark Oak Sapling' => 2,
            'Acacia Sapling' => 2,

            'Fern' => 4,
            'Large Fern' => 2,
            'Dead Bush' => 4,

            'Dandelion' => 50,
            'Poppy' => 50,
            'Blue Orchid' => 20,
            'Azure Bluet' => 20,
            'Oxeye Daisy' => 20,
            'Allium' => 20,
            'Peony' => 20,
            'Lilac' => 20,
            'Rose Bush' => 20,
            'White Tulip' => 20,
            'Pink Tulip' => 20,
            'Red Tulip' => 20,
            'Orange Tulip' => 20,

            'Water Bucket' => 12,

            'Block Of Quartz' => 50,
            'Quartz Stairs' => 4,
            'Quartz Slab' => 2,
            'Chiseled Quartz Block' => 3,
            'Pillar Quartz Block' => 3,

            'Nether Bricks' => 4,
            'Nether Bricks Stairs' => 4,
            'Nether Brick Slab' => 2,

            'Glowstone' => 80,
            'Soul Sand' => 8,
            'Netherrack' => 2,

            'Sea Lantern' => 90,
            'Sponge' => 800,
            'Wet Sponge' => 800,

            'Glass Pane' => 1.5,
            'Glass' => 4,

            'Lava Bucket' => 20,
            "Jack O' Lantern" => 10,

            'Wheat' => 10,
            'Carrot' => 10,
            'Potato' => 10,
            'Melon Slice' => 4,
            'Sugarcane' => 10,
            'Pumpkin' => 25,
            'Cocoa Beans' => 5,
            'Red Mushroom' => 25,
            'Brown Mushroom' => 25,
            'Cactus' => 15,
            'Enchanted Bone Meal' => 2,
            'Rookie Hoe' => 10,

            'Fishing Rod' => 50,
            'Minnow Bait' => 15,
            'Raw Cod' => 10,

            'Gold Ingot' => 110,
            'Golden Helmet' => 20,
            'Golden Chestplate' => 32,
            'Golden Leggings' => 28,
            'Golden Boots' => 18,
            'Fancy Sword' => 80,
            'Undead Sword' => 100,
            'Golden Axe' => 10,
            'Golden Pickaxe' => 10,
            'Golden Shovel' => 10,

            'Iron Ingot' => 100,
            'Chainmail Helmet' => 50,
            'Chainmail Chestplate' => 100,
            'Chainmail Leggings' => 75,
            'Chainmail Boots' => 50,
            'Iron Pickaxe' => 60,
        ];
    }

    public static function getItemSellPrice(): array
    {
        return [
            "Zombie's Heart" => 123000,
            'Rotten Flesh' => 2,
            'Bone' => 2,
            'String' => 3,
            'Slimeball' => 5,
            'Gunpowder' => 4,
            'Zombie Talisman' => 50,
            'Skeleton Talisman' => 50,
            'Village Affinity Talisman' => 200,
            'Mine Affinity Talisman' => 200,
            'Intimidation Talisman' => 200,
            'Scavenger Talisman' => 200,
            'Diamond Helmet' => 20,
            'Diamond Chestplate' => 32,
            'Diamond Leggings' => 28,
            'Diamond Boots' => 16,
            'Iron Helmet' => 7,
            'Iron Chestplate' => 12,
            'Iron Leggings' => 10,
            'Iron Boots' => 6,

            'Leather Cap' => 3,
            'Leather Tunic' => 4,
            'Leather Pants' => 3,
            'Leather Boots' => 2,

            'Oak Planks' => 0.5,
            'Spruce Planks' => 0.5,
            'Birch Planks' => 0.5,
            'Jungle Planks' => 0.5,
            'Dark Oak Planks' => 0.5,
            'Acacia Planks' => 0.5,

            'Oak Door' => 1,
            'Spruce Door' => 1,
            'Birch Door' => 1,
            'Jungle Door' => 1,
            'Dark Oak Door' => 1,
            'Acacia Door' => 1,

            'Oak Slab' => 0.5,
            'Spruce Slab' => 0.5,
            'Birch Slab' => 0.5,
            'Jungle Slab' => 0.5,
            'Dark Oak Slab' => 0.5,
            'Acacia Slab' => 0.5,

            'Oak Stairs' => 0.5,
            'Spruce Stairs' => 0.5,
            'Birch Stairs' => 0.5,
            'Jungle Stairs' => 0.5,
            'Dark Oak Stairs' => 0.5,
            'Acacia Stairs' => 0.5,

            'Oak Fence' => 1,
            'Spruce Fence' => 1,
            'Birch Fence' => 1,
            'Jungle Fence' => 1,
            'Dark Oak Fence' => 1,
            'Acacia Fence' => 1,

            'Oak Fence Gate' => 1,
            'Spruce Fence Gate' => 1,
            'Birch Fence Gate' => 1,
            'Jungle Fence Gate' => 1,
            'Dark Oak Fence Gate' => 1,
            'Acacia Fence Gate' => 1,

            'Wooden Trapdoor' => 1.5,
            'Torch' => 0.3,
            'Wooden Button' => 0.1,
            'Oak Sign' => 0.5,
            'Ladder' => 0.5,
            'Crafting Table' => 1,
            'Chest' => 2,
            'Bookshelf' => 20,

            'Stone' => 0.5,
            'Cobblestone' => 0.5,
            'Stone Slab' => 0.5,
            'Cobblestone Slab' => 0.5,
            'Cobblestone Stairs' => 0.5,

            'Stone Bricks' => 0.5,
            'Stone Brick Slab' => 0.5,
            'Stone Brick Stairs' => 0.5,

            'Sand' => 0.5,
            'Sandstone' => 1.5,
            'Smooth Sandstone' => 1.5,
            'Chiseled Sandstone' => 1.5,
            'Sandstone Slab' => 0.5,
            'Sandstone Stairs' => 1,

            'Dirt' => 0.5,
            'Grass Block' => 0.5,
            'Podzol' => 2.5,

            'Granite' => 1,
            'Polished Granite' => 1,
            'Diorite' => 1,
            'Polished Diorite' => 1,
            'Andesite' => 1,
            'Polished Andesite' => 1,

            'Ice' => 0.25,
            'Obsidian' => 25,

            'Iron Door' => 6,

            'Oak Leaves' => 1,
            'Spruce Leaves' => 1,
            'Birch Leaves' => 1,
            'Jungle Leaves' => 1,
            'Dark Oak Leaves' => 1,
            'Acacia Leaves' => 1,

            'Long Grass' => 1,
            'Double Tallgrass' => 0.5,
            'Flower Pot' => 0.5,

            'Oak Sapling' => 0.5,
            'Spruce Sapling' => 0.5,
            'Birch Sapling' => 0.5,
            'Jungle Sapling' => 0.5,
            'Dark Oak Sapling' => 0.5,
            'Acacia Sapling' => 0.5,

            'Fern' => 1,
            'Large Fern' => 0.5,
            'Dead Bush' => 1,

            'Dandelion' => 10,
            'Poppy' => 10,
            'Blue Orchid' => 5,
            'Azure Bluet' => 5,
            'Oxeye Daisy' => 5,
            'Allium' => 5,
            'Peony' => 5,
            'Lilac' => 5,
            'Rose Bush' => 5,
            'White Tulip' => 5,
            'Pink Tulip' => 5,
            'Red Tulip' => 5,
            'Orange Tulip' => 5,

            'Water Bucket' => 3,

            'Block Of Quartz' => 12.5,
            'Quartz Stairs' => 1,
            'Quartz Slab' => 0.5,
            'Chiseled Quartz Block' => 0.75,
            'Pillar Quartz Block' => 0.75,

            'Nether Bricks' => 1.5,
            'Nether Bricks Stairs' => 1,
            'Nether Brick Slab' => 0.5,

            'Glowstone' => 20,
            'Soul Sand' => 2,
            'Netherrack' => 0.5,

            'Sea Lantern' => 22.5,
            'Sponge' => 200,
            'Wet Sponge' => 200,

            'Glass Pane' => 0.4,
            'Glass' => 1,

            'Lava Bucket' => 5,
            "Jack O' Lantern" => 2.5,

            'Wheat' => 6,
            'Carrot' => 3,
            'Potato' => 3,
            'Melon Slice' => 2,
            'Sugarcane' => 4,
            'Pumpkin' => 10,
            'Cocoa Beans' => 3,
            'Red Mushroom' => 10,
            'Brown Mushroom' => 10,
            'Cactus' => 4,
            'Rookie Hoe' => 3,

            'Fishing Rod' => 2,
            'Minnow Bait' => 12,
            'Raw Cod' => 6,

            'Gold Ingot' => 3,
            'Golden Helmet' => 10,
            'Golden Chestplate' => 16,
            'Golden Leggings' => 14,
            'Golden Boots' => 8,
            'Fancy Sword' => 50,
            'Undead Sword' => 5,
            'Golden Axe' => 6,
            'Golden Pickaxe' => 6,
            'Golden Shovel' => 3,

            'Iron Ingot' => 2,
            'Chainmail Helmet' => 7,
            'Chainmail Chestplate' => 12,
            'Chainmail Leggings' => 10,
            'Chainmail Boots' => 6,
            'Iron Pickaxe' => 4,
        ];
    }

    public static function isLimitedItem(): array
    {
        return [
            'Wheat' => 640,
            'Carrot' => 640,
            'Potato' => 640,
            'Melon Slice' => 640,
            'Sugarcane' => 640,
            'Pumpkin' => 640,
            'Cocoa Beans' => 640,
            'Red Mushroom' => 640,
            'Brown Mushroom' => 640,
            'Sand' => 640,
            'Cactus' => 640,
            'Minnow Bait' => 640,
            'Raw Cod' => 640,
            'Gold Ingot' => 640,
            'Iron Ingot' => 640,
        ];
    }
}
