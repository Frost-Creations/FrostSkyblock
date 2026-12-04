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
use FrostNetwork\SkyblockCore\api\collection\CollectionAPI;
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

class CollectionViewMenu extends GUI
{
    public function __construct(private FrostPlayer $player, private Collection $collection)
    {
        parent::__construct($player, 'DoubleChest', 'Collection');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $fillSlots = array_merge(range(17, 26), range(27, 29));
        $session = $this->player->getSession();
        $lvl = $session->getCollectionLevel($this->collection->getName());
        $count = $session->getCollectionCount($this->collection->getName());

        foreach ($this->collection->getUnlockRecipes() as $k => $v) {
            $current = $k;
            $item = VanillaBlocks::STAINED_GLASS_PANE()->setColor($lvl >= $current ? DyeColor::GREEN() : ($current === $lvl + 1 ? DyeColor::YELLOW() : DyeColor::RED()))->asItem();
            $color = ($lvl > $current ? '§a' : ($lvl < $current ? '§c' : '§e'));
            $colorLore = $lvl > $current ? '§a' : '§e';
            $item->getNamedTag()->setByte('collection_index', $k);
            $item->setCustomName("§r{$color}".$this->collection->getName().' '.Utils::roman($current));
            $lore = [
                '§r',
                '§r§7Progress: '.$colorLore.number_format($count / $this->collection::getNeededForLevel($current) * 100, 2).'%',
                '§r§7(§e'.number_format($count).'§6/§e'.number_format($this->collection::getNeededForLevel($current)).'§7)',
                '§r§7',
                '§r§7Rewards:',
            ];

            if (18 === $fillSlots[$k]) {
                $lore[] = "§r§g- {$this->collection->getName()} Minion I";
            } else {
                foreach ($this->collection::getRewardsAsString($v) as $string) {
                    $lore[] = "§r§g- {$string}";
                }
            }

            $item->setLore($lore);
            $item->setCount($current);

            $inv->setItem($fillSlots[$k], $item);
        }

        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));
        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo Back')->setLore(['§r§7To collection type']));
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $player = $transaction->getPlayer();
        $clicked = $transaction->getItemClicked();
        $slot = $transaction->getAction()->getSlot();

        $key = $clicked->getNamedTag()->getByte('collection_index', -1);

        if (-1 !== $key) {
            $r = $this->collection->getUnlockRecipes()[$clicked->getCount()];

            if (!is_array($r)) {
                $r = [$r];
            }

            new CollectionViewRewardsMenu($player, $this->collection, $r);
        }

        if (49 === $slot) {
            $player->removeCurrentWindow();
        }

        if (48 === $slot) {
            new CollectionTypeMenu(CollectionAPI::getCollectionType(CollectionAPI::getCategoryByCollection($this->collection)), $player);
        }

        return $transaction->discard();
    }
}
