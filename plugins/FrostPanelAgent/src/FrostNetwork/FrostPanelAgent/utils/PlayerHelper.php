<?php

namespace FrostNetwork\FrostPanelAgent\utils;

use pocketmine\Server;
use pocketmine\player\Player;

class PlayerHelper {

    public static function getPlayerByUuid(?string $uuid): ?Player {
        if (!$uuid) return null;
        $server = Server::getInstance();

        // 1. Check exact UUID match
        foreach ($server->getOnlinePlayers() as $player) {
            if ($player->getUniqueId()->toString() === $uuid) {
                return $player;
            }
        }

        // 2. Check exact name match
        $exact = $server->getPlayerExact($uuid);
        if ($exact !== null) {
            return $exact;
        }

        // 3. Case-insensitive name match
        foreach ($server->getOnlinePlayers() as $player) {
            if (strcasecmp($player->getName(), $uuid) === 0) {
                return $player;
            }
        }

        return null;
    }
}
