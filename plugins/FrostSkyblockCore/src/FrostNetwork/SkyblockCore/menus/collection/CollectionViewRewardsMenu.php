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

use FrostNetwork\SkyblockCore\api\collection\Collection;
use FrostNetwork\SkyblockCore\api\trades\Trade;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class CollectionViewRewardsMenu extends GUI
{
    private array $freeSlots = [22, 23, 21, 24, 20, 25, 19, 26, 18, 17, 27];

    public function __construct(private FrostPlayer $player, private Collection $collection, private array $rewards)
    {
        parent::__construct($player, 'DoubleChest', 'Collection');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        foreach ($this->rewards as $k => $reward) {
            if ($reward instanceof Item) {
                $inv->setItem($this->freeSlots[$k], $reward);
            } elseif ($reward instanceof Trade) {
                $inv->setItem($this->freeSlots[$k], $reward->getViewItem());
            } else {
                $item = VanillaItems::WRITTEN_BOOK();
                $item->setCustomName('§r§a'.$reward);
                $inv->setItem($this->freeSlots[$k], $item);
            }
        }

        $session = $this->player->getSession();

        $v = $this->collection;
        $lvl = $session->getCollectionLevel($v->getName());
        $count = $session->getCollectionCount($v->getName());

        $item = clone $v->getItem();
        $item->setCustomName('§r§e'.$item->getName());
        if ($lvl === $v->getMaxLevel($v)) {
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
                "§r§7Progress to {$v->getName()} {$next}: §e".number_format($count / $v::getNeededForLevel($lvl + 1) * 100, 2).'%',
                '§r§7',
                '§r§7Rewards:',
            ];

            if (0 === $lvl) {
                $lore[] = "§r§g- {$item->getName()} Minion I";
            } else {
                foreach ($v::getRewardsAsString($v->getUnlockRecipes()[$lvl + 1]) as $string) {
                    $lore[] = "§r§g- {$string}";
                }
            }

            $item->setLore($lore);
        }
        $inv->setItem(4, $item);

        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));
        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo Back')->setLore(["§r§7To {$this->collection->getName()} collection"]));

        foreach ($inv->getContents(true) as $k => $c) {
            if ($c->isNull()) {
                $inv->setItem($k, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::GRAY())->asItem()->setCustomName(' '));
            }
        }
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $player = $transaction->getPlayer();
        $slot = $transaction->getAction()->getSlot();

        if (49 === $slot) {
            $player->removeCurrentWindow();
        }

        if (48 === $slot) {
            new CollectionViewMenu($player, $this->collection);
        }

        return $transaction->discard();
    }
}
