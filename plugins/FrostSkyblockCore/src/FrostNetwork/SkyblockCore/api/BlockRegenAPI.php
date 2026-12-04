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

use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\Crops;
use pocketmine\item\StringToItemParser;
use pocketmine\math\Vector3;
use pocketmine\promise\Promise;
use pocketmine\world\format\Chunk;
use pocketmine\world\Position;
use pocketmine\world\World;
use SOFe\AwaitGenerator\Await;

class BlockRegenAPI extends BaseAPI
{
    public static array $forest = [
        BlockTypeIds::OAK_WOOD,
        BlockTypeIds::SPRUCE_WOOD,
        BlockTypeIds::JUNGLE_WOOD,
        BlockTypeIds::ACACIA_WOOD,
        BlockTypeIds::BIRCH_WOOD,
        BlockTypeIds::DARK_OAK_WOOD,
        BlockTypeIds::OAK_LOG,
        BlockTypeIds::SPRUCE_LOG,
        BlockTypeIds::JUNGLE_LOG,
        BlockTypeIds::ACACIA_LOG,
        BlockTypeIds::BIRCH_LOG,
        BlockTypeIds::DARK_OAK_LOG,
        BlockTypeIds::OAK_LEAVES,
        BlockTypeIds::SPRUCE_LEAVES,
        BlockTypeIds::JUNGLE_LEAVES,
        BlockTypeIds::ACACIA_LEAVES,
        BlockTypeIds::BIRCH_LEAVES,
        BlockTypeIds::DARK_OAK_LEAVES,
    ];

    public static array $farming = [
        BlockTypeIds::WHEAT,
        BlockTypeIds::BEETROOTS,
        BlockTypeIds::LIT_PUMPKIN,
        BlockTypeIds::PUMPKIN,
        BlockTypeIds::MELON_STEM,
        BlockTypeIds::MELON,
        BlockTypeIds::CARROTS,
        BlockTypeIds::POTATOES,
        BlockTypeIds::SUGARCANE,
    ];

    public static array $mineBlocks = [
        BlockTypeIds::STONE,
        BlockTypeIds::DIAMOND_ORE,
        BlockTypeIds::GOLD_ORE,
        BlockTypeIds::REDSTONE_ORE,
        BlockTypeIds::IRON_ORE,
        BlockTypeIds::COAL_ORE,
        BlockTypeIds::EMERALD_ORE,
        BlockTypeIds::OBSIDIAN,
        BlockTypeIds::COBBLESTONE,
        BlockTypeIds::LAPIS_LAZULI_ORE,
    ];
    private static array $blockStates = [];
    private static int $blockIterator = 0;

    public static function init(): void
    {
        $file = self::getDataFolder().'data.json';
        if (is_file($file)) {
            $contents = file_get_contents($file);
            if (!is_string($contents)) {
                return;
            }

            foreach (json_decode($contents, true) as $blockData) {
                $x = $blockData['x'];
                $y = $blockData['y'];
                $z = $blockData['z'];
                $world = self::getServer()->getWorldManager()->getWorldByName($blockData['world']);
                $name = $blockData['name'];

                if ($world instanceof World && $world->requestChunkPopulation($x >> Chunk::COORD_BIT_SIZE, $z >> Chunk::COORD_BIT_SIZE, null) instanceof Promise) {
                    $block = StringToItemParser::getInstance()->parse($name)->getBlock();
                    $world->setBlock(new Position($x, $y, $z, $world), $block, false);
                    $crop = $world->getBlock(new Position($x, $y, $z, $world));
                    $position = new Position($x, $y, $z, $world);

                    if ($crop instanceof Crops) {
                        Await::f2c(function () use ($crop, $world, $position) {
                            yield from self::getStd()->sleep(10);
                            $newBlock = clone $crop;
                            $newBlock->setAge($crop::MAX_AGE);
                            $world->setBlock($position, $newBlock, true);
                        });
                    }
                }
            }
            @unlink($file);
        }
    }

    public static function close(): void
    {
        file_put_contents(self::getSource()->getDataFolder().'data.json', json_encode(self::$blockStates));
    }

    public static function mineBlockRespawn(Block $block, $pos): void
    {
        $world = $pos->getWorld();
        $x = $pos->x;
        $y = $pos->y;
        $z = $pos->z;

        $i = self::$blockIterator++;

        self::$blockStates[$i] = [
            'x' => $x,
            'y' => $y,
            'z' => $z,
            'world' => $world->getFolderName(),
            'name' => $block->getName(),
        ];

        Await::f2c(function () use ($world, $x, $y, $z, $block, $i, $pos) {
            yield from self::getStd()->sleep(20 * 30);
            $world->setBlock(new Vector3($x, $y, $z), $block);
            Utils::playSoundNearby($pos, $world, 'random.pop', 0.750, 0.30);
            if (isset(self::$blockStates[$i])) {
                unset(self::$blockStates[$i]);
            }
        });
    }
}
