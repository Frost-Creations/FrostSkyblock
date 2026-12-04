<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\FrostPanelAgent\utils\PlayerHelper;

class KickHandler {

    public static function handle(?string $uuid, string $reason): array {
        $player = PlayerHelper::getPlayerByUuid($uuid);
        if (!$player) {
            return ['ok' => false, 'error' => 'player_offline'];
        }
        $player->kick("§c" . $reason);
        return ['ok' => true, 'data' => ['kicked' => true, 'player' => $player->getName()]];
    }
}
