<?php

namespace FrostNetwork\FrostPanelAgent;

use pocketmine\plugin\PluginBase;
use pocketmine\Server;
use FrostNetwork\SkyblockCore\Main as CoreMain;
use FrostNetwork\FrostPanelAgent\tasks\NodeHeartbeatTask;
use FrostNetwork\FrostPanelAgent\tasks\CommandPollerTask;
use FrostNetwork\FrostPanelAgent\listeners\AgentListener;
use FrostNetwork\FrostPanelAgent\dispatchers\CommandDispatcher;
use FrostNetwork\FrostPanelAgent\utils\ItemCatalogExporter;
use FrostNetwork\FrostPanelAgent\utils\SlayerNpcCatalogExporter;

class Main extends PluginBase {
    private static self $instance;
    private string $serverName;
    private string $serverType;
    private CommandDispatcher $commandDispatcher;

    public static function getInstance(): self {
        return self::$instance;
    }

    protected function onEnable(): void {
        self::$instance = $this;

        // Determine node identity from server settings
        $this->serverName = strtolower(Server::getInstance()->getMotd());
        if (empty($this->serverName) || $this->serverName === "minecraft server") {
            $this->serverName = "mini7"; // Default hub node
        }
        $this->serverType = str_contains($this->serverName, "island") ? "island" : "hub";

        $this->getLogger()->info("FrostPanelAgent enabling for node: {$this->serverName} ({$this->serverType})");

        $this->commandDispatcher = new CommandDispatcher($this->serverName);

        // Auto-discover & publish dynamic item catalog & Slayer/NPC catalog to Redis
        try {
            ItemCatalogExporter::buildAndPublishCatalog();
            SlayerNpcCatalogExporter::buildAndPublishCatalog();
        } catch (\Throwable $e) {
            $this->getLogger()->warning("Failed to publish catalogs: " . $e->getMessage());
        }

        // Register Pre-Login Ban Listener & Presence Engine
        $this->getServer()->getPluginManager()->registerEvents(
            new AgentListener($this->serverName),
            $this
        );

        // Schedule Heartbeat Task (every 2 seconds = 40 ticks)
        $this->getScheduler()->scheduleRepeatingTask(
            new NodeHeartbeatTask($this->serverName, $this->serverType),
            40
        );

        // Schedule Command Poller Task (every 0.5 seconds = 10 ticks)
        $this->getScheduler()->scheduleRepeatingTask(
            new CommandPollerTask($this->serverName, $this->commandDispatcher),
            10
        );

        $this->getLogger()->info("FrostPanelAgent successfully initialized.");
    }

    public function getServerName(): string {
        return $this->serverName;
    }

    public function getServerType(): string {
        return $this->serverType;
    }
}
