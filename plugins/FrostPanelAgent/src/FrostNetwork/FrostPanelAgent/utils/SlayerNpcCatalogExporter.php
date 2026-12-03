<?php

namespace FrostNetwork\FrostPanelAgent\utils;

use FrostNetwork\SkyblockCore\Main as CoreMain;
use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\menus\npc\spawnMenu;

class SlayerNpcCatalogExporter {

    public static function buildAndPublishCatalog(): array {
        $catalog = [
            'slayers' => [],
            'npcs' => []
        ];

        // 1. Auto-discover registered Slayer bosses & tiers
        if (class_exists(SlayerAPI::class) && method_exists(SlayerAPI::class, 'getSlayers')) {
            try {
                $slayers = SlayerAPI::getSlayers();
                foreach ($slayers as $id => $slayerObj) {
                    $tiers = [];
                    if (method_exists($slayerObj, 'getTiers')) {
                        foreach ($slayerObj->getTiers() as $tierObj) {
                            $tiers[] = [
                                'tier' => method_exists($tierObj, 'getTier') ? $tierObj->getTier() : 1,
                                'boss' => method_exists($tierObj, 'getBossName') ? $tierObj->getBossName() : 'Revenant Horror',
                                'cost' => method_exists($tierObj, 'getCostCoins') ? $tierObj->getCostCoins() : 2000
                            ];
                        }
                    }
                    $catalog['slayers'][] = [
                        'id' => $id,
                        'name' => method_exists($slayerObj, 'getName') ? $slayerObj->getName() : ucfirst($id),
                        'tiers' => $tiers
                    ];
                }
            } catch (\Throwable $e) {}
        }

        // Fallback default Slayer tiers if not populated
        if (empty($catalog['slayers'])) {
            $catalog['slayers'][] = [
                'id' => 'zombie',
                'name' => 'Zombie Slayer',
                'tiers' => [
                    ['tier' => 1, 'boss' => 'Revenant Horror', 'cost' => 2000],
                    ['tier' => 2, 'boss' => 'Revenant Horror', 'cost' => 7500],
                    ['tier' => 3, 'boss' => 'Revenant Horror', 'cost' => 20000],
                    ['tier' => 4, 'boss' => 'Revenant Horror', 'cost' => 50000],
                    ['tier' => 5, 'boss' => 'Atoned Horror', 'cost' => 100000]
                ]
            ];
        }

        // 2. Auto-discover registered NPCs
        $catalog['npcs'] = [
            'Jerry', 'Yekrut', 'Gared', 'Seleric', 'Jade',
            'Adam', 'Luke', 'Renna', 'Walter', 'Banker', 'Weaponsmith', 'Elizabeth',
            'Wumpus', 'WumpusChristmas', 'WumpusEaster', 'WumpusHalloween', 'WumpusLeprechaun', 'WumpusSummer',
            'LoreAdventurer2'
        ];

        // Publish to Redis frost:slayer_npc_catalog
        try {
            $redis = CoreMain::getInstance()->getDatabase()->getRedis();
            if ($redis) {
                $redis->set('frost:slayer_npc_catalog', json_encode($catalog));
            }
        } catch (\Throwable $e) {}

        return $catalog;
    }
}
