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
use FrostNetwork\SkyblockCore\api\collection\CollectionAPI;
use FrostNetwork\SkyblockCore\api\collection\MinionCollection;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class CollectionMenu extends GUI
{
    public function __construct(private FrostPlayer $player)
    {
        parent::__construct($player, 'Chest', '§mc§c§f§a§clcmain');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $limit = $frostPlayer->getSession()->getMinionLimit();
        $count = count($frostPlayer->getSession()->getMinionsCraft());
        $more = MinionCollection::neededForNextCap($frostPlayer->getSession()->getTotalMinionCrafts());
        $inv->setItem(0, VanillaItems::STONE_PICKAXE()->setCustomName('§r§gMining Collection')->setLore(['']));
        $inv->setItem(1, VanillaItems::GOLDEN_HOE()->setCustomName('§r§aFarming Collection')->setLore(['']));
        $inv->setItem(2, VanillaItems::STONE_SWORD()->setCustomName('§r§cCombat Collection')->setLore(['']));
        $inv->setItem(3, VanillaBlocks::JUNGLE_SAPLING()->asItem()->setCustomName('§r§dForaging Collection')->setLore(['']));
        $inv->setItem(4, VanillaItems::FISHING_ROD()->setCustomName('§r§bFishing Collection')->setLore(['']));
        $inv->setItem(5, API::getItem(CustomItemIds::COBBLESTONE_11)->setCustomName('§r§bMinion Collection')->setLore([
            '§r§aInformation',
            '§r§7This menu shows all of the unique',
            '§r§7minions that you have crafted so far.',
            '',
            '§r§7Craft Minions §r§ayou have never crafted',
            '§r§abefore §r§7to increase the minions limit on',
            '§r§7your Private Island! You can also unlock',
            '§r§75 bonus slots via the §r§bCommunity §r§7Shop in',
            '§r§7the Hub!',
            '',
            '§r§7Crafted minions: §r§e'.$count.'§r§7/§r§6374',
            '§r§7Minion limit: §r§e'.$limit.'§r§7/§r§621',
            "§r§7Craft §r§b{$more} §r§7more §r§aunique §r§7minion to unlock your §r§b".$limit + 1 .'th §r§7slot.',
        ]));
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();
        $player = $transaction->getPlayer();

        $arr = null;
        if (0 === $slot) {
            $arr = CollectionAPI::getCollectionType('mining');
        }

        if (1 === $slot) {
            $arr = CollectionAPI::getCollectionType('farming');
        }

        if (2 === $slot) {
            $arr = CollectionAPI::getCollectionType('combat');
        }

        if (3 === $slot) {
            $arr = CollectionAPI::getCollectionType('foraging');
        }

        if (4 === $slot) {
            $arr = CollectionAPI::getCollectionType('fishing');
        }

        if (5 === $slot) {
            new MinionCollectionMenu(MinionCollection::getMinions(), $player);

            return $transaction->discard();
        }

        if (null !== $arr) {
            new CollectionTypeMenu($arr, $player);
        }

        return $transaction->discard();
    }
}
