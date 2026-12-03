<?php

namespace FrostNetwork\FrostPanelAgent\listeners;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use FrostNetwork\SkyblockCore\Main as CoreMain;

class AgentListener implements Listener {
    private string $serverName;

    public function __construct(string $serverName) {
        $this->serverName = $serverName;
    }

    /**
     * Pre-login kick enforcement for bans (Resolves Finding 3 without editing core)
     */
    public function onPreLogin(PlayerPreLoginEvent $event): void {
        $playerInfo = $event->getPlayerInfo();
        $uuid = $playerInfo->getUuid()->toString();
        $redis = CoreMain::getInstance()->getDatabase()->getRedis();
        if (!$redis) {
            return;
        }

        $banRaw = $redis->get("moderation:ban:{$uuid}");
        if ($banRaw) {
            $ban = json_decode($banRaw, true);
            if ($ban) {
                $now = time();
                // Check temporary ban expiry
                if (isset($ban['type']) && $ban['type'] === 'temporary' && isset($ban['expires_at']) && $now >= $ban['expires_at']) {
                    $redis->del("moderation:ban:{$uuid}");
                    return;
                }

                $reason = $ban['reason'] ?? 'No reason specified';
                $staff = $ban['staff'] ?? 'Staff';
                $expiresText = isset($ban['expires_at']) ? date('Y-m-d H:i:s', $ban['expires_at']) : 'Permanent';

                $event->setKickReason(
                    PlayerPreLoginEvent::KICK_REASON_PLUGIN,
                    "§cYou are banned from FrostNetwork!\n\n§7Reason: §f{$reason}\n§7By: §f{$staff}\n§7Expires: §f{$expiresText}"
                );
            }
        }
    }

    /**
     * Join presence & player index maintainer (Resolves Finding 5)
     */
    public function onJoin(PlayerJoinEvent $event): void {
        $player = $event->getPlayer();
        $uuid = $player->getUniqueId()->toString();
        $name = $player->getName();
        $redis = CoreMain::getInstance()->getDatabase()->getRedis();
        if (!$redis) {
            return;
        }

        $now = time();
        $redis->setex("frost:presence:{$uuid}", 30, $this->serverName);
        $redis->set(strtolower($name) . ".uuid", $uuid);
        $redis->set("{$name}.uuid", $uuid);
        $redis->set("{$uuid}.name", $name);
        $redis->set("{$uuid}.online", "true");
        $redis->zadd("frost:players", [ $uuid => $now ]);
    }

    /**
     * Quit presence cleanup
     */
    public function onQuit(PlayerQuitEvent $event): void {
        $player = $event->getPlayer();
        $uuid = $player->getUniqueId()->toString();
        $redis = CoreMain::getInstance()->getDatabase()->getRedis();
        if (!$redis) {
            return;
        }

        $now = time();
        $redis->del("frost:presence:{$uuid}");
        $redis->set("{$uuid}.online", "false");
        $redis->zadd("frost:players", [ $uuid => $now ]);
    }
}
