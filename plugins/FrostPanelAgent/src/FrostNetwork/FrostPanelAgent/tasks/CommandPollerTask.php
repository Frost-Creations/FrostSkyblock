<?php

namespace FrostNetwork\FrostPanelAgent\tasks;

use pocketmine\scheduler\Task;
use FrostNetwork\SkyblockCore\Main as CoreMain;
use FrostNetwork\FrostPanelAgent\dispatchers\CommandDispatcher;

class CommandPollerTask extends Task {
    private string $serverName;
    private CommandDispatcher $dispatcher;

    public function __construct(string $serverName, CommandDispatcher $dispatcher) {
        $this->serverName = $serverName;
        $this->dispatcher = $dispatcher;
    }

    public function onRun(): void {
        $redis = CoreMain::getInstance()->getDatabase()->getRedis();
        if (!$redis) {
            return;
        }

        $cmdKey = "frost:cmd:{$this->serverName}";

        // Pop up to 20 pending commands per tick
        for ($i = 0; $i < 20; $i++) {
            try {
                $rawCmd = $redis->rpop($cmdKey);
                if (!$rawCmd) {
                    break;
                }

                $cmd = json_decode($rawCmd, true);
                if (!$cmd || !isset($cmd['id'], $cmd['type'])) {
                    continue;
                }

                $cmdId = $cmd['id'];
                $doneKey = "frost:done:{$cmdId}";

                // Idempotency check: skip if command was already processed
                if ($redis->get($doneKey)) {
                    continue;
                }

                // Mark command as processing with 60s TTL
                $redis->setex($doneKey, 60, "1");

                // Execute command on PocketMine main thread
                $response = $this->dispatcher->dispatch($cmd);

                // Push result back to reply queue with 30s TTL
                $replyKey = "frost:reply:{$cmdId}";
                $redis->lpush($replyKey, json_encode([
                    'id' => $cmdId,
                    'ok' => $response['ok'] ?? false,
                    'error' => $response['error'] ?? null,
                    'data' => $response['data'] ?? []
                ]));
                $redis->expire($replyKey, 30);
            } catch (\Throwable $e) {
                break;
            }
        }
    }
}
