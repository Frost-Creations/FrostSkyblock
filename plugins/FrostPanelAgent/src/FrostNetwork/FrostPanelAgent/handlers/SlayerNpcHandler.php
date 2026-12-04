<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\FrostPanelAgent\utils\PlayerHelper;
use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\AtonedHorror;
use FrostNetwork\SkyblockCore\entitys\slayer\zombie\RevenantHorror;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\entitys\npc\JerryNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\AdamNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\BankNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\ElizabethNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\LoreAdventurer2NPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\GaredNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\JadeNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\LukeNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\RennaNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\SelericNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WalterNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\WeaponSmithNPC;
use FrostNetwork\SkyblockCore\entitys\npc\npcs\YekrutNPC;
use pocketmine\Server;

class SlayerNpcHandler {

    public static function handleBossSpawn(?string $uuid, array $args): array {
        $player = PlayerHelper::getPlayerByUuid($uuid);
        if (!$player) {
            return ['ok' => false, 'error' => 'player_offline'];
        }

        $tier = (int)($args['tier'] ?? 1);
        $tier = max(1, min(5, $tier));
        $slayerId = 'zombie';

        if (!class_exists(SlayerAPI::class)) {
            return ['ok' => false, 'error' => 'slayer_api_not_found'];
        }

        $slayer = SlayerAPI::getSlayer($slayerId);
        $tierData = $slayer?->getTier($tier);

        if (null === $tierData) {
            return ['ok' => false, 'error' => "invalid_tier: {$tier}"];
        }

        $loc = $player->getLocation();

        if (5 === $tier) {
            if (!class_exists(AtonedHorror::class)) {
                return ['ok' => false, 'error' => 'atoned_horror_not_found'];
            }
            $boss = new AtonedHorror($loc);
            $boss->configureBoss($tierData->getHealth(), $tierData->getDamage(), $player->getUniqueId()->toString());
        } else {
            if (!class_exists(RevenantHorror::class)) {
                return ['ok' => false, 'error' => 'revenant_horror_not_found'];
            }
            $boss = new RevenantHorror($loc);
            $boss->configureBoss($tier, $tierData->getHealth(), $tierData->getDamage(), $player->getUniqueId()->toString());
        }

        $boss->spawnToAll();
        $player->sendMessage("§a§lSUCCESS! §r§eSpawned §c{$tierData->getBossName()} Tier {$tier} §eat your location!");

        return [
            'ok' => true,
            'data' => [
                'spawned' => true,
                'boss' => $tierData->getBossName(),
                'tier' => $tier,
                'player' => $player->getName()
            ]
        ];
    }

    public static function handleNpcSpawn(?string $uuid, array $args): array {
        $player = PlayerHelper::getPlayerByUuid($uuid);
        if (!$player) {
            return ['ok' => false, 'error' => 'player_offline'];
        }

        $npcName = trim($args['npc'] ?? 'Jerry');
        $customNameInput = trim($args['customName'] ?? '');
        $cleanNpc = strtolower($npcName);

        $npcMap = [
            'jerry' => JerryNPC::class,
            'yekrut' => YekrutNPC::class,
            'gared' => GaredNPC::class,
            'seleric' => SelericNPC::class,
            'jade' => JadeNPC::class,
            'adam' => AdamNPC::class,
            'luke' => LukeNPC::class,
            'renna' => RennaNPC::class,
            'walter' => WalterNPC::class,
            'banker' => BankNPC::class,
            'bank' => BankNPC::class,
            'weaponsmith' => WeaponSmithNPC::class,
            'elizabeth' => ElizabethNPC::class,
            'lore_adventurer_2' => LoreAdventurer2NPC::class,
        ];

        $class = null;
        foreach ($npcMap as $key => $cls) {
            if (str_contains($cleanNpc, $key)) {
                $class = $cls;
                break;
            }
        }

        if ($class === null || !class_exists($class)) {
            $class = JerryNPC::class;
        }

        $world = $player->getWorld();
        foreach ($world->getEntities() as $existing) {
            if ($existing instanceof $class) {
                $existing->flagForDespawn();
            }
        }

        $entity = new $class($player->getLocation());

        if (!empty($customNameInput)) {
            $formattedName = str_replace(['&', '{line}'], ['§', "\n"], $customNameInput);
        } else {
            $formattedName = '§l§b' . ucfirst($cleanNpc);
        }

        if (method_exists($entity, 'setNameTag')) {
            $entity->setNameTag($formattedName);
        }
        $entity->spawnToAll();

        if (method_exists($entity, 'setCanSaveWithChunk')) {
            $entity->setCanSaveWithChunk(true);
        }

        $player->sendMessage("§a✔ Spawned {$npcName} NPC (" . TextFormat::clean($formattedName) . ") at your location!");

        return [
            'ok' => true,
            'data' => [
                'spawned' => true,
                'npc' => $npcName,
                'nameTag' => $formattedName,
                'player' => $player->getName()
            ]
        ];
    }

    public static function handleClearZombies(): array {
        $cleared = 0;
        if (class_exists(ZoneAPI::class)) {
            try {
                $zones = ZoneAPI::getZones();
                $worldManager = Server::getInstance()->getWorldManager();

                foreach ($zones as $zone) {
                    $world = $worldManager->getWorldByName($zone->world);
                    if (null === $world || !$world->isLoaded()) {
                        continue;
                    }

                    $mobsInZone = 0;
                    foreach ($world->getEntities() as $entity) {
                        if ($entity instanceof Zombie) {
                            $pos = $entity->getPosition();
                            if ($zone->bb->isVectorInside($pos)) {
                                $mobsInZone++;
                                if ($mobsInZone > 6) {
                                    $entity->flagForDespawn();
                                    $cleared++;
                                }
                            } else {
                                $entity->flagForDespawn();
                                $cleared++;
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {}
        }

        return [
            'ok' => true,
            'data' => [
                'cleared' => $cleared
            ]
        ];
    }
}
