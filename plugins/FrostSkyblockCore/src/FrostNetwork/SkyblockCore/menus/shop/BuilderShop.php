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

namespace FrostNetwork\SkyblockCore\menus\shop;

use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\VanillaItems;

class BuilderShop
{
    public static function shopMenu(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::woodWorking($player);

                    break;

                case 1:
                    self::rocksBricks($player);

                    break;

                case 2:
                    self::greenThumb($player);

                    break;

                case 3:
                    self::variety($player);

                    break;

                case 4:
                    new SellMenu($player);

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rBuilderShop');
        $form->setContent('(1) Welcome to the Builder Shop! Choose an option below:');
        $form->addButton('Wood Working', 'textures/blocks/planks_oak');
        $form->addButton('Rocks And Bricks', 'textures/blocks/cobblestone');
        $form->addButton('Green Thumb', 'textures/blocks/cactus_flower');
        $form->addButton('Variety', 'textures/blocks/glass');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $player->sendForm($form);
    }

    private static function woodWorking(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0: BuyMenu::buyMenu($player, VanillaBlocks::OAK_PLANKS()->asItem());

                    break;

                case 1: BuyMenu::buyMenu($player, VanillaBlocks::SPRUCE_PLANKS()->asItem());

                    break;

                case 2: BuyMenu::buyMenu($player, VanillaBlocks::BIRCH_PLANKS()->asItem());

                    break;

                case 3: BuyMenu::buyMenu($player, VanillaBlocks::JUNGLE_PLANKS()->asItem());

                    break;

                case 4: BuyMenu::buyMenu($player, VanillaBlocks::DARK_OAK_PLANKS()->asItem());

                    break;

                case 5: BuyMenu::buyMenu($player, VanillaBlocks::ACACIA_PLANKS()->asItem());

                    break;

                case 6: BuyMenu::buyMenu($player, VanillaBlocks::OAK_DOOR()->asItem());

                    break;

                case 7: BuyMenu::buyMenu($player, VanillaBlocks::SPRUCE_DOOR()->asItem());

                    break;

                case 8: BuyMenu::buyMenu($player, VanillaBlocks::BIRCH_DOOR()->asItem());

                    break;

                case 9: BuyMenu::buyMenu($player, VanillaBlocks::JUNGLE_DOOR()->asItem());

                    break;

                case 10: BuyMenu::buyMenu($player, VanillaBlocks::DARK_OAK_DOOR()->asItem());

                    break;

                case 11: BuyMenu::buyMenu($player, VanillaBlocks::ACACIA_DOOR()->asItem());

                    break;

                case 12: BuyMenu::buyMenu($player, VanillaBlocks::OAK_SLAB()->asItem());

                    break;

                case 13: BuyMenu::buyMenu($player, VanillaBlocks::SPRUCE_SLAB()->asItem());

                    break;

                case 14: BuyMenu::buyMenu($player, VanillaBlocks::BIRCH_SLAB()->asItem());

                    break;

                case 15: BuyMenu::buyMenu($player, VanillaBlocks::JUNGLE_SLAB()->asItem());

                    break;

                case 16: BuyMenu::buyMenu($player, VanillaBlocks::DARK_OAK_SLAB()->asItem());

                    break;

                case 17: BuyMenu::buyMenu($player, VanillaBlocks::ACACIA_SLAB()->asItem());

                    break;

                case 18: BuyMenu::buyMenu($player, VanillaBlocks::OAK_STAIRS()->asItem());

                    break;

                case 19: BuyMenu::buyMenu($player, VanillaBlocks::SPRUCE_STAIRS()->asItem());

                    break;

                case 20: BuyMenu::buyMenu($player, VanillaBlocks::BIRCH_STAIRS()->asItem());

                    break;

                case 21: BuyMenu::buyMenu($player, VanillaBlocks::JUNGLE_STAIRS()->asItem());

                    break;

                case 22: BuyMenu::buyMenu($player, VanillaBlocks::DARK_OAK_STAIRS()->asItem());

                    break;

                case 23: BuyMenu::buyMenu($player, VanillaBlocks::ACACIA_STAIRS()->asItem());

                    break;

                case 24: BuyMenu::buyMenu($player, VanillaBlocks::OAK_FENCE()->asItem());

                    break;

                case 25: BuyMenu::buyMenu($player, VanillaBlocks::SPRUCE_FENCE()->asItem());

                    break;

                case 26: BuyMenu::buyMenu($player, VanillaBlocks::BIRCH_FENCE()->asItem());

                    break;

                case 27: BuyMenu::buyMenu($player, VanillaBlocks::JUNGLE_FENCE()->asItem());

                    break;

                case 28: BuyMenu::buyMenu($player, VanillaBlocks::DARK_OAK_FENCE()->asItem());

                    break;

                case 29: BuyMenu::buyMenu($player, VanillaBlocks::ACACIA_FENCE()->asItem());

                    break;

                case 30: BuyMenu::buyMenu($player, VanillaBlocks::OAK_FENCE_GATE()->asItem());

                    break;

                case 31: BuyMenu::buyMenu($player, VanillaBlocks::SPRUCE_FENCE_GATE()->asItem());

                    break;

                case 32: BuyMenu::buyMenu($player, VanillaBlocks::BIRCH_FENCE_GATE()->asItem());

                    break;

                case 33: BuyMenu::buyMenu($player, VanillaBlocks::JUNGLE_FENCE_GATE()->asItem());

                    break;

                case 34: BuyMenu::buyMenu($player, VanillaBlocks::DARK_OAK_FENCE_GATE()->asItem());

                    break;

                case 35: BuyMenu::buyMenu($player, VanillaBlocks::ACACIA_FENCE_GATE()->asItem());

                    break;

                case 36: BuyMenu::buyMenu($player, VanillaBlocks::OAK_TRAPDOOR()->asItem());

                    break; // Wooden Trapdoor

                case 37: BuyMenu::buyMenu($player, VanillaBlocks::TORCH()->asItem());

                    break;

                case 38: BuyMenu::buyMenu($player, VanillaBlocks::OAK_BUTTON()->asItem());

                    break; // Wooden Button

                case 39: BuyMenu::buyMenu($player, VanillaBlocks::OAK_SIGN()->asItem());

                    break;

                case 40: BuyMenu::buyMenu($player, VanillaBlocks::LADDER()->asItem());

                    break;

                case 41: BuyMenu::buyMenu($player, VanillaBlocks::CRAFTING_TABLE()->asItem());

                    break;

                case 42: BuyMenu::buyMenu($player, VanillaBlocks::CHEST()->asItem());

                    break;

                case 43: BuyMenu::buyMenu($player, VanillaBlocks::BOOKSHELF()->asItem());

                    break;

                case 44:
                    new SellMenu($player);

                    break;

                case 45:
                    self::shopMenu($player);

                    break;
            }
        });

        $form->setTitle('§s§h§o§p§rWoodWorkingShop');
        $form->setContent('(2) Welcome to the Builder Shop! Choose an option below:');

        // Buttons in same order as switch above
        $form->addButton('Oak Planks', 'textures/blocks/planks_oak');
        $form->addButton('Spruce Planks', 'textures/blocks/planks_spruce');
        $form->addButton('Birch Planks', 'textures/blocks/planks_birch');
        $form->addButton('Jungle Planks', 'textures/blocks/planks_jungle');
        $form->addButton('Dark Oak Planks', 'textures/blocks/planks_big_oak');
        $form->addButton('Acacia Planks', 'textures/blocks/planks_acacia');

        $form->addButton('Oak Door', 'textures/items/door_wood');
        $form->addButton('Spruce Door', 'textures/items/door_spruce');
        $form->addButton('Birch Door', 'textures/items/door_birch');
        $form->addButton('Jungle Door', 'textures/items/door_jungle');
        $form->addButton('Dark Oak Door', 'textures/items/door_dark_oak');
        $form->addButton('Acacia Door', 'textures/items/door_acacia');

        $form->addButton('Oak Slab', 'textures/blocks/planks_oak');
        $form->addButton('Spruce Slab', 'textures/blocks/planks_spruce');
        $form->addButton('Birch Slab', 'textures/blocks/planks_birch');
        $form->addButton('Jungle Slab', 'textures/blocks/planks_jungle');
        $form->addButton('Dark Oak Slab', 'textures/blocks/planks_big_oak');
        $form->addButton('Acacia Slab', 'textures/blocks/planks_acacia');

        $form->addButton('Oak Stairs', 'textures/blocks/planks_oak');
        $form->addButton('Spruce Stairs', 'textures/blocks/planks_spruce');
        $form->addButton('Birch Stairs', 'textures/blocks/planks_birch');
        $form->addButton('Jungle Stairs', 'textures/blocks/planks_jungle');
        $form->addButton('Dark Oak Stairs', 'textures/blocks/planks_big_oak');
        $form->addButton('Acacia Stairs', 'textures/blocks/planks_acacia');

        $form->addButton('Oak Fence', 'textures/blocks/bamboo_fence');
        $form->addButton('Spruce Fence', 'textures/blocks/bamboo_fence');
        $form->addButton('Birch Fence', 'textures/blocks/bamboo_fence');
        $form->addButton('Jungle Fence', 'textures/blocks/bamboo_fence');
        $form->addButton('Dark Oak Fence', 'textures/blocks/bamboo_fence');
        $form->addButton('Acacia Fence', 'textures/blocks/bamboo_fence');

        $form->addButton('Oak Fence Gate', 'textures/blocks/bamboo_fence_gate');
        $form->addButton('Spruce Fence Gate', 'textures/blocks/bamboo_fence_gate');
        $form->addButton('Birch Fence Gate', 'textures/blocks/bamboo_fence_gate');
        $form->addButton('Jungle Fence Gate', 'textures/blocks/bamboo_fence_gate');
        $form->addButton('Dark Oak Fence Gate', 'textures/blocks/bamboo_fence_gate');
        $form->addButton('Acacia Fence Gate', 'textures/blocks/bamboo_fence_gate');

        $form->addButton('Wooden Trapdoor', 'textures/blocks/acacia_trapdoor');
        $form->addButton('Torch', 'textures/blocks/copper_torch');
        $form->addButton('Wooden Button', 'textures/blocks/planks_oak');
        $form->addButton('Oak Sign', 'textures/items/sign');
        $form->addButton('Ladder', 'textures/blocks/ladder');
        $form->addButton('Crafting Table', 'textures/blocks/crafting_table_front');
        $form->addButton('Chest', 'textures/blocks/chest_front');
        $form->addButton('Bookshelf', 'textures/blocks/bookshelf');

        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function rocksBricks(FrostPlayer $player): void
    {
        $items = [
            ['Stone', VanillaBlocks::STONE()->asItem(), 'textures/blocks/stone'],
            ['Cobblestone', VanillaBlocks::COBBLESTONE()->asItem(), 'textures/blocks/cobblestone'],
            ['Stone Slab', VanillaBlocks::STONE_SLAB()->asItem(), 'textures/blocks/stone_slab_side'],
            ['Cobblestone Slab', VanillaBlocks::COBBLESTONE_SLAB()->asItem(), 'textures/blocks/cobblestone'],
            ['Cobblestone Stairs', VanillaBlocks::COBBLESTONE_STAIRS()->asItem(), 'textures/blocks/cobblestone'],

            ['Stone Bricks', VanillaBlocks::STONE_BRICKS()->asItem(), 'textures/blocks/stonebrick'],
            ['Stone Brick Slab', VanillaBlocks::STONE_BRICK_SLAB()->asItem(), 'textures/blocks/stonebrick'],
            ['Stone Brick Stairs', VanillaBlocks::STONE_BRICK_STAIRS()->asItem(), 'textures/blocks/stonebrick'],

            ['Sand', VanillaBlocks::SAND()->asItem(), 'textures/blocks/sand'],
            ['Sandstone', VanillaBlocks::SANDSTONE()->asItem(), 'textures/blocks/sandstone_normal'],
            ['Smooth Sandstone', VanillaBlocks::SMOOTH_SANDSTONE()->asItem(), 'textures/blocks/sandstone_smooth'],
            ['Chiseled Sandstone', VanillaBlocks::CHISELED_SANDSTONE()->asItem(), 'textures/blocks/sandstone_carved'],
            ['Sandstone Slab', VanillaBlocks::SANDSTONE_SLAB()->asItem(), 'textures/blocks/sandstone_normal'],
            ['Sandstone Stairs', VanillaBlocks::SANDSTONE_STAIRS()->asItem(), 'textures/blocks/sandstone_normal'],

            ['Dirt', VanillaBlocks::DIRT()->asItem(), 'textures/blocks/dirt'],
            ['Grass Block', VanillaBlocks::GRASS()->asItem(), 'textures/blocks/grass_side'],
            ['Podzol', VanillaBlocks::PODZOL()->asItem(), 'textures/blocks/dirt_podzol_side'],

            ['Granite', VanillaBlocks::GRANITE()->asItem(), 'textures/blocks/granite'],
            ['Polished Granite', VanillaBlocks::POLISHED_GRANITE()->asItem(), 'textures/blocks/polished_granite'],
            ['Diorite', VanillaBlocks::DIORITE()->asItem(), 'textures/blocks/diorite'],
            ['Polished Diorite', VanillaBlocks::POLISHED_DIORITE()->asItem(), 'textures/blocks/polished_diorite'],
            ['Andesite', VanillaBlocks::ANDESITE()->asItem(), 'textures/blocks/andesite'],
            ['Polished Andesite', VanillaBlocks::POLISHED_ANDESITE()->asItem(), 'textures/blocks/polished_andesite'],

            ['Ice', VanillaBlocks::ICE()->asItem(), 'textures/blocks/ice'],
            ['Obsidian', VanillaBlocks::OBSIDIAN()->asItem(), 'textures/blocks/obsidian'],

            ['Iron Door', VanillaBlocks::IRON_DOOR()->asItem(), 'textures/items/iron_door'],
        ];

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($items) {
            if (null === $data) {
                return;
            }

            $count = count($items);

            if ($data < $count) {
                $selected = $items[$data];
                BuyMenu::buyMenu($player, $selected[1]);
            } else {
                switch ($data - $count) {
                    case 0:
                        new SellMenu($player);

                        break;

                    case 1:
                        self::shopMenu($player);

                        break;
                }
            }
        });

        $form->setTitle('§s§h§o§p§rBuilder - Rocks & Bricks');
        $form->setContent('(2) Purchase building blocks:');

        foreach ($items as $item) {
            $form->addButton($item[0], $item[2]);
        }

        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');

        $player->sendForm($form);
    }

    private static function greenThumb(FrostPlayer $player): void
    {
        $items = [
            ['Oak Leaves', VanillaBlocks::OAK_LEAVES()->asItem(), 'textures/blocks/leaves_oak'],
            ['Spruce Leaves', VanillaBlocks::SPRUCE_LEAVES()->asItem(), 'textures/blocks/leaves_spruce'],
            ['Birch Leaves', VanillaBlocks::BIRCH_LEAVES()->asItem(), 'textures/blocks/leaves_birch'],
            ['Jungle Leaves', VanillaBlocks::JUNGLE_LEAVES()->asItem(), 'textures/blocks/leaves_jungle'],
            ['Dark Oak Leaves', VanillaBlocks::DARK_OAK_LEAVES()->asItem(), 'textures/blocks/leaves_big_oak'],
            ['Acacia Leaves', VanillaBlocks::ACACIA_LEAVES()->asItem(), 'textures/blocks/leaves_acacia'],

            ['Long Grass', VanillaBlocks::TALL_GRASS()->asItem(), 'textures/blocks/tallgrass'],
            ['Double Tallgrass', VanillaBlocks::DOUBLE_TALLGRASS()->asItem(), 'textures/blocks/double_plant_grass_bottom'],
            ['Flower Pot', VanillaBlocks::FLOWER_POT()->asItem(), 'textures/blocks/flower_pot'],

            ['Oak Sapling', VanillaBlocks::OAK_SAPLING()->asItem(), 'textures/blocks/sapling_oak'],
            ['Spruce Sapling', VanillaBlocks::SPRUCE_SAPLING()->asItem(), 'textures/blocks/sapling_spruce'],
            ['Birch Sapling', VanillaBlocks::BIRCH_SAPLING()->asItem(), 'textures/blocks/sapling_birch'],
            ['Jungle Sapling', VanillaBlocks::JUNGLE_SAPLING()->asItem(), 'textures/blocks/sapling_jungle'],
            ['Dark Oak Sapling', VanillaBlocks::DARK_OAK_SAPLING()->asItem(), 'textures/blocks/sapling_big_oak'],
            ['Acacia Sapling', VanillaBlocks::ACACIA_SAPLING()->asItem(), 'textures/blocks/sapling_acacia'],

            ['Fern', VanillaBlocks::FERN()->asItem(), 'textures/blocks/fern'],
            ['Large Fern', VanillaBlocks::LARGE_FERN()->asItem(), 'textures/blocks/double_plant_fern_bottom'],
            ['Dead Bush', VanillaBlocks::DEAD_BUSH()->asItem(), 'textures/blocks/deadbush'],

            ['Dandelion', VanillaBlocks::DANDELION()->asItem(), 'textures/blocks/flower_dandelion'],
            ['Poppy', VanillaBlocks::POPPY()->asItem(), 'textures/blocks/flower_rose'],
            ['Blue Orchid', VanillaBlocks::BLUE_ORCHID()->asItem(), 'textures/blocks/flower_blue_orchid'],
            ['Azure Bluet', VanillaBlocks::AZURE_BLUET()->asItem(), 'textures/blocks/flower_houstonia'],
            ['Oxeye Daisy', VanillaBlocks::OXEYE_DAISY()->asItem(), 'textures/blocks/flower_oxeye_daisy'],
            ['Allium', VanillaBlocks::ALLIUM()->asItem(), 'textures/blocks/flower_allium'],
            ['Peony', VanillaBlocks::PEONY()->asItem(), 'textures/blocks/double_plant_peony_bottom'],
            ['Lilac', VanillaBlocks::LILAC()->asItem(), 'textures/blocks/double_plant_lilac_bottom'],
            ['Rose Bush', VanillaBlocks::ROSE_BUSH()->asItem(), 'textures/blocks/double_plant_rose_bottom'],
            ['White Tulip', VanillaBlocks::WHITE_TULIP()->asItem(), 'textures/blocks/flower_tulip_white'],
            ['Pink Tulip', VanillaBlocks::PINK_TULIP()->asItem(), 'textures/blocks/flower_tulip_pink'],
            ['Red Tulip', VanillaBlocks::RED_TULIP()->asItem(), 'textures/blocks/flower_tulip_red'],
            ['Orange Tulip', VanillaBlocks::ORANGE_TULIP()->asItem(), 'textures/blocks/flower_tulip_orange'],

            ['Water Bucket', VanillaItems::WATER_BUCKET(), 'textures/items/bucket_water'],
        ];

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($items) {
            if (null === $data) {
                return;
            }

            $count = count($items);

            if ($data < $count) {
                $selected = $items[$data];
                BuyMenu::buyMenu($player, $selected[1]);
            } else {
                switch ($data - $count) {
                    case 0:
                        new SellMenu($player);

                        break;

                    case 1:
                        self::shopMenu($player);

                        break;
                }
            }
        });

        $form->setTitle('§s§h§o§p§rBuilder - Green Thumb');
        $form->setContent('(2) Purchase natural items:');

        foreach ($items as $item) {
            $form->addButton($item[0], $item[2]);
        }

        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');

        $player->sendForm($form);
    }

    private static function variety(FrostPlayer $player): void
    {
        $items = [
            ['Block Of Quartz', VanillaBlocks::QUARTZ()->asItem(), 'textures/blocks/quartz_block_side'],
            ['Quartz Stairs', VanillaBlocks::QUARTZ_STAIRS()->asItem(), 'textures/blocks/quartz_block_side'],
            ['Quartz Slab', VanillaBlocks::QUARTZ_SLAB()->asItem(), 'textures/blocks/quartz_block_side'],
            ['Chiseled Quartz Block', VanillaBlocks::CHISELED_QUARTZ()->asItem(), 'textures/blocks/quartz_chiseled'],
            ['Pillar Quartz Block', VanillaBlocks::QUARTZ_PILLAR()->asItem(), 'textures/blocks/quartz_pillar'],

            ['Nether Bricks', VanillaBlocks::NETHER_BRICKS()->asItem(), 'textures/blocks/nether_brick'],
            ['Nether Bricks Stairs', VanillaBlocks::NETHER_BRICK_STAIRS()->asItem(), 'textures/blocks/nether_brick'],
            ['Nether Brick Slab', VanillaBlocks::NETHER_BRICK_SLAB()->asItem(), 'textures/blocks/nether_brick'],
            ['Glowstone', VanillaBlocks::GLOWSTONE()->asItem(), 'textures/blocks/glowstone'],
            ['Soul Sand', VanillaBlocks::SOUL_SAND()->asItem(), 'textures/blocks/soul_sand'],
            ['Netherrack', VanillaBlocks::NETHERRACK()->asItem(), 'textures/blocks/netherrack'],

            ['Sea Lantern', VanillaBlocks::SEA_LANTERN()->asItem(), 'textures/blocks/sea_lantern'],
            ['Sponge', VanillaBlocks::SPONGE()->asItem(), 'textures/blocks/sponge'],
            ['Wet Sponge', VanillaBlocks::SPONGE()->setWet(true)->asItem(), 'textures/blocks/sponge_wet'],

            ['Glass Pane', VanillaBlocks::GLASS_PANE()->asItem(), 'textures/blocks/glass_pane_top'],
            ['Glass', VanillaBlocks::GLASS()->asItem(), 'textures/blocks/glass'],

            ['Lava Bucket', VanillaItems::LAVA_BUCKET(), 'textures/items/bucket_lava'],
        ];

        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) use ($items) {
            if (null === $data) {
                return;
            }

            $count = count($items);

            if ($data < $count) {
                $selected = $items[$data];
                BuyMenu::buyMenu($player, $selected[1]);
            } else {
                switch ($data - $count) {
                    case 0:
                        new SellMenu($player);

                        break;

                    case 1:
                        self::shopMenu($player);

                        break;
                }
            }
        });

        $form->setTitle('§s§h§o§p§rBuilder - Variety');
        $form->setContent('(2) Pick useful blocks and decorations:');

        foreach ($items as $item) {
            $form->addButton($item[0], $item[2]);
        }

        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');

        $player->sendForm($form);
    }
}
