<?php

namespace FrostNetwork\FrostPanelAgent\utils;

use FrostNetwork\SkyblockCore\Main as CoreMain;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\utils\TextFormat;
use ReflectionClass;

class ItemCatalogExporter {

    private static function toRoman(int $num): string {
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI'];
        return $map[$num] ?? (string)$num;
    }

    public static function buildAndPublishCatalog(): array {
        $catalog = [
            'Custom Weapons & Tools' => [],
            'Accessories & Talismans' => [],
            'Skyblock Items & Sacks' => [],
            'Enchanted Items' => [],
            'Potions' => []
        ];

        $minionCategories = [];

        // 1. Export Enchanted Items dynamically from SkyblockCore
        if (class_exists(EnchantedItem::class) && isset(EnchantedItem::$itemsName)) {
            foreach (EnchantedItem::$itemsName as $cleanKey => $formattedName) {
                $cleanName = TextFormat::clean($formattedName);
                if (!in_array($cleanName, $catalog['Enchanted Items'], true)) {
                    $catalog['Enchanted Items'][] = $cleanName;
                }
            }
        }

        // 2. Export Custom Skyblock Items & Minions dynamically via Reflection on CustomItemIds
        if (class_exists(CustomItemIds::class)) {
            try {
                $ref = new ReflectionClass(CustomItemIds::class);
                $constants = $ref->getConstants();

                foreach ($constants as $name => $id) {
                    if (!is_string($id) || !str_starts_with($id, 'frost:')) {
                        continue;
                    }
                    $cleanId = str_replace('frost:', '', $id);

                    // Check if it's a minion tier constant (e.g. cobblestone_1, cave_spider_11)
                    if (preg_match('/^(.*)_(\d+)$/', $cleanId, $matches)) {
                        $minionRaw = $matches[1];
                        $tierNum = (int)$matches[2];

                        // Skip non-minion numbered items
                        if ($minionRaw === 'cobblestone' && $tierNum > 11) {
                            continue;
                        }

                        $minionCategoryName = ucwords(str_replace(['_', '-'], ' ', $minionRaw)) . ' Minions';
                        $tierLabel = ucwords(str_replace(['_', '-'], ' ', $minionRaw)) . ' Minion ' . self::toRoman($tierNum);

                        if (!isset($minionCategories[$minionCategoryName])) {
                            $minionCategories[$minionCategoryName] = [];
                        }
                        if (!in_array($tierLabel, $minionCategories[$minionCategoryName], true)) {
                            $minionCategories[$minionCategoryName][] = $tierLabel;
                        }
                        continue;
                    }

                    // Convert snake_case to Title Case
                    $formatted = ucwords(str_replace(['_', '-'], ' ', $cleanId));

                    // Categorize logically based on constant name or ID
                    if (str_contains($name, 'TALISMAN') || str_contains($name, 'RING') || str_contains($name, 'ARTIFACT')) {
                        if (!in_array($formatted, $catalog['Accessories & Talismans'], true)) {
                            $catalog['Accessories & Talismans'][] = $formatted;
                        }
                    } elseif (str_contains($name, 'SWORD') || str_contains($name, 'HOE') || str_contains($name, 'SHOVEL') || str_contains($name, 'WAND') || str_contains($name, 'PORTAL') || str_contains($name, 'STICK') || str_contains($name, 'DUMMY') || str_contains($name, 'CLEAVER')) {
                        if (!in_array($formatted, $catalog['Custom Weapons & Tools'], true)) {
                            $catalog['Custom Weapons & Tools'][] = $formatted;
                        }
                    } elseif (str_contains($name, 'POTION')) {
                        if (!in_array($formatted, $catalog['Potions'], true)) {
                            $catalog['Potions'][] = $formatted;
                        }
                    } else {
                        if (!in_array($formatted, $catalog['Skyblock Items & Sacks'], true)) {
                            $catalog['Skyblock Items & Sacks'][] = $formatted;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Non-blocking catch
            }
        }

        // Ensure default custom potions exist
        $defaultPotions = ['Awkward Potion', 'Haste I Potion', 'Haste II Potion', 'Haste III Potion', 'Haste IV Potion', 'Splash Haste I Potion', 'Splash Haste II Potion', 'Splash Haste III Potion', 'Splash Haste IV Potion'];
        foreach ($defaultPotions as $pot) {
            if (!in_array($pot, $catalog['Potions'], true)) {
                $catalog['Potions'][] = $pot;
            }
        }

        // Sort base item categories
        foreach ($catalog as $category => &$items) {
            sort($items);
        }

        // Sort minion categories alphabetically and append to catalog
        ksort($minionCategories);
        foreach ($minionCategories as $catName => $tiers) {
            $catalog[$catName] = $tiers;
        }

        // Publish to Redis frost:items_catalog
        try {
            $redis = CoreMain::getInstance()->getDatabase()->getRedis();
            if ($redis) {
                $redis->set('frost:items_catalog', json_encode($catalog));
            }
        } catch (\Throwable $e) {
            // Ignore Redis connection issue
        }

        return $catalog;
    }
}
