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

namespace FrostNetwork\SkyblockCore\api\bazaar;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\Server;

class BazaarAPI extends BaseAPI
{
    public static function bazaar($inv, string $type): void
    {
        for ($i = 1; $i <= 18; ++$i) {
            $slot = match (true) {
                $i <= 6 => $i + 10,
                $i <= 12 => $i + 13,
                $i <= 18 => $i + 16,
            };
            $inv->setItem($slot, VanillaItems::AIR());
        }

        $inv->setItem(48, VanillaBlocks::GLASS_PANE()->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(51, VanillaBlocks::GLASS_PANE()->asItem()->setCustomName('§r §7 §r'));

        if ('Mining' === $type) {
            self::setMiningItems($inv);
        } elseif (str_starts_with($type, 'Enchanted')) {
            self::setEnchantedItems($inv, $type);
        } elseif ('Farming' === $type) {
            self::setFarmingItems($inv);
        } elseif ('Lumberjack' === $type) {
            self::setLumberjackItems($inv);
        } elseif ('Blocks-1' === $type) {
            self::setBlocksPage1($inv);
        } elseif ('Blocks-2' === $type) {
            self::setBlocksPage2($inv);
        } elseif ('Custom-Items' === $type) {
            // TODO
        }
    }

    public static function getOffers(): array
    {
        $redis = self::getDatabase()->getRedis();

        return $redis->smembers('bazaar:offers') ?: [];
    }

    public static function getOrders(): array
    {
        $redis = self::getDatabase()->getRedis();

        return $redis->smembers('bazaar:orders') ?: [];
    }

    public static function getOrderData(string $orderId): ?array
    {
        $redis = self::getDatabase()->getRedis();
        $data = $redis->hgetall("bazaar:order:{$orderId}");

        return empty($data) ? null : $data;
    }

    public static function getOfferData(string $offerId): ?array
    {
        $redis = self::getDatabase()->getRedis();
        $data = $redis->hgetall("bazaar:offer:{$offerId}");

        return empty($data) ? null : $data;
    }

    public static function getCheapestOffer(Item $item, FrostPlayer $player): int
    {
        $playerName = $player->getName();
        $cheapest = PHP_INT_MAX;
        $redis = self::getDatabase()->getRedis();

        foreach (self::getOffers() as $offerId) {
            $data = $redis->hgetall("bazaar:offer:{$offerId}");
            if (empty($data)) {
                continue;
            }

            $itemData = Utils::decodeSingleItemFromB64($data['item']);
            $seller = $data['seller'];
            $available = $itemData->getCount() - $data['sold'];

            if ($item->equals($itemData) && $seller !== $playerName && $available > 0) {
                $price = (int) $data['price'];
                if ($price < $cheapest) {
                    $cheapest = $price;
                }
            }
        }

        return PHP_INT_MAX === $cheapest ? 0 : $cheapest;
    }

    public static function getExpensiveOrder(Item $item, FrostPlayer $player): int
    {
        $playerName = $player->getName();
        $mostExpensive = 0;
        $redis = self::getDatabase()->getRedis();

        foreach (self::getOrders() as $orderId) {
            $data = $redis->hgetall("bazaar:order:{$orderId}");
            if (empty($data)) {
                continue;
            }

            $customer = $data['customer'];
            $itemData = Utils::decodeSingleItemFromB64($data['item']);
            $needed = $itemData->getCount() - $data['bought'];

            if ($itemData->equals($item) && $customer !== $playerName && $needed > 0) {
                $price = (int) $data['price'];
                if ($price > $mostExpensive) {
                    $mostExpensive = $price;
                }
            }
        }

        return $mostExpensive;
    }

    public static function getOffersRanking(Item $item): ?string
    {
        $stats = [];
        $redis = self::getDatabase()->getRedis();

        foreach (self::getOffers() as $offerId) {
            $data = $redis->hgetall("bazaar:offer:{$offerId}");
            if (empty($data)) {
                continue;
            }

            $itemData = Utils::decodeSingleItemFromB64($data['item']);
            if ($item->equals($itemData)) {
                $key = self::randomString(50, $stats);
                $stats[$key] = [
                    'Price' => (int) $data['price'],
                    'Count' => $itemData->getCount() - $data['sold'],
                ];
            }
        }

        if (empty($stats)) {
            return null;
        }

        asort($stats);

        return self::formatRankings($stats, 'offer');
    }

    public static function getOrdersRanking(Item $item): ?string
    {
        $stats = [];
        $redis = self::getDatabase()->getRedis();

        foreach (self::getOrders() as $orderId) {
            $data = $redis->hgetall("bazaar:order:{$orderId}");
            if (empty($data)) {
                continue;
            }

            $itemData = Utils::decodeSingleItemFromB64($data['item']);
            $needed = $itemData->getCount() - $data['bought'];

            if ($item->equals($itemData) && $needed > 0) {
                $key = self::randomString(50, $stats);
                $stats[$key] = [
                    'Price' => (int) $data['price'],
                    'Count' => $needed,
                ];
            }
        }

        if (empty($stats)) {
            return null;
        }

        arsort($stats);

        return self::formatRankings($stats, 'order');
    }

    public static function createOrder(FrostPlayer $customer, Item $item, int $price): void
    {
        $redis = self::getDatabase()->getRedis();
        $id = self::randomString(50);
        $key = "bazaar:order:{$id}";

        $redis->hset($key, 'customer', $customer->getName());
        $redis->hset($key, 'customerProfileID', $customer->getCurrentProfileID());
        $redis->hset($key, 'customerID', $customer->getUniqueId()->toString());
        $redis->hset($key, 'price', $price);
        $redis->hset($key, 'item', Utils::encodeSingleItemToB64($item));
        $redis->hset($key, 'bought', 0);

        $redis->sadd('bazaar:orders', $id);
        self::updateBazaar();
    }

    public static function createOffer(FrostPlayer $seller, Item $item, int $price): void
    {
        $redis = self::getDatabase()->getRedis();
        $id = self::randomString(50);
        $key = "bazaar:offer:{$id}";

        $redis->hset($key, 'seller', $seller->getName());
        $redis->hset($key, 'sellerProfileID', $seller->getCurrentProfileID());
        $redis->hset($key, 'sellerID', $seller->getUniqueId()->toString());
        $redis->hset($key, 'price', $price);
        $redis->hset($key, 'item', Utils::encodeSingleItemToB64($item));
        $redis->hset($key, 'sold', 0);

        $redis->sadd('bazaar:offers', $id);
        self::updateBazaar();
    }

    public static function updateBazaar(): void
    {
        $redis = self::getDatabase()->getRedis();

        foreach (self::getOrders() as $orderId) {
            $orderData = $redis->hgetall("bazaar:order:{$orderId}");
            if (empty($orderData)) {
                continue;
            }

            $orderPrice = (int) $orderData['price'];
            $customer = $orderData['customer'];
            $customerProfileID = $orderData['customerProfileID'];
            $customerID = $orderData['customerID'];
            $itemData = Utils::decodeSingleItemFromB64($orderData['item']);
            $needed = $itemData->getCount() - $orderData['bought'];

            if ($needed <= 0) {
                continue;
            }

            foreach (self::getOffers() as $offerId) {
                $offerData = $redis->hgetall("bazaar:offer:{$offerId}");
                if (empty($offerData)) {
                    continue;
                }

                $offerItem = Utils::decodeSingleItemFromB64($offerData['item']);
                if (!$itemData->equals($offerItem)) {
                    continue;
                }

                $offerPrice = (int) $offerData['price'];
                $seller = $offerData['seller'];
                $sellerProfileID = $offerData['sellerProfileID'];
                $sellerID = $offerData['sellerID'];

                if ($orderPrice !== $offerPrice || $customerProfileID === $sellerProfileID || $customerID === $sellerID) {
                    continue;
                }

                $available = $offerItem->getCount() - $offerData['sold'];
                if ($available <= 0) {
                    continue;
                }

                $quantity = min($needed, $available);

                $newBought = $orderData['bought'] + $quantity;
                $redis->hset("bazaar:order:{$orderId}", 'bought', $newBought);

                $newSold = $offerData['sold'] + $quantity;
                $redis->hset("bazaar:offer:{$offerId}", 'sold', $newSold);

                $customerPlayer = Server::getInstance()->getPlayerExact($customer);
                if ($customerPlayer instanceof FrostPlayer) {
                    $customerPlayer->sendMessage(str_replace('{ITEM}', $offerItem->getName(), LanguageAPI::translate($customerPlayer, 'bazaar.order_filled')));
                    $customerPlayer->sendMessage(LanguageAPI::translate($customerPlayer, 'bazaar.collect_via_manage'));
                }

                $sellerPlayer = Server::getInstance()->getPlayerExact($seller);
                if ($sellerPlayer instanceof FrostPlayer) {
                    $sellerPlayer->sendMessage(str_replace('{ITEM}', $itemData->getName(), LanguageAPI::translate($sellerPlayer, 'bazaar.offer_sold')));
                    EconomyAPI::addMoney($sellerPlayer, $offerPrice * $quantity, 'Bazaar Sale');
                } else {
                    EconomyAPI::addOfflineMoney($sellerProfileID, $sellerID, $offerPrice * $quantity);
                }

                if ($newSold >= $offerItem->getCount()) {
                    $redis->srem('bazaar:offers', $offerId);
                    $redis->del("bazaar:offer:{$offerId}");
                }

                break;
            }
        }
    }

    public static function hasItem(Item $item, $inv, bool $nameCheck = false): bool
    {
        $count = 0;
        foreach (array_reverse($inv->getContents(), true) as $invItem) {
            if ($invItem->getTypeId() === $item->getTypeId()) {
                if (!$nameCheck || $item->getName() === $invItem->getName()) {
                    $count += $invItem->getCount();
                }
            }
        }

        return $count >= $item->getCount();
    }

    public static function removeItem($sender, Item $item): void
    {
        foreach ($sender->getInventory()->getContents() as $slot => $invItem) {
            if ($item->getName() === $invItem->getName()) {
                $invItem->setCount($invItem->getCount() - $item->getCount());
                $sender->getInventory()->setItem($slot, $invItem);

                break;
            }
        }
    }

    public static function getOrderCount(FrostPlayer $player): int
    {
        $redis = self::getDatabase()->getRedis();
        $count = 0;
        foreach (self::getOrders() as $orderId) {
            $data = $redis->hgetall("bazaar:order:{$orderId}");
            if (!empty($data) && $data['customerID'] === $player->getUniqueId()->toString()) {
                ++$count;
            }
        }

        return $count;
    }

    public static function getOfferCount(FrostPlayer $player): int
    {
        $redis = self::getDatabase()->getRedis();
        $count = 0;
        foreach (self::getOffers() as $offerId) {
            $data = $redis->hgetall("bazaar:offer:{$offerId}");
            if (!empty($data) && $data['sellerID'] === $player->getUniqueId()->toString()) {
                ++$count;
            }
        }

        return $count;
    }

    public static function randomString(int $length = 40, $existing = '', string $extension = 'yml'): string
    {
        $chars = array_merge(range(0, 9), range('a', 'z'));
        $key = '';
        for ($i = 0; $i < $length; ++$i) {
            $key .= $chars[array_rand($chars)];
        }

        if (is_array($existing)) {
            if (!array_key_exists($key, $existing)) {
                return $key;
            }

            return self::randomString($length, $existing, $extension);
        }

        if ('' === $existing || !file_exists($existing."/{$key}.{$extension}")) {
            return $key;
        }

        return self::randomString($length, $existing, $extension);
    }

    private static function setMiningItems($inv): void
    {
        $items = [
            11 => VanillaItems::STONE_PICKAXE(),
            12 => VanillaItems::IRON_PICKAXE(),
            13 => VanillaItems::GOLDEN_PICKAXE(),
            14 => VanillaItems::DIAMOND_PICKAXE(),
            20 => VanillaItems::COAL(),
            21 => VanillaItems::IRON_INGOT(),
            22 => VanillaItems::GOLD_INGOT(),
            23 => VanillaItems::REDSTONE_DUST(),
            24 => VanillaItems::DIAMOND(),
            25 => VanillaItems::EMERALD(),
        ];

        foreach ($items as $slot => $item) {
            $inv->setItem($slot, $item->setLore([Utils::getRarity($item).' '.Utils::itemTag($item)]));
        }
    }

    private static function setEnchantedItems($inv, string $type): void
    {
        $baseItemsMap = [
            'cobblestone' => VanillaBlocks::COBBLESTONE()->asItem(),
            'obsidian' => VanillaBlocks::OBSIDIAN()->asItem(),
            'coal' => VanillaItems::COAL(),
            'emerald' => VanillaItems::EMERALD(),
            'gold ingot' => VanillaItems::GOLD_INGOT(),
            'lapis lazuli' => VanillaItems::LAPIS_LAZULI(),
            'iron ingot' => VanillaItems::IRON_INGOT(),
            'diamond' => VanillaItems::DIAMOND(),
            'redstone' => VanillaItems::REDSTONE_DUST(),
            'hay bale' => VanillaBlocks::HAY_BALE()->asItem(),
            'carrot' => VanillaItems::CARROT(),
            'potato' => VanillaItems::POTATO(),
            'pumpkin' => VanillaBlocks::PUMPKIN()->asItem(),
            'melon slice' => VanillaItems::MELON(),
            'melon' => VanillaBlocks::MELON()->asItem(),
            'sugar' => VanillaItems::SUGAR(),
            'sugarcane' => VanillaBlocks::SUGARCANE()->asItem(),
            'gold block' => VanillaBlocks::GOLD()->asItem(),
            'emerald block' => VanillaBlocks::EMERALD()->asItem(),
            'diamond block' => VanillaBlocks::DIAMOND()->asItem(),
            'iron block' => VanillaBlocks::IRON()->asItem(),
            'coal block' => VanillaBlocks::COAL()->asItem(),
            'lapis block' => VanillaBlocks::LAPIS_LAZULI()->asItem(),
            'golden carrot' => VanillaItems::GOLDEN_CARROT(),
            'redstone block' => VanillaBlocks::REDSTONE()->asItem(),
            'clay' => VanillaBlocks::CLAY()->asItem(),
            'flint' => VanillaItems::FLINT(),
            'oak log' => VanillaBlocks::OAK_LOG()->asItem(),
            'birch log' => VanillaBlocks::BIRCH_LOG()->asItem(),
            'acacia log' => VanillaBlocks::ACACIA_LOG()->asItem(),
            'jungle log' => VanillaBlocks::JUNGLE_LOG()->asItem(),
            'spruce log' => VanillaBlocks::SPRUCE_LOG()->asItem(),
            'dark oak log' => VanillaBlocks::DARK_OAK_LOG()->asItem(),
            'raw fish' => VanillaItems::RAW_FISH(),
            'cooked fish' => VanillaItems::COOKED_FISH(),
            'raw chicken' => VanillaItems::RAW_CHICKEN(),
            'gunpowder' => VanillaItems::GUNPOWDER(),
            'raw beef' => VanillaItems::RAW_BEEF(),
            'leather' => VanillaItems::LEATHER(),
            'raw porkchop' => VanillaItems::RAW_PORKCHOP(),
            'cooked porkchop' => VanillaItems::COOKED_PORKCHOP(),
            'raw mutton' => VanillaItems::RAW_MUTTON(),
            'cooked mutton' => VanillaItems::COOKED_MUTTON(),
            'bone' => VanillaItems::BONE(),
            'string' => VanillaItems::STRING(),
            'spider eye' => VanillaItems::SPIDER_EYE(),
            'fermented spider eye' => VanillaItems::FERMENTED_SPIDER_EYE(),
            'rotten flesh' => VanillaItems::ROTTEN_FLESH(),
            'slimeball' => VanillaItems::SLIMEBALL(),
            'slime block' => VanillaBlocks::SLIME()->asItem(),
        ];

        $itemsPerPage = 10;
        $page = str_starts_with($type, 'Enchanted-') ? (int) substr($type, strlen('Enchanted-')) : 1;

        $allKeys = array_keys(EnchantedItem::$itemsName);
        $totalItems = count($allKeys);
        $totalPages = (int) ceil($totalItems / $itemsPerPage);

        $slots = [11, 12, 13, 14, 15, 16, 20, 21, 22, 23];

        foreach ($slots as $slot) {
            $inv->setItem($slot, VanillaItems::AIR());
        }

        $startIndex = ($page - 1) * $itemsPerPage;
        $pageItems = array_slice($allKeys, $startIndex, $itemsPerPage);

        foreach ($pageItems as $index => $key) {
            if (!isset($baseItemsMap[$key])) {
                continue;
            }
            $baseItem = $baseItemsMap[$key];
            $enchantedItem = EnchantedItem::get($baseItem);
            $slot = $slots[$index] ?? null;
            if (null !== $slot) {
                $inv->setItem($slot, $enchantedItem);
            }
        }

        if ($page > 1) {
            $prevPageItem = VanillaBlocks::GLASS_PANE()->asItem()->setCustomName('§r §ePrevious Page §r');
            $prevPageItem->getNamedTag()->setString('PreviousPage', 'Enchanted-'.($page - 1));
            $inv->setItem(48, $prevPageItem);
        } else {
            $inv->setItem(48, VanillaItems::AIR());
        }

        if ($page < $totalPages) {
            $nextPageItem = VanillaBlocks::GLASS_PANE()->asItem()->setCustomName('§r §aNext Page §r');
            $nextPageItem->getNamedTag()->setString('NextPage', 'Enchanted-'.($page + 1));
            $inv->setItem(51, $nextPageItem);
        } else {
            $inv->setItem(51, VanillaItems::AIR());
        }
    }

    private static function setFarmingItems($inv): void
    {
        $items = [
            11 => VanillaItems::STONE_HOE()->setLore([Utils::getRarity(VanillaItems::WOODEN_HOE()).' '.Utils::itemTag(VanillaItems::WOODEN_HOE())]),
            12 => VanillaItems::IRON_HOE()->setLore([Utils::getRarity(VanillaItems::STONE_HOE()).' '.Utils::itemTag(VanillaItems::STONE_HOE())]),
            13 => VanillaItems::GOLDEN_HOE()->setLore([Utils::getRarity(VanillaItems::IRON_HOE()).' '.Utils::itemTag(VanillaItems::IRON_HOE())]),
            14 => VanillaItems::DIAMOND_HOE()->setLore([Utils::getRarity(VanillaItems::DIAMOND_HOE()).' '.Utils::itemTag(VanillaItems::DIAMOND_HOE())]),
            20 => VanillaItems::WHEAT_SEEDS()->setLore([Utils::getRarity(VanillaItems::WHEAT()).' '.Utils::itemTag(VanillaItems::WHEAT())]),
            21 => VanillaItems::PUMPKIN_SEEDS()->setLore([Utils::getRarity(VanillaItems::PUMPKIN_SEEDS()).' '.Utils::itemTag(VanillaItems::PUMPKIN_SEEDS())]),
            22 => VanillaItems::MELON_SEEDS()->setLore([Utils::getRarity(VanillaItems::MELON_SEEDS()).' '.Utils::itemTag(VanillaItems::MELON_SEEDS())]),
            23 => VanillaItems::WHEAT_SEEDS()->setLore([Utils::getRarity(VanillaItems::WHEAT_SEEDS()).' '.Utils::itemTag(VanillaItems::WHEAT_SEEDS())]),
            24 => VanillaItems::BEETROOT_SEEDS()->setLore([Utils::getRarity(VanillaItems::BEETROOT_SEEDS()).' '.Utils::itemTag(VanillaItems::BEETROOT_SEEDS())]),
            29 => VanillaBlocks::PUMPKIN()->asItem()->setLore([Utils::getRarity(VanillaBlocks::CAKE()->asItem()).' '.Utils::itemTag(VanillaBlocks::CAKE()->asItem())]),
            30 => VanillaItems::WHEAT()->setLore([Utils::getRarity(VanillaItems::WHEAT()).' '.Utils::itemTag(VanillaItems::WHEAT())]),
            31 => VanillaItems::CARROT()->setLore([Utils::getRarity(VanillaItems::CARROT()).' '.Utils::itemTag(VanillaItems::CARROT())]),
            32 => VanillaItems::POTATO()->setLore([Utils::getRarity(VanillaItems::POTATO()).' '.Utils::itemTag(VanillaItems::POTATO())]),
            33 => VanillaBlocks::MELON()->asItem()->setLore([Utils::getRarity(VanillaItems::MELON()).' '.Utils::itemTag(VanillaItems::MELON())]),
            34 => VanillaBlocks::SUGARCANE()->asItem()->setLore([Utils::getRarity(VanillaItems::SUGAR()).' '.Utils::itemTag(VanillaItems::SUGAR())]),
        ];

        foreach ($items as $slot => $item) {
            $inv->setItem($slot, $item);
        }
    }

    private static function setLumberjackItems($inv): void
    {
        $items = [
            11 => VanillaItems::STONE_AXE()->setLore([Utils::getRarity(VanillaItems::WOODEN_AXE()).' '.Utils::itemTag(VanillaItems::WOODEN_AXE())]),
            12 => VanillaItems::IRON_AXE()->setLore([Utils::getRarity(VanillaItems::STONE_AXE()).' '.Utils::itemTag(VanillaItems::STONE_AXE())]),
            13 => VanillaItems::GOLDEN_AXE()->setLore([Utils::getRarity(VanillaItems::IRON_AXE()).' '.Utils::itemTag(VanillaItems::IRON_AXE())]),
            14 => VanillaItems::DIAMOND_AXE()->setLore([Utils::getRarity(VanillaItems::DIAMOND_AXE()).' '.Utils::itemTag(VanillaItems::DIAMOND_AXE())]),
            20 => VanillaBlocks::OAK_LOG()->asItem()->setLore([Utils::getRarity(VanillaBlocks::OAK_LOG()->asItem()).' '.Utils::itemTag(VanillaBlocks::OAK_LOG()->asItem())]),
            21 => VanillaBlocks::SPRUCE_LOG()->asItem()->setLore([Utils::getRarity(VanillaBlocks::SPRUCE_LOG()->asItem()).' '.Utils::itemTag(VanillaBlocks::SPRUCE_LOG()->asItem())]),
            22 => VanillaBlocks::BIRCH_LOG()->asItem()->setLore([Utils::getRarity(VanillaBlocks::BIRCH_LOG()->asItem()).' '.Utils::itemTag(VanillaBlocks::BIRCH_LOG()->asItem())]),
            23 => VanillaBlocks::JUNGLE_LOG()->asItem()->setLore([Utils::getRarity(VanillaBlocks::JUNGLE_LOG()->asItem()).' '.Utils::itemTag(VanillaBlocks::JUNGLE_LOG()->asItem())]),
            24 => VanillaBlocks::ACACIA_LOG()->asItem()->setLore([Utils::getRarity(VanillaBlocks::ACACIA_LOG()->asItem()).' '.Utils::itemTag(VanillaBlocks::ACACIA_LOG()->asItem())]),
            25 => VanillaBlocks::DARK_OAK_LOG()->asItem()->setLore([Utils::getRarity(VanillaBlocks::DARK_OAK_LOG()->asItem()).' '.Utils::itemTag(VanillaBlocks::DARK_OAK_LOG()->asItem())]),
        ];

        foreach ($items as $slot => $item) {
            $inv->setItem($slot, $item);
        }
    }

    private static function setBlocksPage1($inv): void
    {
        $items = [
            11 => VanillaBlocks::GRASS()->asItem(),
            12 => VanillaBlocks::DIRT()->asItem(),
            13 => VanillaBlocks::STONE()->asItem(),
            14 => VanillaBlocks::COBBLESTONE()->asItem(),
            15 => VanillaBlocks::BRICKS()->asItem(),
            16 => VanillaBlocks::SANDSTONE()->asItem(),
            20 => VanillaBlocks::GLASS()->asItem(),
            21 => VanillaBlocks::WOOL()->asItem(),
        ];

        foreach ($items as $slot => $item) {
            $inv->setItem($slot, $item->setLore([Utils::getRarity($item).' '.Utils::itemTag($item)]));
        }

        $nextPage = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIME())->asItem()->setCustomName('§r §aNext Page §r');
        $nextPage->getNamedTag()->setString('NextPage', 'Blocks-2');
        $inv->setItem(51, $nextPage);
        $inv->setItem(48, VanillaItems::AIR());
    }

    private static function setBlocksPage2($inv): void
    {
        $items = [
            11 => VanillaBlocks::COAL()->asItem(),
            12 => VanillaBlocks::IRON()->asItem(),
            13 => VanillaBlocks::GOLD()->asItem(),
            14 => VanillaBlocks::DIAMOND()->asItem(),
            15 => VanillaBlocks::EMERALD()->asItem(),
            16 => VanillaBlocks::LAPIS_LAZULI()->asItem(),
            20 => VanillaBlocks::OBSIDIAN()->asItem(),
            21 => VanillaBlocks::SAND()->asItem(),
            22 => VanillaBlocks::GRAVEL()->asItem(),
            23 => VanillaBlocks::CLAY()->asItem(),
        ];

        foreach ($items as $slot => $item) {
            $inv->setItem($slot, $item->setLore([Utils::getRarity($item).' '.Utils::itemTag($item)]));
        }

        $previousPage = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::YELLOW())->asItem()->setCustomName('§r §ePrevious Page §r');
        $previousPage->getNamedTag()->setString('PreviousPage', 'Blocks-1');
        $inv->setItem(48, $previousPage);
        $inv->setItem(51, VanillaItems::AIR());
    }

    private static function formatRankings(array $stats, string $type): string
    {
        $finalRankings = '';
        $i = 1;

        foreach ($stats as $a_key => $a_array) {
            $count = $a_array['Count'];
            $price = $a_array['Price'];
            $same = 1;
            $plural = $type;

            foreach ($stats as $b_key => $b_array) {
                if ($price === $b_array['Price'] && $a_key !== $b_key) {
                    ++$same;
                    $plural = $type.'s';
                    $count += $b_array['Count'];
                    unset($stats[$b_key]);
                }
            }

            $finalRankings .= "§r§7- §e{$price} §7each | §a{$count}§7x in §r{$same} §7{$plural} §r\n";

            if ($i >= 8) {
                break;
            }
            if (count($stats) <= $i) {
                break;
            }
            ++$i;
        }

        return $finalRankings;
    }
}
