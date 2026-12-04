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

namespace FrostNetwork\SkyblockCore\api\reforge;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\AwkwardReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\DeadlyReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\FineReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\GrandReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\HastyReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\NeatReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\OddReforge as BowsOddReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\RapidReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\RichReforge as BowsRichReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Bows\UnrealReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\EpicReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\FairReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\GentleReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\HeroicReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\LegendaryReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\OddReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\RichReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\SharpReforge;
use FrostNetwork\SkyblockCore\api\reforge\Type\Swords\SpicyReforge;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\utils\Interface\ReforgeInterface;
use pocketmine\item\Item;

class ReforgeAPI extends BaseAPI
{
    private const TAG_REFORGE = 'skyblock_reforge';

    /** @var array<string, ReforgeInterface> */
    private static array $reforges = [];

    public static function init(): void
    {
        self::register(new FairReforge());
        self::register(new EpicReforge());
        self::register(new GentleReforge());
        self::register(new HeroicReforge());
        self::register(new LegendaryReforge());
        self::register(new OddReforge());
        self::register(new RichReforge());
        self::register(new SharpReforge());
        self::register(new SpicyReforge());
        self::register(new AwkwardReforge());
        self::register(new DeadlyReforge());
        self::register(new FineReforge());
        self::register(new GrandReforge());
        self::register(new HastyReforge());
        self::register(new NeatReforge());
        self::register(new BowsOddReforge());
        self::register(new RapidReforge());
        self::register(new BowsRichReforge());
        self::register(new UnrealReforge());
    }

    public static function register(ReforgeInterface $reforge): void
    {
        if (array_key_exists($reforge->getId(), self::$reforges)) {
            throw new \InvalidArgumentException("Reforge with id '{$reforge->getId()}' is already registered.");
        }

        self::$reforges[$reforge->getId()] = $reforge;
    }

    public static function get(string $id): ?ReforgeInterface
    {
        return self::$reforges[$id] ?? null;
    }

    public static function getRandomReforge(FrostItem $item): ?ReforgeInterface
    {
        $reforges = self::getReforgesForItem($item);

        if ([] === $reforges) {
            return null;
        }

        $currentReforge = self::getReforge($item);
        $key = array_rand($reforges);
        $randomReforge = $reforges[$key];

        if (null !== $currentReforge && $currentReforge->getId() === $randomReforge->getId()) {
            return self::getRandomReforge($item);
        }

        return $randomReforge;
    }

    public static function getReforgesForItem(FrostItem $item): array
    {
        $itemTags = $item->getEnchantmentTags();
        $matches = [];

        foreach (self::$reforges as $reforge) {
            $reforgeTypes = $reforge->getType();

            if (!empty(array_intersect($reforgeTypes, $itemTags))) {
                $matches[] = $reforge;
            }
        }

        return $matches;
    }

    public static function addReforge(FrostItem $item, ReforgeInterface $reforge): void
    {
        if ($old = self::getReforge($item)) {
            $old->remove($item);
        }

        $item->getNamedTag()->setString(self::TAG_REFORGE, $reforge->getId());
        $reforge->apply($item);
    }

    public static function getCost(FrostItem $item): int
    {
        $rareity = $item->getRarity();
        $cost = 0;

        switch ($rareity) {
            case ItemRarity::COMMON:
                $cost = 250;

                break;

            case ItemRarity::UNCOMMON:
                $cost = 500;

                break;

            case ItemRarity::RARE:
                $cost = 1000;

                break;

            case ItemRarity::EPIC:
                $cost = 2500;

                break;

            case ItemRarity::LEGENDERY:
                $cost = 5000;

                break;
        }

        return $cost;
    }

    public static function getReforge(Item $item): ?ReforgeInterface
    {
        $id = $item->getNamedTag()->getString(self::TAG_REFORGE, '');

        return '' !== $id ? self::get($id) : null;
    }

    public static function hasReforge(Item $item): bool
    {
        return null !== $item->getNamedTag()->getTag(self::TAG_REFORGE);
    }
}
