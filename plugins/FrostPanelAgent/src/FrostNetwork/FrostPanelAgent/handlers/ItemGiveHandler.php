<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\FrostPanelAgent\utils\MinionItemBuilder;
use FrostNetwork\FrostPanelAgent\utils\PlayerHelper;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\AwkwardPotion;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\SplashHastePotion;
use pocketmine\item\StringToItemParser;
use pocketmine\utils\TextFormat;

class ItemGiveHandler {

    public static function handle(?string $uuid, array $args): array {
        $player = PlayerHelper::getPlayerByUuid($uuid);
        if (!$player) {
            return ['ok' => false, 'error' => 'player_offline'];
        }

        $itemsList = [];
        if (isset($args['items']) && is_array($args['items'])) {
            $itemsList = $args['items'];
        } elseif (isset($args['item']) && is_string($args['item'])) {
            $itemsList = [$args['item']];
        } else {
            $itemsList = ['Cobblestone'];
        }

        $amount = max(1, (int)($args['amount'] ?? 1));
        $givenNames = [];

        $romanMap = [
            'xi' => 11, 'x' => 10, 'ix' => 9, 'viii' => 8, 'vii' => 7,
            'vi' => 6, 'v' => 5, 'iv' => 4, 'iii' => 3, 'ii' => 2, 'i' => 1
        ];

        foreach ($itemsList as $rawItemName) {
            $rawItemName = trim((string)$rawItemName);
            if (empty($rawItemName)) continue;

            $cleanName = strtolower(TextFormat::clean($rawItemName));
            $item = null;

            // 1. Check if it's a Minion Item (e.g. "Acacia Log Minion I", "Cobblestone Minion V", "Cave Spider Minion XI")
            if (str_contains($cleanName, 'minion')) {
                $workingName = trim(str_replace(['minions', 'minion'], '', $cleanName));
                $parts = array_values(array_filter(explode(' ', $workingName)));
                $lastWord = !empty($parts) ? end($parts) : '';

                $levelNum = 1;
                if (isset($romanMap[$lastWord])) {
                    $levelNum = $romanMap[$lastWord];
                    array_pop($parts);
                } elseif (is_numeric($lastWord)) {
                    $levelNum = (int)$lastWord;
                    array_pop($parts);
                }

                $baseMinionName = implode('_', $parts);
                $item = MinionItemBuilder::createMinionItem($baseMinionName, $levelNum);
            }

            // 2. Check if it's an Enchanted Item
            if ($item === null) {
                $enchantedKey = str_replace('enchanted ', '', $cleanName);
                if (str_contains($cleanName, 'enchanted') || (class_exists(EnchantedItem::class) && isset(EnchantedItem::$itemsName[$enchantedKey]))) {
                    $parseKey = $enchantedKey === 'lapis' ? 'lapis lazuli' : ($enchantedKey === 'melon' ? 'melon slice' : $enchantedKey);
                    $baseItem = StringToItemParser::getInstance()->parse($parseKey);
                    if ($baseItem !== null && class_exists(EnchantedItem::class)) {
                        $item = EnchantedItem::get($baseItem);
                    }
                }
            }

            // 3. Check if it's a Potion
            if ($item === null) {
                if ($cleanName === 'awkward' || $cleanName === 'awkward potion') {
                    if (class_exists(AwkwardPotion::class)) {
                        $item = AwkwardPotion::create();
                    }
                } elseif (str_contains($cleanName, 'splash haste')) {
                    $level = str_contains($cleanName, 'iv') ? 4 : (str_contains($cleanName, 'iii') ? 3 : (str_contains($cleanName, 'ii') ? 2 : 1));
                    if (class_exists(SplashHastePotion::class)) {
                        $item = SplashHastePotion::create($level, 180);
                    }
                } elseif (str_contains($cleanName, 'haste')) {
                    $level = str_contains($cleanName, 'iv') ? 4 : (str_contains($cleanName, 'iii') ? 3 : (str_contains($cleanName, 'ii') ? 2 : 1));
                    if (class_exists(HastePotion::class)) {
                        $item = HastePotion::create($level, 180);
                    }
                }
            }

            // 4. Fallback to StringToItemParser (vanilla items or Skyblock custom items)
            if ($item === null) {
                $item = StringToItemParser::getInstance()->parse($rawItemName);
                if ($item === null) {
                    // Try prefixing frost: for custom items
                    $item = StringToItemParser::getInstance()->parse("frost:" . str_replace([' ', '-'], '_', $cleanName));
                }
            }

            if ($item !== null) {
                $item->setCount($amount);
                $player->getInventory()->addItem(clone $item);
                $givenNames[] = $item->getName();
            }
        }

        if (empty($givenNames)) {
            return ['ok' => false, 'error' => 'no_valid_items_found'];
        }

        $summaryText = implode(', ', array_map(fn($name) => "{$amount}x {$name}", $givenNames));
        $player->sendMessage("§a[Admin Panel] §7You received: §e{$summaryText}");

        return [
            'ok' => true,
            'data' => [
                'given' => true,
                'player' => $player->getName(),
                'items' => $givenNames,
                'amount' => $amount
            ]
        ];
    }
}
