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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys;

use FrostNetwork\SkyblockCore\Main;

final class Settings
{
    private static Settings $globalSettings;

    /**
     * @var ?Settings[]
     *
     * @phpstan-var array<string, ?Settings>
     */
    private static array $settingsCache = [];

    private bool $debugMode;

    private bool $mobNaturalDespawning;

    private bool $mobGriefing;

    /**
     * @param mixed[] $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    private function __construct(array $data)
    {
        $this->debugMode = $this->getPropertyBool($data, 'debug-mode', false);
        $this->mobNaturalDespawning = $this->getPropertyBool($data, 'mob-natural-despawning', true);
        $this->mobGriefing = $this->getPropertyBool($data, 'mob-griefing', true);
    }

    public static function init(): void
    {
        self::$globalSettings = self::initSettings(Main::getInstance()->getDataFolder().'config.yml');
    }

    public static function getGlobalSettings(): Settings
    {
        return self::$globalSettings;
    }

    public static function getSettings(string $worldFolderName): Settings
    {
        if (\array_key_exists($worldFolderName, self::$settingsCache)) {
            return self::$settingsCache[$worldFolderName] ?? self::$globalSettings;
        }

        self::$settingsCache[$worldFolderName] = null;

        return self::$globalSettings;
    }

    public function isDebugModeEnabled(): bool
    {
        return $this->debugMode;
    }

    public function isMobNaturalDespawningEnabled(): bool
    {
        return $this->mobNaturalDespawning;
    }

    public function isMobGriefingEnabled(): bool
    {
        return $this->mobGriefing;
    }

    private static function initSettings(string $path): Settings
    {
        if (!\file_exists($path) || ($contents = \yaml_parse_file($path)) === false || !\is_array($contents)) {
            throw new \InvalidArgumentException("Settings file {$path} doesn't exist or is invalid");
        }

        return new Settings($contents);
    }

    /**
     * @param mixed[] $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    private function getPropertyBool(array $data, string $variable, bool $defaultValue): bool
    {
        if (\array_key_exists($variable, $data)) {
            return (bool) $data[$variable];
        }

        return $defaultValue;
    }
}
