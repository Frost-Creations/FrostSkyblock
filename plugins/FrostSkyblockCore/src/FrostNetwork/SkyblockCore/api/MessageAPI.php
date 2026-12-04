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

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\player\Player;

final class MessageAPI extends BaseAPI
{
    private const SUCCESS_PREFIX = ' §r';
    private const ERROR_PREFIX = ' §r';
    private const INFO_PREFIX = ' §r';
    private const WARNING_PREFIX = ' §r';

    private static array $messageCache = [];

    public static function send(FrostPlayer|Player $player, string $messageKey, array $placeholders = []): void
    {
        $message = self::getMessage($player, $messageKey, $placeholders);
        $player->sendMessage($message);
    }

    public static function sendSuccess(FrostPlayer|Player $player, string $messageKey, array $placeholders = []): void
    {
        $message = self::SUCCESS_PREFIX.self::getMessage($player, $messageKey, $placeholders);
        $player->sendMessage($message);
    }

    public static function sendError(FrostPlayer|Player $player, string $messageKey, array $placeholders = []): void
    {
        $message = self::ERROR_PREFIX.self::getMessage($player, $messageKey, $placeholders);
        $player->sendMessage($message);
    }

    public static function sendInfo(FrostPlayer|Player $player, string $messageKey, array $placeholders = []): void
    {
        $message = self::INFO_PREFIX.self::getMessage($player, $messageKey, $placeholders);
        $player->sendMessage($message);
    }

    public static function sendWarning(FrostPlayer|Player $player, string $messageKey, array $placeholders = []): void
    {
        $message = self::WARNING_PREFIX.self::getMessage($player, $messageKey, $placeholders);
        $player->sendMessage($message);
    }

    public static function getMessage(FrostPlayer|Player $player, string $messageKey, array $placeholders = []): string
    {
        $cacheKey = ($player instanceof FrostPlayer ? $player->getPlayerLanguage() : 'English').'.'.$messageKey;

        if (!isset(self::$messageCache[$cacheKey])) {
            if ($player instanceof FrostPlayer) {
                self::$messageCache[$cacheKey] = LanguageAPI::translate($player, $messageKey, $placeholders);
            }
        }

        $message = self::$messageCache[$cacheKey];
        if (!is_string($message)) {
            return $messageKey;
        }

        foreach ($placeholders as $key => $value) {
            $message = str_replace($key, (string) $value, $message);
        }

        return $message;
    }

    public static function clearCache(): void
    {
        self::$messageCache = [];
    }

    public static function formatNumber(float|int $number): string
    {
        if ($number >= 1_000_000_000) {
            return number_format($number / 1_000_000_000, 2).'B';
        }
        if ($number >= 1_000_000) {
            return number_format($number / 1_000_000, 2).'M';
        }
        if ($number >= 1_000) {
            return number_format($number / 1_000, 2).'K';
        }

        return number_format($number);
    }
}
