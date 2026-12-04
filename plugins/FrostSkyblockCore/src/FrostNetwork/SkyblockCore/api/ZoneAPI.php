<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

use FrostNetwork\SkyblockCore\caches\Zone;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;

class ZoneAPI extends BaseAPI
{
    /** @var array<string, Zone> */
    private static array $zones = [];

    /** @var array<string, Vector3> */
    private static array $pos1Selection = [];

    /** @var array<string, Vector3> */
    private static array $pos2Selection = [];

    public static function init(): void
    {
        self::loadZones();
    }

    public static function loadZones(): void
    {
        $filePath = Main::getInstance()->getDataFolder() . 'zones.json';
        if (!file_exists($filePath)) {
            file_put_contents($filePath, json_encode([], JSON_PRETTY_PRINT));
        }

        $content = file_get_contents($filePath);
        $data = json_decode((string) $content, true);

        self::$zones = [];
        if (is_array($data)) {
            foreach ($data as $name => $zoneData) {
                if (is_array($zoneData)) {
                    self::$zones[strtolower((string) $name)] = Zone::fromJson($zoneData);
                }
            }
        }
    }

    public static function saveZones(): void
    {
        $filePath = Main::getInstance()->getDataFolder() . 'zones.json';
        $data = [];
        foreach (self::$zones as $zone) {
            $data[$zone->name] = $zone->jsonSerialize();
        }

        file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    public static function getZone(string $name): ?Zone
    {
        return self::$zones[strtolower($name)] ?? null;
    }

    /**
     * @return array<string, Zone>
     */
    public static function getZones(): array
    {
        return self::$zones;
    }

    public static function setZone(Zone $zone): void
    {
        self::$zones[strtolower($zone->name)] = $zone;
        self::saveZones();
    }

    public static function deleteZone(string $name): void
    {
        unset(self::$zones[strtolower($name)]);
        self::saveZones();
    }

    public static function setPos1(FrostPlayer $player, Vector3 $pos): void
    {
        self::$pos1Selection[$player->getUniqueId()->toString()] = $pos;
    }

    public static function setPos2(FrostPlayer $player, Vector3 $pos): void
    {
        self::$pos2Selection[$player->getUniqueId()->toString()] = $pos;
    }

    public static function getPos1(FrostPlayer $player): ?Vector3
    {
        return self::$pos1Selection[$player->getUniqueId()->toString()] ?? null;
    }

    public static function getPos2(FrostPlayer $player): ?Vector3
    {
        return self::$pos2Selection[$player->getUniqueId()->toString()] ?? null;
    }

    public static function giveSelectionWand(FrostPlayer $player): void
    {
        $wand = API::getItem('wooden_axe');
        if (null === $wand) {
            return;
        }
        $wand->setCustomName('§r§a§lZone Selection Wand');
        $wand->setLore([
            '§r§7Left-Click a block to set Pos1',
            '§r§7Right-Click a block to set Pos2',
            '§r§eRun /setzone when both positions are set!',
        ]);
        $wand->getNamedTag()->setString('zone_wand', 'true');

        API::giveItemsToPlayer($player, $wand, false);
    }
}
