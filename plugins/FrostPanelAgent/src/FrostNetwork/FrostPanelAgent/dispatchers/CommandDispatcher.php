<?php

namespace FrostNetwork\FrostPanelAgent\dispatchers;

use FrostNetwork\FrostPanelAgent\handlers\BroadcastHandler;
use FrostNetwork\FrostPanelAgent\handlers\CacheHandler;
use FrostNetwork\FrostPanelAgent\handlers\EconomyHandler;
use FrostNetwork\FrostPanelAgent\handlers\ItemGiveHandler;
use FrostNetwork\FrostPanelAgent\handlers\KickHandler;
use FrostNetwork\FrostPanelAgent\handlers\RankHandler;
use FrostNetwork\FrostPanelAgent\handlers\SlayerNpcHandler;
use FrostNetwork\FrostPanelAgent\handlers\WorldHandler;

class CommandDispatcher {
    private string $serverName;

    public function __construct(string $serverName) {
        $this->serverName = $serverName;
    }

    public function dispatch(array $cmd): array {
        $type = $cmd['type'] ?? '';
        $uuid = $cmd['uuid'] ?? null;
        $args = $cmd['args'] ?? [];

        switch ($type) {
            case 'player.kick':
                return KickHandler::handle($uuid, $args['reason'] ?? 'Kicked by staff');

            case 'economy.update':
                return EconomyHandler::handle($uuid, $args);

            case 'rank.set':
                return RankHandler::handle($uuid, $args);

            case 'cache.reload':
                return CacheHandler::handle($args['target'] ?? 'all');

            case 'broadcast.title':
                return BroadcastHandler::handle($args['title'] ?? '', $args['subtitle'] ?? '', $args['sound'] ?? '');

            case 'boss.spawn':
                return SlayerNpcHandler::handleBossSpawn($uuid, $args);

            case 'npc.spawn':
                return SlayerNpcHandler::handleNpcSpawn($uuid, $args);

            case 'slayer.clear_zombies':
                return SlayerNpcHandler::handleClearZombies();

            case 'world.tp':
                return WorldHandler::handleTeleport($uuid, $args);

            case 'world.create':
                return WorldHandler::handleCreateWorld($args);

            case 'world.load':
                return WorldHandler::handleLoadWorld($args);

            case 'world.unload':
                return WorldHandler::handleUnloadWorld($args);

            case 'zone.save':
                return WorldHandler::handleZoneSave($args);

            case 'zone.delete':
                return WorldHandler::handleZoneDelete($args);

            case 'item.give':
                return ItemGiveHandler::handle($uuid, $args);

            default:
                return ['ok' => false, 'error' => "unknown_command_type: {$type}"];
        }
    }
}
