<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use pocketmine\Server;

class BroadcastHandler {

    public static function handle(string $title, string $subtitle, string $sound): array {
        $server = Server::getInstance();
        foreach ($server->getOnlinePlayers() as $player) {
            $player->sendTitle($title, $subtitle);
        }
        return ['ok' => true, 'data' => ['broadcasted' => true]];
    }
}
