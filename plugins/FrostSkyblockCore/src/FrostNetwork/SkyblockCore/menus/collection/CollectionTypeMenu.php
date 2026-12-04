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

namespace FrostNetwork\SkyblockCore\menus\collection;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\collection\Collection;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class CollectionTypeMenu extends GUI
{
    public function __construct(public array $collections, private FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', '§mc§c§f§a§clcall');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $session = $this->player->getSession();

        /**
         * @var  $k
         * @var Collection  $v */
        foreach ($this->collections as $k => $v) {
            $lvl = $session->getCollectionLevel($v::getName());
            $count = $session->getCollectionCount($v::getName());

            if (0 === $count && 0 === $lvl) {
                $inv->addItem($this->getNotUnlockedItem($v));

                continue;
            }

            $item = clone $v::getItem();
            $item->getNamedTag()->setByte('collection_key', (int) $k);
            $item->setCustomName('§r§e'.$item->getName());
            if ($lvl === $v::getMaxLevel($v)) {
                $item->setLore([
                    "§r§7View all your §e{$item->getName()}§7 collection",
                    '§r§7progress and rewards!',
                ]);
            } else {
                $next = Utils::roman($lvl + 1);
                $lore = [
                    "§r§7View all your §e{$item->getName()}§7 collection",
                    '§r§7progress and rewards!',
                    '§r',
                    "§r§7Progress to {$v::getName()} {$next}: §e".number_format($count / $v::getNeededForLevel($lvl + 1) * 100, 2).'%',
                    '§r§7',
                    '§r§7Rewards:',
                ];

                if (0 === $lvl) {
                    $lore[] = "§r§g- {$item->getName()} Minion I";
                } else {
                    foreach ($v::getRewardsAsString($v::getUnlockRecipes()[$lvl + 1]) as $string) {
                        $lore[] = "§r§g- {$string}";
                    }
                }

                $item->setLore($lore);
            }

            $inv->addItem($item);
        }
    }

    public function getNotUnlockedItem(Collection $collection): Item
    {
        $item = API::getItem(CustomItemIds::LOCK);
        $item->setCustomName("§r§c{$collection->getName()}");
        $item->setLore([
            '§r§7Find this item to add it to your',
            '§r§7collection and unlock collection',
            '§r§7rewards!',
        ]);

        return $item;
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $player = $transaction->getPlayer();
        $clicked = $transaction->getItemClicked();
        $slot = $transaction->getAction()->getSlot();

        $key = $clicked->getNamedTag()->getByte('collection_key', -1);

        if (-1 !== $key) {
            if (isset($this->collections[$key])) {
                new CollectionViewMenu($player, $this->collections[$key]);
            }
        }

        return $transaction->discard();
    }
}
