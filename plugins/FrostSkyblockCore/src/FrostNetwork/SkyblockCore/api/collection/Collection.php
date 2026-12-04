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

use FrostNetwork\SkyblockCore\api\skills\CombatSkill;
use FrostNetwork\SkyblockCore\api\skills\FarmingSkill;
use FrostNetwork\SkyblockCore\api\skills\FishingSkill;
use FrostNetwork\SkyblockCore\api\skills\ForagingSkill;
use FrostNetwork\SkyblockCore\api\skills\MiningSkill;
use FrostNetwork\SkyblockCore\api\trades\Trade;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\perfect\PerfectHelmet;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\item\Item;
use pocketmine\world\sound\XpLevelUpSound;

abstract class Collection
{
    abstract public static function getItem(): Item;

    public static function getCollectionItems(): array
    {
        return [static::getItem()];
    }

    abstract public static function onLevelUp(FrostPlayer $player, int $oldLevel, int $newLevel): void;

    abstract public static function getUnlockRecipes(): array;

    abstract public static function getName(): string;

    public static function levelUp(FrostPlayer $player, Collection $collection): void
    {
        $s = $player->getSession();
        $lvl = $s->getCollectionLevel($collection::getName());

        $player->getWorld()->addSound($player->getPosition(), new XpLevelUpSound(30), [$player]);

        $s->setCollectionLevel($collection::getName(), $lvl + 1);
        $s->setCollectionCount($collection::getName(), $s->getCollectionCount($collection::getName()) - $collection::getNeededForLevel($lvl + 1));

        $collection::onLevelUp($player, $lvl, $lvl + 1);

        $rewards = $collection::getUnlockRecipes()[$lvl + 1];
        $lines = [];

        $lines[] = '§r§e'.str_repeat('-', 25);
        $lines[] = '§r§l§6COLLECTION LEVEL UP §r§e'.$collection::getName().' '.Utils::roman($lvl + 1);
        $lines[] = '§r';
        $lines[] = '§r§l§aREWARDS';

        if (0 === $lvl) {
            $lines[] = '§r§g- '.$collection->getName().' Minion I';
        } else {
            foreach ($collection::getRewardsAsString($collection::getUnlockRecipes()[$lvl + 1]) as $string) {
                $lines[] = "§r§g- {$string}";
            }
        }

        $lines[] = '§r§e'.str_repeat('-', 25);

        $player->sendMessage(implode("\n", $lines));

        if (!is_array($rewards)) {
            $rewards = [$rewards];
        }

        foreach ($rewards as $item) {
            if ($item instanceof Item) {
                $s->unlockRecipe($item->getVanillaName());

                if ($item instanceof HastePotion) {
                    array_map([$s, 'unlockRecipe'], ['haste_1', 'haste_2', 'haste_3', 'haste_4', 'haste_potion']);
                }

                if ($item instanceof PerfectHelmet) {
                    for ($i = 1; $i <= 13; ++$i) {
                        $s->unlockRecipe("perfect_{$i}_helmet");
                        $s->unlockRecipe("perfect_{$i}_chestplate");
                        $s->unlockRecipe("perfect_{$i}_leggings");
                        $s->unlockRecipe("perfect_{$i}_boots");
                    }
                }
            }

            if ($item instanceof Trade) {
                $s->unlockTrade($item->getId());
            }

            if (is_string($item)) {
                $s->unlockRecipe($item);
                $amount = (int) preg_replace('/[^0-9]/', '', $item);
                $skill = match (true) {
                    str_contains('Mining', $item) => MiningSkill::id(),
                    str_contains('Combat', $item) => CombatSkill::id(),
                    str_contains('Fishing', $item) => FishingSkill::id(),
                    str_contains('Foraging', $item) => ForagingSkill::id(),
                    str_contains('Farming', $item) => FarmingSkill::id(),
                    default => null,
                };

                if (null === $skill) {
                    continue;
                }

                $s->increaseSkillXp($skill, $amount);
            }
        }
    }

    public static function getRewardsAsString(array|Item|Trade $rewards): array
    {
        if ($rewards instanceof Item) {
            return [$rewards->getCustomName().'§r§7 Recipe'];
        }

        if ($rewards instanceof Trade) {
            return [$rewards->getId().' Trade'];
        }

        $s = [];
        foreach ($rewards as $reward) {
            if ($reward instanceof Item) {
                $s[] = $reward->getCustomName().'§r§7 Recipe';
            } else {
                $s[] = $reward;
            }
        }

        return $s;
    }

    public static function getMaxLevel(Collection $collection): int
    {
        return sizeof($collection::getUnlockRecipes());
    }

    public static function getNeededForLevel(int $lvl): int
    {
        return match ($lvl) {
            1 => 50,
            2 => 100,
            3 => 250,
            4 => 1000,
            5 => 5000,
            6 => 15000,
            7 => 30000,
            8 => 50000,
            9 => 100000,
            10 => 250000,
            11 => 500000,
            12 => 1000000,
        };
    }
}
