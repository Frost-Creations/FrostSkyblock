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

namespace FrostNetwork\SkyblockCore\api\collection;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\collection\mining\CoalCollection;
use FrostNetwork\SkyblockCore\api\collection\mining\CobblestoneCollection;
use FrostNetwork\SkyblockCore\api\collection\mining\DiamondCollection;
use FrostNetwork\SkyblockCore\api\collection\mining\GoldCollection;
use FrostNetwork\SkyblockCore\api\collection\mining\IronCollection;
use FrostNetwork\SkyblockCore\api\collection\mining\RedstoneCollection;

class CollectionAPI extends BaseAPI
{
    public static array $collectionByItems = [];

    /** @var array<string, Collection[]> */
    private static array $collections = [];

    public static function init(): void
    {
        self::registerCollection('mining', new CobblestoneCollection());
        self::registerCollection('mining', new RedstoneCollection());
        self::registerCollection('mining', new CoalCollection());
        self::registerCollection('mining', new GoldCollection());
        self::registerCollection('mining', new IronCollection());
        self::registerCollection('mining', new DiamondCollection());
    }

    public static function registerCollection(string $type, Collection $collection): void
    {
        if (!isset(self::$collections[$type])) {
            self::$collections[$type] = [];
        }

        self::$collections[$type][] = $collection;

        foreach ($collection->getCollectionItems() as $item) {
            self::$collectionByItems[$item->getTypeId()] = $collection;
        }
    }

    public static function getCollectionType(string $type): array
    {
        return self::$collections[$type] ?? [];
    }

    public static function getCategoryByCollection(Collection $collection): string
    {
        foreach (self::$collections as $k => $v) {
            foreach ($v as $c) {
                if ($c->getName() === $collection->getName()) {
                    return $k;
                }
            }
        }

        return '';
    }

    public static function getAllCollections(): array
    {
        return self::$collections;
    }
}
