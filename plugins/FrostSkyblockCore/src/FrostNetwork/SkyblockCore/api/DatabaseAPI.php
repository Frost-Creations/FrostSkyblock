<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
 *  Copyright (c) 2026-2027 FrostNetwork
 *  Created by FrostTeam.
 *
 *  This file is part of FrostCoreV2 and is protected by copyright law.
 *  Unauthorized reproduction, distribution, or modification of this file
 *  or any part of FrostNetwork software is strictly prohibited and may result
 *  in severe civil and criminal penalties.
 *
 *  By using this software, you agree to the terms and conditions outlined in the EULA.
 *  If you do not agree to these terms, you must not use this software.
 */

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\api;

use RedisClient\Client\Version\RedisClient6x0;
use RedisClient\ClientFactory;

class DatabaseAPI extends BaseAPI
{
    private RedisClient6x0 $redis;

    /**
     * Database constructor.
     * Connects to Redis using RedisClient6x0.
     */
    public function __construct(string $host = '127.0.0.1', int $port = 6379)
    {
        $this->redis = ClientFactory::create([
            'server' => "{$host}:{$port}",
            'timeout' => 2.0,
            'version' => '6.0',
        ]);
    }

    /**
     * Set a value in Redis.
     *
     * @param mixed $value
     */
    public function set(string $key, $value): void
    {
        TimingsAPI::$databaseAPI->startTiming();
        $this->redis->set($key, $value);
        TimingsAPI::$databaseAPI->stopTiming();
    }

    public function getRedis(): RedisClient6x0
    {
        TimingsAPI::$databaseAPI->startTiming();
        $redis = $this->redis;
        TimingsAPI::$databaseAPI->stopTiming();

        return $redis;
    }

    /**
     * Get a value from Redis.
     *
     * @noinspection PhpMixedReturnTypeCanBeReducedInspection
     */
    public function get(string $key): mixed
    {
        TimingsAPI::$databaseAPI->startTiming();

        return $this->redis->get($key);
        TimingsAPI::$databaseAPI->stopTiming();
    }

    /**
     * Delete a key from Redis.
     */
    public function delete(string $key): void
    {
        TimingsAPI::$databaseAPI->startTiming();
        $this->redis->del($key);
        TimingsAPI::$databaseAPI->stopTiming();
    }
}
