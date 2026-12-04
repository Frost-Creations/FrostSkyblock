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

use pocketmine\block\Block;
use pocketmine\block\Fire;
use pocketmine\block\Sponge;
use pocketmine\block\VanillaBlocks;
use pocketmine\block\Water;
use pocketmine\data\bedrock\BiomeIds;
use pocketmine\world\sound\FireExtinguishSound;
use pocketmine\world\sound\FizzSound;

class SpongeAPI extends BaseAPI
{
    public const DRY_BIOMES = [
        BiomeIds::DESERT,
        BiomeIds::DESERT_HILLS,
        BiomeIds::DESERT_MUTATED,
        BiomeIds::HELL, // should a hell biome be added ??
        BiomeIds::SAVANNA,
        BiomeIds::SAVANNA_MUTATED,
        BiomeIds::SAVANNA_PLATEAU,
        BiomeIds::SAVANNA_PLATEAU_MUTATED,
    ]; // TODO: more dry biomes ??

    public static function findAndAbsorbWaterNearby(Block $targetBlock): void
    {
        foreach (self::getNearBlocks($targetBlock) as $sponge) {
            if ($sponge instanceof Sponge && !$sponge->isWet()) {
                $spongeBlockPosition = $sponge->getPosition();
                self::absorbWater($sponge, $spongeBlockPosition->getX(), $spongeBlockPosition->getY(), $spongeBlockPosition->getZ());

                break;
            }
        }
    }

    public static function getNearBlocks(Block $block): array
    {
        $blocks = [];
        $blockPosition = $block->getPosition();
        $world = $blockPosition->getWorld();
        $directions = [
            $blockPosition->down(),
            $blockPosition->up(),
            $blockPosition->west(),
            $blockPosition->east(),
            $blockPosition->north(),
            $blockPosition->south(),
        ];
        foreach ($directions as $direction) {
            $blocks[] = $world->getBlock($direction);
        }

        return $blocks;
    }

    public static function absorbWater(Block $sponge, float|int $spongeX, float|int $spongeY, float|int $spongeZ): void
    {
        /** @var SpongeBlock $sponge */
        $absorbedWaterCount = 0;
        $spongeBlockPosition = $sponge->getPosition();
        for ($x = $spongeX - 7; $x <= $spongeX + 7; ++$x) {
            for ($y = $spongeY - 7; $y <= $spongeY + 7; ++$y) {
                for ($z = $spongeZ - 7; $z <= $spongeZ + 7; ++$z) {
                    $targetBlock = $spongeBlockPosition->getWorld()->getBlockAt($x, $y, $z);
                    if ($targetBlock instanceof Water
                    && (abs($x - $spongeX) + abs($y - $spongeY) + abs($z - $spongeZ)) <= 7) {
                        $sponge->getPosition()->getWorld()->setBlockAt($x, $y, $z, VanillaBlocks::AIR());
                        ++$absorbedWaterCount;
                        if ($absorbedWaterCount >= 65) {
                            break 3;
                        }
                    }
                }
            }
        }
        if ($absorbedWaterCount > 0) {
            $sponge->setWet(true);
        }
        $spongeBlockPosition->getWorld()->setBlockAt($spongeBlockPosition->getX(), $spongeBlockPosition->getY(), $spongeBlockPosition->getZ(), $sponge);
    }

    public static function drySponge(Sponge $sponge): void
    {
        if (!$sponge->isWet()) {
            return;
        }

        $pos = $sponge->getPosition();
        $world = $pos->getWorld();

        $world->setBlock($pos, VanillaBlocks::SPONGE());
        $world->addSound($pos, new FizzSound());
    }

    public static function absorbFire(Sponge $sponge, int $radius = 6): void
    {
        $pos = $sponge->getPosition();
        $world = $pos->getWorld();

        for ($x = -$radius; $x <= $radius; ++$x) {
            for ($y = -$radius; $y <= $radius; ++$y) {
                for ($z = -$radius; $z <= $radius; ++$z) {
                    $b = $world->getBlockAt(
                        $pos->getX() + $x,
                        $pos->getY() + $y,
                        $pos->getZ() + $z
                    );

                    if ($b instanceof Fire) {
                        $world->setBlock($b->getPosition(), VanillaBlocks::AIR());
                    }
                }
            }
        }
        $world->addSound($pos, new FireExtinguishSound());
    }
}
