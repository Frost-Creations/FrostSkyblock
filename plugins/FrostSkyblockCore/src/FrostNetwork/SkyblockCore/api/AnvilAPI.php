<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\skyblockitems\enchantedBook;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\enchantment\AvailableEnchantmentRegistry;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;

class AnvilAPI extends BaseAPI
{
    public static function getAnvilResult(Item $itemA, Item $itemB, ?FrostPlayer $player = null): ?array
    {
        if (!$itemA->hasEnchantments() && !$itemB->hasEnchantments()) {
            return ['item' => VanillaBlocks::AIR()->asItem(), 'cost' => 0];
        }

        $resultData = ($itemA instanceof enchantedBook && !$itemB instanceof enchantedBook)
            ? self::mergeEnchantments($itemB, $itemA, $player)
            : self::mergeEnchantments($itemA, $itemB, $player);

        return $resultData ?? ['item' => VanillaBlocks::AIR()->asItem(), 'cost' => 0];
    }

    private static function mergeEnchantments(Item $base, Item $source, ?FrostPlayer $player = null): ?array
    {
        $registry = AvailableEnchantmentRegistry::getInstance();

        if (!$source instanceof enchantedBook) {
            if ($base->getTypeId() !== $source->getTypeId()) {
                return null;
            }
        }

        $newItem = clone $base;
        $newItem->removeEnchantments();

        $combined = [];
        $changed = false;

        foreach ($base->getEnchantments() as $enc) {
            $type = $enc->getType();
            if ($type instanceof FrostEnchantment) {
                $combined[$type->getId()] = new EnchantmentInstance($type, $enc->getLevel());
            }
        }

        foreach ($source->getEnchantments() as $enc) {
            $type = $enc->getType();
            if (!$type instanceof FrostEnchantment) {
                continue;
            }
            if (!$registry->isAvailableForItem($type, $base)) {
                continue;
            }

            $lvlB = $enc->getLevel();
            $baseEnc = $combined[$type->getId()] ?? null;

            if (null !== $baseEnc) {
                $lvlA = $baseEnc->getLevel();

                if ($lvlB !== $lvlA) {
                    continue;
                }

                $newLvl = ($lvlA === $lvlB) ? $lvlA + 1 : max($lvlA, $lvlB);

                $maxLevel = $type->getMaxLevel();
                if ($newLvl > $maxLevel) {
                    return null;
                }

                if ($newLvl !== $lvlA) {
                    $combined[$type->getId()] = new EnchantmentInstance($type, $newLvl);
                    $changed = true;
                }

                $old = $lvlA;
            } else {
                $combined[$type->getId()] = new EnchantmentInstance($type, $lvlB);
                $changed = true;
                $old = 0;
            }
        }

        if (!$changed) {
            return null;
        }

        $finalItem = clone $newItem;
        $totalCost = 0;

        foreach ($combined as $enc) {
            $finalItem->addEnchantment($enc);
        }

        foreach ($combined as $enc) {
            /** @var FrostEnchantment $type */
            $type = $enc->getType();
            $type->updateItem($finalItem, $enc->getLevel(), $old);

            $totalCost += self::calculateCost($type, $enc->getLevel(), $player);
        }

        return [
            'item' => $finalItem,
            'cost' => max(1, $totalCost),
        ];
    }

    private static function calculateCost(FrostEnchantment $enc, int $level, ?FrostPlayer $player = null): int
    {
        $baseCost = $enc->getCostPerLevel() * $level;

        if ($player !== null) {
            $session = $player->getSession();
            $enchantName = strtolower($enc->getName());

            $hasDiscount = match (true) {
                str_contains($enchantName, 'protect') && $session->getCollectionLevel('Iron Ingot') >= 3 => true,
                str_contains($enchantName, 'effic') && $session->getCollectionLevel('Redstone Dust') >= 3 => true,
                str_contains($enchantName, 'smelt') && $session->getCollectionLevel('Coal') >= 2 => true,
                str_contains($enchantName, 'loot') && $session->getCollectionLevel('Gold Ingot') >= 3 => true,
                str_contains($enchantName, 'scaveng') && $session->getCollectionLevel('Gold Ingot') >= 7 => true,
                str_contains($enchantName, 'fortun') && $session->getCollectionLevel('Gold Ingot') >= 9 => true,
                str_contains($enchantName, 'execut') && $session->getCollectionLevel('Diamond') >= 2 => true,
                str_contains($enchantName, 'critic') && $session->getCollectionLevel('Diamond') >= 5 => true,
                default => false,
            };

            if ($hasDiscount) {
                $baseCost = (int) ($baseCost * 0.75); // 25% discount (-25%)
            }
        }

        return $baseCost;
    }
}
