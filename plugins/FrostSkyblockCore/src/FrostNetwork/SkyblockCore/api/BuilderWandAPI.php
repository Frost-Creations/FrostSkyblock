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

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\item\Item;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\world\particle\FlameParticle;
use pocketmine\world\sound\BlockPlaceSound;
use pocketmine\world\World;

class BuilderWandAPI extends BaseAPI
{
    private const WAND_RANGE = 10;
    private const MAX_UNDO_HISTORY = 3;
    private static array $lastActions = [];

    public static function calculateTargetPosition(Vector3 $startPos, string $primaryAxis, int $i, int $j): Vector3
    {
        return match ($primaryAxis) {
            'x' => $startPos->add($i, 0, $j),
            'y' => $startPos->add($i, $j, 0),
            'z' => $startPos->add(0, $i, $j),
            default => $startPos
        };
    }

    public static function calculateBlockPositions(FrostPlayer $player, Block $block, array $coords): array
    {
        [$primaryAxis, $sec, $direction] = $coords;
        $world = $player->getWorld();
        $startPos = $block->getPosition()->asVector3();
        $blocksToPlace = [];

        for ($i = -self::WAND_RANGE; $i <= self::WAND_RANGE; ++$i) {
            for ($j = -self::WAND_RANGE; $j <= self::WAND_RANGE; ++$j) {
                $targetPos = self::calculateTargetPosition($startPos, $primaryAxis, $i, $j);

                if (self::canPlaceBlock($world, $targetPos, $block, $direction)) {
                    $blocksToPlace[] = $targetPos->add(...$direction);
                }
            }
        }

        return $blocksToPlace;
    }

    public static function getFaceCoordinates(int $face): ?array
    {
        return match ($face) {
            Facing::UP => ['x', 'z', [0, 1, 0]],
            Facing::DOWN => ['x', 'z', [0, -1, 0]],
            Facing::NORTH => ['x', 'y', [0, 0, -1]],
            Facing::SOUTH => ['x', 'y', [0, 0, 1]],
            Facing::WEST => ['z', 'y', [-1, 0, 0]],
            Facing::EAST => ['z', 'y', [1, 0, 0]],
            default => null
        };
    }

    public static function handleWandBuild(FrostPlayer $player, Block $block, int $face): void
    {
        $inventoryContents = self::getInventoryContents($player);
        $usePlayerInventory = empty($inventoryContents);

        if ($usePlayerInventory) {
            $player->sendMessage('§eWand inventory is empty, using your regular inventory instead.');
            $inventoryContents = $player->getInventory()->getContents();
        }

        $coords = self::getFaceCoordinates($face);
        if (null === $coords) {
            $player->sendMessage('§cInvalid placement direction.');

            return;
        }

        $blocksToPlace = self::calculateBlockPositions($player, $block, $coords);

        if (!self::validateBlockCount($player, $inventoryContents, $block->asItem(), count($blocksToPlace))) {
            return;
        }

        self::placeBlocksAsync($blocksToPlace, $block, $player->getWorld(), $inventoryContents, $block->asItem(), $player, $usePlayerInventory);
    }

    public static function undoLastAction(FrostPlayer $player): void
    {
        $playerName = $player->getName();

        if (empty(self::$lastActions[$playerName])) {
            $player->sendMessage('§cNo action to undo.');

            return;
        }

        $lastAction = array_pop(self::$lastActions[$playerName]);

        $world = $player->getWorld();
        foreach ($lastAction as $action) {
            $world->setBlock($action['position'], $action['block']);
        }

        $player->sendMessage('§aUndo successful. Reverted §b'.count($lastAction).' §ablocks.');
    }

    public static function countAvailableBlocks(array $inventoryContents, Item $sourceItem): int
    {
        return array_reduce(
            $inventoryContents,
            function ($carry, $item) use ($sourceItem) {
                if (null === $item) {
                    return $carry;
                }

                return $carry + ($item->getStateId() === $sourceItem->getStateId() ? $item->getCount() : 0);
            },
            0
        );
    }

    public static function containsBlock(array $inventoryContents, Item $sourceItem): bool
    {
        foreach ($inventoryContents as $item) {
            if (null === $item) {
                continue;
            }
            if ($item->getStateId() === $sourceItem->getStateId() && $item->getCount() > 0) {
                return true;
            }
        }

        return false;
    }

    public static function removeBlock(array &$inventoryContents, Item $sourceItem): void
    {
        foreach ($inventoryContents as &$item) {
            if (null === $item) {
                continue;
            }
            if ($item->getStateId() === $sourceItem->getStateId()) {
                $item->setCount($item->getCount() - 1);
                if ($item->getCount() <= 0) {
                    unset($item);
                }

                break;
            }
        }
    }

    public static function canPlaceBlock(World $world, Vector3 $pos, Block $sourceBlock, array $direction): bool
    {
        $targetPos = $pos->add(...$direction);
        $currentBlock = $world->getBlock($pos);
        $targetBlock = $world->getBlock($targetPos);

        return $currentBlock->getName() === $sourceBlock->getName()
            && BlockTypeIds::AIR === $targetBlock->getTypeId();
    }

    public static function placeBlocks(Vector3 $placePos, Block $block, World $world): bool
    {
        try {
            $world->setBlock($placePos, $block);
            $world->addParticle($placePos, new FlameParticle());
            $world->addSound($placePos, new BlockPlaceSound($block));

            return true;
        } catch (\Exception $e) {
            throw new \Exception('Error placing block: '.$e->getMessage());
        }
    }

    private static function getInventoryContents(FrostPlayer $player): array
    {
        return $player->getSession()->getWandInv();
    }

    private static function validateBlockCount(FrostPlayer $player, array $inventoryContents, Item $sourceItem, int $requiredCount): bool
    {
        $availableCount = self::countAvailableBlocks($inventoryContents, $sourceItem);

        if ($availableCount < $requiredCount) {
            $player->sendMessage("§cYou don't have enough blocks. Required: §b{$requiredCount}, Available: §b{$availableCount}");

            return false;
        }

        return true;
    }

    private static function placeBlocksAsync(array $positions, Block $block, World $world, array &$inventoryContents, Item $sourceItem, FrostPlayer $player, bool $usePlayerInventory): void
    {
        $placedCount = 0;
        $playerName = $player->getName();

        if (!isset(self::$lastActions[$playerName])) {
            self::$lastActions[$playerName] = [];
        }

        if (count(self::$lastActions[$playerName]) >= self::MAX_UNDO_HISTORY) {
            array_shift(self::$lastActions[$playerName]);
        }

        $currentAction = [];

        foreach ($positions as $placePos) {
            if (!self::containsBlock($inventoryContents, $sourceItem)) {
                break;
            }

            try {
                $originalBlock = $world->getBlock($placePos);
                $result = self::placeBlocks($placePos, $block, $world);
                if ($result) {
                    if ($usePlayerInventory) {
                        $player->getInventory()->removeItem($sourceItem);
                    } else {
                        self::removeBlock($inventoryContents, $sourceItem);
                    }
                    ++$placedCount;

                    $currentAction[] = [
                        'position' => $placePos,
                        'block' => $originalBlock,
                    ];
                }
            } catch (\Throwable $e) {
                $player->sendMessage('§cError placing block: '.$e->getMessage());
            }
        }

        if ($placedCount > 0) {
            $player->sendMessage("§aPlaced §b{$placedCount} §ablocks successfully.");
            self::$lastActions[$playerName][] = $currentAction;
            if (!$usePlayerInventory) {
                $player->getSession()->setWandInvFromArray($inventoryContents);
            }
        }
    }
}
