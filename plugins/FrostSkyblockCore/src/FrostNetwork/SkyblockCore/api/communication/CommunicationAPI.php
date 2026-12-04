<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\api\communication;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\travels\FastTravel;
use pocketmine\lang\Translatable;
use pocketmine\scheduler\ClosureTask;

class CommunicationAPI extends BaseAPI
{
    public const SEND = 0;
    public const SUCCESS = 1;
    public const ERROR = 2;
    public const INFO = 3;
    public const WARNING = 4;

    private const SERVER_QUEUE = 'communication:server_messages';
    private const PLAYER_QUEUE = 'communication:player_messages';

    private static array $servers;

    public static array $hubServers = ["mini7"];

    public static function init(): void
    {
        self::getDatabase()->getRedis()->del(self::SERVER_QUEUE);
        self::getDatabase()->getRedis()->del(self::PLAYER_QUEUE);

        $scheduler = self::getSource()->getScheduler();

        $scheduler->scheduleRepeatingTask(
            new ClosureTask(fn () => self::pollServerQueue()),
            20 
        );

        $scheduler->scheduleRepeatingTask(
            new ClosureTask(fn () => self::pollPlayerQueue()),
            20
        );

        self::$servers = [
            "island" => ["ip" => "localhost", "port" => 19134],
            "mini7" => ["ip" => "localhost", "port" => 19133],
        ];
    }

    public static function getServers(string $name): array {
        return self::$servers[$name];
    }

    public static function sendMessageToServer(string|Translatable $message, FrostPlayer $sender): void
    {
        $message = $message instanceof Translatable ? $message->getText() : $message;

        $format = str_replace(
            ['&', '{player}'],
            ['§', $sender->getName()],
            $sender->getSession()->getRank()->getChatFormat()
        );

        $payload = [
            'from' => API::getServerName(),
            'message' => str_replace('§', '', $message),
            'format' => $format,
        ];

        self::getDatabase()->getRedis()->rPush(
            self::SERVER_QUEUE,
            json_encode($payload, JSON_THROW_ON_ERROR)
        );
    }

    public static function sendMessageToPlayer(string $messageKey, string $playerName, array $placeholders = [], int $type = self::SEND): void
    {
        $player = self::getServer()->getPlayerExact($playerName);

        if ($player instanceof FrostPlayer) {
            self::dispatchLocalMessage($player, $messageKey, $placeholders, $type);
            return;
        }

        $payload = [
            'from' => API::getServerName(),
            'player' => $playerName,
            'message' => $messageKey,
            'placeholders' => $placeholders,
            'type' => $type,
        ];

        self::getDatabase()->getRedis()->rPush(self::PLAYER_QUEUE, json_encode($payload, JSON_THROW_ON_ERROR));
    }

    public static function getOnlinePlayersList(): array
    {
        return self::getDatabase()->getRedis()->sMembers('online:online_players');
    }

    public static function isOnline(string $playerName): bool
    {
        return in_array($playerName, self::getOnlinePlayersList(), true);
    }

    public static function setPlayerWarp(FrostPlayer $player, string $warp): void
    {
        self::getDatabase()->set(
            'warp:hub.'.$player->getUniqueId()->toString(),
            $warp
        );
    }

    public static function warpPlayer(FrostPlayer $player): void
    {
        $key = 'warp:hub.'.$player->getUniqueId()->toString();
        $warp = self::getDatabase()->get($key);

        if (null !== $warp) {
            FastTravel::teleportToArea($player, (string) $warp);
            self::getDatabase()->delete($key);
        } else {
            $world = self::getServer()->getWorldManager()->getDefaultWorld();
            if ($world !== null) {
                $player->teleport($world->getSpawnLocation());
            }
        }
    }

    public static function kickCoopPlayer(string $uuid): void {
       self::getDatabase()->getRedis()->sAdd("coop:kick", $uuid);
    }

    public static function isCoopKick(string $uuid): bool {
        $array = self::getDatabase()->getRedis()->smembers("coop:kick");
        return in_array($uuid, $array, true);
    }

    public static function removeCoopKick(string $uuid): void {
        self::getDatabase()->getRedis()->sRem("coop:kick", $uuid);
    }

    private static function pollServerQueue(): void
    {
        $redis = self::getDatabase()->getRedis();

        while (($data = $redis->lPop(self::SERVER_QUEUE)) !== false && $data !== null) {
            
            $message = json_decode($data, true);
            if (!is_array($message)) {
                continue;
            }

            if (($message['from'] ?? null) === API::getServerName()) {
                continue;
            }

            self::broadcastMessage($message);
        }
    }

    private static function pollPlayerQueue(): void
    {
        $redis = self::getDatabase()->getRedis();

        while (($data = $redis->lPop(self::PLAYER_QUEUE)) !== false && $data !== null) {

            $msg = json_decode($data, true);
            if (!is_array($msg)) {
                continue;
            }

            $player = self::getServer()->getPlayerExact($msg['player'] ?? '');
            

            if (!$player instanceof FrostPlayer) {
                continue;
            }

            self::dispatchLocalMessage(
                $player,
                $msg['message'],
                $msg['placeholders'] ?? [],
                $msg['type'] ?? self::SEND
            );
        }
    }

    private static function broadcastMessage(array $message): void
    {
        foreach (self::getServer()->getOnlinePlayers() as $player) {
            if ($player instanceof FrostPlayer) {
                self::sendFormattedChat($player, $message);
            }
        }
    }

    private static function sendFormattedChat(FrostPlayer $player, array $message): void
    {
        if (!isset($message['message'], $message['format'])) {
            return;
        }
        $player->sendMessage(' '.$message['format'].$message['message']);
    }

    private static function dispatchLocalMessage(FrostPlayer $player, string $key, array $placeholders, int $type): void
    {
        match ($type) {
            self::SUCCESS => MessageAPI::sendSuccess($player, $key, $placeholders),
            self::ERROR => MessageAPI::sendError($player, $key, $placeholders),
            self::INFO => MessageAPI::sendInfo($player, $key, $placeholders),
            self::WARNING => MessageAPI::sendWarning($player, $key, $placeholders),
            default => MessageAPI::send($player, $key, $placeholders),
        };
    }
}