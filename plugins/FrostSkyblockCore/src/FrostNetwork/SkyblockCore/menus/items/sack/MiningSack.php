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

namespace FrostNetwork\SkyblockCore\menus\items\sack;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\MiningSack as SackMiningSack;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\nbt\tag\IntTag;

class MiningSack extends GUI
{
    public function __construct(FrostPlayer $frostPlayer, private SackMiningSack $item)
    {
        parent::__construct($frostPlayer, 'DoubleChest', 'Sack');
    }

    /**
     * @param mixed $action
     */
    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $player = $transaction->getPlayer();
        $out = $transaction->getOut();

        if (!$player->getInventory()->getItemInHand()->equals($this->item)) {
            $player->removeCurrentWindow();

            return $transaction->discard();
        }

        $compound = $this->item->getNamedTag()->getCompoundTag('storage_items');
        $key = $out->getVanillaName();
        if (($int = $compound->getInt($key, -1)) > 0) {
            $item = StringToItemParser::getInstance()->parse(strtolower($key))->setCount($int);
            $count = $player->getInventory()->getAddableItemQuantity($item);

            $new = $int - $count;
            if ($new < 0) {
                $player->removeCurrentWindow();

                return $transaction->discard();
            }

            $compound->setInt($key, $new);
            $player->getInventory()->setItemInHand($this->item);
            API::giveItemsToPlayer($player, $item->setCount($count), true, false, false);
            $this->Inventory($this->getInventory(), $this->frostPlayer);
        }

        return $transaction->discard();
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $inv->clearAll();
        $capacity = $this->item->getSize();
        foreach ($this->item->getNamedTag()->getCompoundTag('storage_items')->getValue() as $k => $tag) {
            if ($tag instanceof IntTag) {
                $item = StringToItemParser::getInstance()->parse(strtolower((string) $k));

                $item->setCustomName('§r§a'.$item->getName());
                $item->setLore([
                    '§r§7Stored: §c'.number_format($tag->getValue()).'§7/§b'.number_format($capacity),
                    '§r',
                    '§r§eClick to pickup!',
                ]);

                $inv->addItem($item);
            }
        }

        foreach ($inv->getContents(true) as $k => $v) {
            if ($v->isNull()) {
                $inv->setItem($k, VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::GRAY())->asItem()->setCustomName(' '));
            }
        }
    }
}
