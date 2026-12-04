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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class ViewBrewRecipe extends GUI
{
    private array $recipe;

    public function __construct(FrostPlayer $frostPlayer, array $recipe)
    {
        $this->recipe = $recipe;
        parent::__construct($frostPlayer, 'Chest', '§b§r§e§w');
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        if ($action->getSlot() === 5) {
            Utils::playSound($frostPlayer, 'note.bass', 1.5, 3);
            $frostPlayer->removeCurrentWindow();
        }

        return $transaction->discard();
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $ingredient = $this->recipe['ingredient_item'] ?? (isset($this->recipe['ingredient']) ? Utils::decodeSingleItemFromB64($this->recipe['ingredient']) : null);
        $inputPotion = $this->recipe['input_potion_item'] ?? (isset($this->recipe['input_potion']) ? Utils::decodeSingleItemFromB64($this->recipe['input_potion']) : null);
        $resultPotion = $this->recipe['result_potion_item'] ?? (isset($this->recipe['result_potion']) ? Utils::decodeSingleItemFromB64($this->recipe['result_potion']) : null);

        // Slot 1: Ingredient (Top Slot)
        if ($ingredient !== null && !$ingredient->isNull()) {
            $inv->setItem(1, $ingredient);
        }

        // Slots 2, 3, 4: Input Potion (All 3 Bottom Slots)
        if ($inputPotion !== null && !$inputPotion->isNull()) {
            $inv->setItem(2, clone $inputPotion);
            $inv->setItem(3, clone $inputPotion);
            $inv->setItem(4, clone $inputPotion);
        }

        // Slot 5: Result Potion (Action / Result button)
        if ($resultPotion !== null && !$resultPotion->isNull()) {
            $inv->setItem(5, clone $resultPotion);
        } else {
            $closeBtn = API::getItem(CustomItemIds::INV)->setCustomName('§r§cClose');
            $inv->setItem(5, $closeBtn);
        }
    }
}
