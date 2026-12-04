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

namespace FrostNetwork\SkyblockCore\api\moderation;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;

class ModerationAPI extends BaseAPI
{
    /**
     * Mute a player permanently.
     */
    public static function mute(string $playerUUID, string $staffName, string $reason = ''): bool
    {
        $key = "moderation:mute:{$playerUUID}";
        $data = [
            'uuid' => $playerUUID,
            'staff' => $staffName,
            'reason' => $reason,
            'muted_at' => time(),
            'type' => 'permanent',
        ];
        self::getDatabase()->set($key, json_encode($data));

        return true;
    }

    /**
     * Temporarily mute a player.
     */
    public static function tempMute(string $playerUUID, string $staffName, int $durationSeconds, string $reason = ''): bool
    {
        $key = "moderation:mute:{$playerUUID}";
        $data = [
            'uuid' => $playerUUID,
            'staff' => $staffName,
            'reason' => $reason,
            'muted_at' => time(),
            'expires_at' => time() + $durationSeconds,
            'type' => 'temporary',
            'duration' => $durationSeconds,
        ];
        self::getDatabase()->set($key, json_encode($data));

        return true;
    }

    /**
     * Unmute a player.
     */
    public static function unmute(string $playerUUID): bool
    {
        $key = "moderation:mute:{$playerUUID}";
        self::getDatabase()->delete($key);

        return true;
    }

    /**
     * Check if player is muted.
     */
    public static function isMuted(string $playerUUID): bool
    {
        $key = "moderation:mute:{$playerUUID}";
        $data = self::getDatabase()->get($key);

        if (null === $data) {
            return false;
        }

        $muteData = json_decode($data, true);

        if ('temporary' === $muteData['type'] && isset($muteData['expires_at'])) {
            if (time() >= $muteData['expires_at']) {
                self::getDatabase()->delete($key);

                return false;
            }
        }

        return true;
    }

    /**
     * Get mute information.
     */
    public static function getMuteInfo(string $playerUUID): ?array
    {
        $key = "moderation:mute:{$playerUUID}";
        $data = self::getDatabase()->get($key);

        if (null === $data) {
            return null;
        }

        return json_decode($data, true);
    }

    /**
     * Ban a player permanently.
     */
    public static function ban(string $playerUUID, string $playerName, string $staffName, string $reason = ''): bool
    {
        $key = "moderation:ban:{$playerUUID}";
        $data = [
            'uuid' => $playerUUID,
            'name' => $playerName,
            'staff' => $staffName,
            'reason' => $reason,
            'banned_at' => time(),
            'type' => 'permanent',
        ];
        self::getDatabase()->set($key, json_encode($data));

        return true;
    }

    /**
     * Temporarily ban a player.
     */
    public static function tempBan(string $playerUUID, string $playerName, string $staffName, int $durationSeconds, string $reason = ''): bool
    {
        $key = "moderation:ban:{$playerUUID}";
        $data = [
            'uuid' => $playerUUID,
            'name' => $playerName,
            'staff' => $staffName,
            'reason' => $reason,
            'banned_at' => time(),
            'expires_at' => time() + $durationSeconds,
            'type' => 'temporary',
            'duration' => $durationSeconds,
        ];
        self::getDatabase()->set($key, json_encode($data));

        return true;
    }

    /**
     * Unban a player.
     */
    public static function unban(string $playerUUID): bool
    {
        $key = "moderation:ban:{$playerUUID}";
        self::getDatabase()->delete($key);

        return true;
    }

    /**
     * Check if player is banned.
     */
    public static function isBanned(string $playerUUID): bool
    {
        $key = "moderation:ban:{$playerUUID}";
        $data = self::getDatabase()->get($key);

        if (null === $data) {
            return false;
        }

        $banData = json_decode($data, true);

        if ('temporary' === $banData['type'] && isset($banData['expires_at'])) {
            if (time() >= $banData['expires_at']) {
                self::getDatabase()->delete($key);

                return false;
            }
        }

        return true;
    }

    /**
     * Get ban information.
     */
    public static function getBanInfo(string $playerUUID): ?array
    {
        $key = "moderation:ban:{$playerUUID}";
        $data = self::getDatabase()->get($key);

        if (null === $data) {
            return null;
        }

        return json_decode($data, true);
    }

    /**
     * Broadcast moderation action to all staff.
     */
    public static function broadcastToStaff(string $message): void
    {
        foreach (self::getServer()->getOnlinePlayers() as $player) {
            if ($player instanceof FrostPlayer && null !== $player->getSession()) {
                $rank = $player->getSession()->getRank();
                if (null !== $rank && in_array(strtolower($rank->getName()), ['trial', 'helper', 'mod', 'admin', 'owner'], true)) {
                    $player->sendMessage($message);
                }
            }
        }
    }

    /**
     * Format duration into human-readable format.
     */
    public static function formatDuration(int $seconds): string
    {
        $units = [
            'day' => 86400,
            'hour' => 3600,
            'minute' => 60,
            'second' => 1,
        ];

        $parts = [];
        foreach ($units as $unit => $value) {
            if ($seconds >= $value) {
                $count = (int) ($seconds / $value);
                $seconds %= $value;
                $parts[] = $count.($count > 1 ? ' '.$unit.'s' : ' '.$unit);
            }
        }

        return implode(', ', $parts) ?: '0 seconds';
    }

    /**
     * Parse duration from string (e.g., "1d", "2h", "30m").
     */
    public static function parseDuration(string $durationStr): ?int
    {
        $matches = [];
        if (!preg_match('/^(\d+)([dhms])$/', strtolower($durationStr), $matches)) {
            return null;
        }

        $amount = (int) $matches[1];
        $unit = $matches[2];

        $multipliers = [
            'd' => 86400,
            'h' => 3600,
            'm' => 60,
            's' => 1,
        ];

        return $amount * ($multipliers[$unit] ?? 1);
    }

    /**
     * Get all active mutes.
     */
    public static function getAllMutes(): array
    {
        $mutes = [];
        $pattern = 'moderation:mute:*';
        $keys = self::getDatabase()->getRedis()->keys($pattern);

        foreach ($keys as $key) {
            $data = self::getDatabase()->get($key);
            if (null !== $data) {
                $muteData = json_decode($data, true);
                if ('temporary' === $muteData['type'] && isset($muteData['expires_at'])) {
                    if (time() >= $muteData['expires_at']) {
                        self::getDatabase()->delete($key);

                        continue;
                    }
                }
                $mutes[] = $muteData;
            }
        }

        return $mutes;
    }

    /**
     * Get all active bans.
     */
    public static function getAllBans(): array
    {
        $bans = [];
        $pattern = 'moderation:ban:*';
        $keys = self::getDatabase()->getRedis()->keys($pattern);

        foreach ($keys as $key) {
            $data = self::getDatabase()->get($key);
            if (null !== $data) {
                $banData = json_decode($data, true);
                if ('temporary' === $banData['type'] && isset($banData['expires_at'])) {
                    if (time() >= $banData['expires_at']) {
                        self::getDatabase()->delete($key);

                        continue;
                    }
                }
                $bans[] = $banData;
            }
        }

        return $bans;
    }
}
