<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\FrostPanelAgent\utils\PlayerHelper;

class RankHandler {

    public static function handle(?string $uuid, array $args): array {
        $player = PlayerHelper::getPlayerByUuid($uuid);
        if (!$player) {
            return ['ok' => false, 'error' => 'player_offline'];
        }

        if (!method_exists($player, 'getSession')) {
            return ['ok' => false, 'error' => 'session_method_not_found'];
        }

        $session = $player->getSession();
        if (!$session) {
            return ['ok' => false, 'error' => 'session_not_found'];
        }

        $rank = $args['rank'] ?? 'default';
        $duration = isset($args['duration_seconds']) ? (int)$args['duration_seconds'] : null;

        $session->setRank($rank);
        if ($duration !== null && $duration > 0) {
            $session->setRankTime(time() + $duration);
        } else {
            $session->setRankTime(null);
        }

        $session->saveProfiles();

        return ['ok' => true, 'data' => ['player' => $player->getName(), 'rank' => $rank]];
    }
}
