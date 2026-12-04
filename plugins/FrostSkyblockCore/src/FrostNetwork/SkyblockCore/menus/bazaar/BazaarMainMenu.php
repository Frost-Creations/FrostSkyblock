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

namespace FrostNetwork\SkyblockCore\menus\bazaar;

use FrostNetwork\SkyblockCore\api\bazaar\BazaarAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class BazaarMainMenu extends GUI
{
    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'DoubleChest', LanguageAPI::translate($frostPlayer, 'bazaar.menu_title'));
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $inv->setItem(0, VanillaItems::DIAMOND_PICKAXE()->setCustomName('§r §eMining §r'));
        $inv->setItem(1, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(2, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(3, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(4, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(5, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(6, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(7, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(8, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(9, VanillaItems::ENCHANTED_BOOK()->setCustomName('§r §eEnchanted Items §r'));
        $inv->setItem(10, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(17, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(18, VanillaItems::WHEAT()->setCustomName('§r §eFarming §r'));
        $inv->setItem(19, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(26, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(27, VanillaBlocks::OAK_LOG()->asItem()->setCustomName('§r §eLumberjack §r'));
        $inv->setItem(28, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(35, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(36, VanillaBlocks::STONE()->asItem()->setCustomName('§r §eBlocks §r'));
        $inv->setItem(37, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(38, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(39, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(40, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(41, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(42, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(43, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(44, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(45, VanillaItems::DIAMOND()->setCustomName('§r §eCustom Items §r'));
        $inv->setItem(46, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(47, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(48, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(49, VanillaItems::BOOK()->setCustomName('§r §eManage Orders §r'));
        $inv->setItem(50, VanillaItems::BOOK()->setCustomName('§r §eManage Offers §r'));
        $inv->setItem(51, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(52, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        $inv->setItem(53, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::LIGHT_BLUE())->asItem()->setCustomName('§r §7 §r'));
        BazaarAPI::bazaar($inv, 'Mining', $frostPlayer);
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $itemOutName = $transaction->getOut()->getCustomName();
        $slot = $action->getSlot();

        if (0 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), 'Mining', $frostPlayer);
        } elseif (9 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), 'Enchanted', $frostPlayer);
        } elseif (18 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), 'Farming', $frostPlayer);
        } elseif (27 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), 'Lumberjack', $frostPlayer);
        } elseif (36 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), 'Blocks-1', $frostPlayer);
        } elseif (45 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), 'Custom-Items', $frostPlayer);
        } elseif (49 === $slot) {
            new ManageOrderMenu($frostPlayer);
        } elseif (50 === $slot) {
            new ManageOfferMenu($frostPlayer);
        } elseif (48 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), $itemOut->getNamedTag()->getString('PreviousPage'), $frostPlayer);
        } elseif (51 === $slot) {
            BazaarAPI::bazaar($this->getInventory(), $itemOut->getNamedTag()->getString('NextPage'), $frostPlayer);
        } elseif ('§r §7 §r' !== $itemOutName) {
            new BazaarOrderMenu($frostPlayer, $itemOut);
        }

        return $transaction->discard();
    }
}
