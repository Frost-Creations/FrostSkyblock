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

namespace FrostNetwork\SkyblockCore\api\enchantment\encs;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostItem;
use pocketmine\crafting\FurnaceType;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Event;
use pocketmine\item\enchantment\ItemFlags;
use pocketmine\Server;

class AutoSmelterEnchantment extends FrostEnchantment
{
    public function __construct(string $name, int $rarity, int $primaryItemFlags, int $secondaryItemFlags, int $maxLevel, private int $id)
    {
        parent::__construct($name, $rarity, ItemFlags::ALL, ItemFlags::NONE, $maxLevel);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCostPerLevel(): int
    {
        return 10;
    }

    public function updateItem(FrostItem $item, int $level, int $oldLevel): FrostItem
    {
        return $item;
    }

    public function getDescription(int $level): array
    {
        return [
            '§r§7Automatically smelts broken blocks',
            '§r§7into their smelted form.',
        ];
    }

    public function Reaction(FrostPlayer $player, Event $event): void
    {
        if ($event instanceof BlockBreakEvent) {
            $originalDrops = $event->getDrops();
            $modifiedDrops = [];

            foreach ($originalDrops as $drop) {
                $recipe = Server::getInstance()->getCraftingManager()->getFurnaceRecipeManager(FurnaceType::FURNACE)->match($drop);
                $finalDrop = $recipe ? $recipe->getResult() : $drop;

                $finalDrop->getNamedTag()->setByte('collection_drop', 1);
                $modifiedDrops[] = $finalDrop;
            }

            if ($player->getSession()->getAutoInv()) {
                foreach ($modifiedDrops as $drop) {
                    API::giveItemsToPlayer($player, $drop, false, true);
                }
                $event->setDrops([]);
            } else {
                $event->setDrops($modifiedDrops);
            }
        }
    }
}
