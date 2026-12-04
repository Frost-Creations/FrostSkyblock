<?php

namespace FrostNetwork\FrostPanelAgent\handlers;

use FrostNetwork\FrostPanelAgent\utils\PlayerHelper;

class EconomyHandler {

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

        $currency = $args['currency'] ?? 'money';
        $mode = $args['mode'] ?? 'add';
        $amount = (float)($args['amount'] ?? 0);

        if ($currency === 'money') {
            if ($mode === 'add') {
                $session->addMoney($amount);
            } elseif ($mode === 'set') {
                $session->setMoney($amount);
            } elseif ($mode === 'remove') {
                $session->reduceMoney($amount);
            }
        } elseif ($currency === 'gems') {
            if ($mode === 'add') {
                $session->addGems($amount);
            } elseif ($mode === 'set') {
                $session->setGems($amount);
            } elseif ($mode === 'remove') {
                $session->reduceGems($amount);
            }
        }

        // Immediately save profile memory to Redis to ensure sync across nodes
        $session->saveProfiles();

        return [
            'ok' => true,
            'data' => [
                'player' => $player->getName(),
                'money' => $session->getMoney(),
                'gems' => $session->getGems()
            ]
        ];
    }
}
