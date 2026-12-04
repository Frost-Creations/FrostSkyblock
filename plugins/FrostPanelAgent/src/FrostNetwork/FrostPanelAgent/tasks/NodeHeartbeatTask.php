<?php

namespace FrostNetwork\FrostPanelAgent\tasks;

use pocketmine\scheduler\Task;
use pocketmine\Server;
use FrostNetwork\SkyblockCore\Main as CoreMain;

class NodeHeartbeatTask extends Task {
    private string $serverName;
    private string $serverType;

    public function __construct(string $serverName, string $serverType) {
        $this->serverName = $serverName;
        $this->serverType = $serverType;
    }

    public function onRun(): void {
        $server = Server::getInstance();
        $redis = CoreMain::getInstance()->getDatabase()->getRedis();
        if (!$redis) {
            return;
        }

        $tps = $server->getTicksPerSecond();
        $tickUsage = $server->getTickUsage(); // MSPT proxy
        $memoryUsage = memory_get_usage(true);
        $maxMemory = memory_get_peak_usage(true);
        $onlinePlayersList = $server->getOnlinePlayers();
        $onlinePlayers = count($onlinePlayersList);
        $maxPlayers = $server->getMaxPlayers();
        $now = time();

        $nodeKey = "frost:node:{$this->serverName}";
        $data = json_encode([
            'name' => $this->serverName,
            'type' => $this->serverType,
            'tps' => round($tps, 2),
            'mspt' => round($tickUsage, 2),
            'memory_used_mb' => round($memoryUsage / 1024 / 1024, 2),
            'memory_peak_mb' => round($maxMemory / 1024 / 1024, 2),
            'online_players' => $onlinePlayers,
            'max_players' => $maxPlayers,
            'updated_at' => $now
        ]);

        try {
            // Register server node in active set and write snapshot with 10s TTL
            $redis->sadd('frost:nodes', $this->serverName);
            $redis->setex($nodeKey, 10, $data);

            // Push historical metric sample (trim to last 3600 samples = ~2 hours)
            $metricsKey = "frost:metrics:{$this->serverName}";
            $redis->lpush($metricsKey, $data);
            $redis->ltrim($metricsKey, 0, 3599);

            // Continuous Presence & Player Index Refresh for all online players
            foreach ($onlinePlayersList as $player) {
                $uuid = $player->getUniqueId()->toString();
                $name = $player->getName();
                $redis->setex("frost:presence:{$uuid}", 30, $this->serverName);
                $redis->set(strtolower($name) . ".uuid", $uuid);
                $redis->set("{$name}.uuid", $uuid);
                $redis->set("{$uuid}.name", $name);
                $redis->set("{$uuid}.online", "true");
                $redis->zadd("frost:players", [ $uuid => $now ]);
            }
        } catch (\Throwable $e) {
            // Non-blocking log if Redis connection fluctuates
        }
    }
}
