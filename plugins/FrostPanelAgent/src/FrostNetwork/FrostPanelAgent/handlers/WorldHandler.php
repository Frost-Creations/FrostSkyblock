<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\FrostPanelAgent\utils\PlayerHelper;
use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\caches\Zone;
use pocketmine\math\Vector3;
use pocketmine\Server;
use pocketmine\world\WorldCreationOptions;

class WorldHandler {

    public static function handleTeleport(?string $uuid, array $args): array {
        $player = PlayerHelper::getPlayerByUuid($uuid);
        if (!$player) {
            return ['ok' => false, 'error' => 'player_offline'];
        }

        $worldName = trim($args['world'] ?? 'world');
        $worldManager = Server::getInstance()->getWorldManager();

        if (!$worldManager->isWorldLoaded($worldName)) {
            $worldManager->loadWorld($worldName);
        }

        $targetWorld = $worldManager->getWorldByName($worldName);
        if ($targetWorld === null) {
            return ['ok' => false, 'error' => "world_not_found: {$worldName}"];
        }

        $targetPos = $targetWorld->getSpawnLocation();

        // Check if a specific zone was requested
        if (!empty($args['zone']) && class_exists(ZoneAPI::class)) {
            $zoneObj = ZoneAPI::getZone($args['zone']);
            if ($zoneObj !== null && isset($zoneObj->pos1, $zoneObj->pos2)) {
                $centerX = ($zoneObj->pos1->getX() + $zoneObj->pos2->getX()) / 2;
                $centerY = max($zoneObj->pos1->getY(), $zoneObj->pos2->getY());
                $centerZ = ($zoneObj->pos1->getZ() + $zoneObj->pos2->getZ()) / 2;
                $targetPos = new Vector3($centerX, $centerY, $centerZ);
            }
        }

        $player->teleport($targetPos);
        $player->sendMessage("§a✔ Teleported to world: §e{$worldName}");

        return [
            'ok' => true,
            'data' => [
                'teleported' => true,
                'world' => $worldName,
                'player' => $player->getName()
            ]
        ];
    }

    public static function handleCreateWorld(array $args): array {
        $worldName = trim($args['name'] ?? '');
        if (empty($worldName)) {
            return ['ok' => false, 'error' => 'empty_world_name'];
        }

        $worldManager = Server::getInstance()->getWorldManager();
        if ($worldManager->isWorldGenerated($worldName)) {
            if (!$worldManager->isWorldLoaded($worldName)) {
                $worldManager->loadWorld($worldName);
            }
            return ['ok' => true, 'data' => ['created' => true, 'alreadyExisted' => true, 'name' => $worldName]];
        }

        try {
            $options = new WorldCreationOptions();
            $worldManager->generateWorld($worldName, $options);
            $worldManager->loadWorld($worldName);

            return ['ok' => true, 'data' => ['created' => true, 'name' => $worldName]];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public static function handleLoadWorld(array $args): array {
        $worldName = trim($args['name'] ?? '');
        if (empty($worldName)) {
            return ['ok' => false, 'error' => 'empty_world_name'];
        }

        $worldManager = Server::getInstance()->getWorldManager();
        if (!$worldManager->isWorldLoaded($worldName)) {
            $worldManager->loadWorld($worldName);
        }

        return ['ok' => true, 'data' => ['loaded' => true, 'name' => $worldName]];
    }

    public static function handleUnloadWorld(array $args): array {
        $worldName = trim($args['name'] ?? '');
        if (empty($worldName)) {
            return ['ok' => false, 'error' => 'empty_world_name'];
        }

        $worldManager = Server::getInstance()->getWorldManager();
        $targetWorld = $worldManager->getWorldByName($worldName);

        if ($targetWorld !== null && $worldManager->isWorldLoaded($worldName)) {
            $worldManager->unloadWorld($targetWorld);
        }

        return ['ok' => true, 'data' => ['unloaded' => true, 'name' => $worldName]];
    }

    public static function handleZoneSave(array $args): array {
        $name = trim($args['name'] ?? '');
        $world = trim($args['world'] ?? 'world');
        $bounds = $args['bounds'] ?? [0, 0, 0, 0, 0, 0];

        if (empty($name)) {
            return ['ok' => false, 'error' => 'empty_zone_name'];
        }

        if (!class_exists(ZoneAPI::class) || !class_exists(Zone::class)) {
            return ['ok' => false, 'error' => 'zone_api_not_found'];
        }

        try {
            $pos1 = new Vector3((float)($bounds[0] ?? 0), (float)($bounds[1] ?? 0), (float)($bounds[2] ?? 0));
            $pos2 = new Vector3((float)($bounds[3] ?? 0), (float)($bounds[4] ?? 0), (float)($bounds[5] ?? 0));

            $zone = new Zone($name, $world, $pos1, $pos2);
            ZoneAPI::setZone($zone);

            return ['ok' => true, 'data' => ['saved' => true, 'zone' => $name, 'world' => $world]];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public static function handleZoneDelete(array $args): array {
        $name = trim($args['name'] ?? '');
        if (empty($name)) {
            return ['ok' => false, 'error' => 'empty_zone_name'];
        }

        if (class_exists(ZoneAPI::class) && method_exists(ZoneAPI::class, 'deleteZone')) {
            ZoneAPI::deleteZone($name);
        }

        return ['ok' => true, 'data' => ['deleted' => true, 'zone' => $name]];
    }
}
