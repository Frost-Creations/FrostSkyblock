<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝╚═╝░░╚═╝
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

use FrostNetwork\SkyblockCore\api\BrewingAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class AddBrewRecipe extends GUI
{
    private string $recipeName;

    public function __construct(FrostPlayer $frostPlayer, string $recipeName)
    {
        $this->recipeName = $recipeName;
        parent::__construct($frostPlayer, 'DoubleChest', '§bAdd Brewing Recipe');
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $action->getSlot();
        $inv = $action->getInventory();

        $allowedSlots = [13, 20, 24];
        if (in_array($slot, $allowedSlots, true)) {
            return $transaction->continue();
        }

        if (49 === $slot) {
            $ingredient = $inv->getItem(13);
            $inputPotion = $inv->getItem(20);
            $resultPotion = $inv->getItem(24);

            if ($ingredient->isNull() || $inputPotion->isNull() || $resultPotion->isNull()) {
                $frostPlayer->sendMessage('§cPlease place Ingredient (slot 13), Input Potion (slot 20), and Result Potion (slot 24)!');
                return $transaction->discard();
            }

            $recipeData = [
                'name' => $this->recipeName,
                'ingredient' => Utils::encodeSingleItemToB64($ingredient),
                'input_potion' => Utils::encodeSingleItemToB64($inputPotion),
                'result_potion' => Utils::encodeSingleItemToB64($resultPotion),
            ];

            BrewingAPI::addBrewingRecipe($recipeData);
            $frostPlayer->sendMessage("§aSuccessfully added brewing recipe §e{$this->recipeName}§a!");
            $frostPlayer->removeCurrentWindow();

            return $transaction->discard();
        }

        return $transaction->discard();
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        for ($i = 0; $i <= 53; ++$i) {
            $item = VanillaBlocks::GLASS_PANE()->asItem()->setCustomName('§r §7 §r');
            $inv->setItem($i, $item);
        }

        $air = VanillaBlocks::AIR()->asItem();

        // Slot 13: Ingredient
        $inv->setItem(13, $air);

        // Slot 20: Input Potion
        $inv->setItem(20, $air);

        // Slot 24: Result Potion
        $inv->setItem(24, $air);

        // Slot 49: Save button
        $barrier = VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§aSave Brewing Recipe');
        $inv->setItem(49, $barrier);
    }
}
