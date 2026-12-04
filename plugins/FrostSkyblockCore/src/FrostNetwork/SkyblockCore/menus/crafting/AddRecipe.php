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

namespace FrostNetwork\SkyblockCore\menus\crafting;

use FrostNetwork\SkyblockCore\api\CraftingAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class AddRecipe extends GUI
{
    private static array $recipeArray = [];

    public function __construct(FrostPlayer $frostPlayer, string $recipeName)
    {
        self::$recipeArray['name'] = $recipeName;
        parent::__construct($frostPlayer, 'DoubleChest', '§bCrafting Table');
    }

    /**
     * @param mixed $action
     */
    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $inv = $action->getInventory();
        $slot = $action->getSlot();

        $craftingGrid = [10, 11, 12, 19, 20, 21, 28, 29, 30];
        if (in_array($slot, $craftingGrid) || 24 === $slot) {
            return $transaction->continue();
        }

        switch ($slot) {
            case 49:
                $array = [];
                for ($i = 0; $i <= 8; ++$i) {
                    $item = $inv->getItem($craftingGrid[$i]);
                    if (is_null($item)) {
                        $item = VanillaBlocks::AIR()->asItem();
                    }
                    $array[] = $item;
                }

                self::$recipeArray['grid'] = Utils::encodeContentsToB64($array);

                self::$recipeArray['result'] = Utils::encodeSingleItemToB64($inv->getItem(24));

                CraftingAPI::addCustomRecipe(self::$recipeArray);
                $frostPlayer->removeCurrentWindow();

                break;
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        parent::closeListener($frostPlayer, $inv);
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        for ($i = 0; $i <= 53; ++$i) {
            $item = VanillaBlocks::GLASS_PANE()->asItem()->setCustomName('§r §7 §r');
            $inv->setItem($i, $item);
        }

        $air = VanillaBlocks::AIR()->asItem();

        for ($i = 1; $i <= 3; ++$i) {
            for ($j = 1; $j <= 3; ++$j) {
                $slot = 3 + 6 * $i + ($i - 1) * 3 + $j;
                $inv->setItem($slot, $air);
            }
        }

        $inv->setItem(24, $air);

        $barrier = VanillaBlocks::BARRIER()->asItem();
        $inv->setItem(49, $barrier);
    }
}
