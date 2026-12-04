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
use FrostNetwork\SkyblockCore\api\BrewingAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\world\sound\PotionFinishBrewingSound;

class BrewingStandMenu extends GUI
{
    private const SLOT_INGREDIENT = 1;
    private const SLOTS_POTIONS = [2, 3, 4];
    private const SLOT_BREW_BUTTON = 5;

    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'Chest', '§b§r§e§w');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $air = VanillaBlocks::AIR()->asItem();

        // Ingredient Slot
        $inv->setItem(self::SLOT_INGREDIENT, $air);

        // Potion Slots
        foreach (self::SLOTS_POTIONS as $slot) {
            $inv->setItem($slot, $air);
        }

        // Brew Button
        $brewButton = API::getItem(CustomItemIds::INV)->setCustomName('§r§a§lBrew Potions');
        $brewButton->setLore(['§r§7Place an ingredient at the top', '§r§7and potions at the bottom,', '§r§7then click here to brew!']);
        $inv->setItem(self::SLOT_BREW_BUTTON, $brewButton);
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $action->getSlot();
        $inv = $action->getInventory();

        $allowedSlots = [self::SLOT_INGREDIENT, ...self::SLOTS_POTIONS];
        if (in_array($slot, $allowedSlots, true)) {
            return $transaction->continue();
        }

        if ($slot === self::SLOT_BREW_BUTTON) {
            $ingredient = $inv->getItem(self::SLOT_INGREDIENT);
            if ($ingredient->isNull()) {
                $frostPlayer->sendMessage('§cPlease place a brewing ingredient at the top!');
                return $transaction->discard();
            }

            $brewedAny = false;
            $unlocked = $frostPlayer->getSession()->getAllUnlockedRecipesIdentifiers();

            foreach (self::SLOTS_POTIONS as $potionSlot) {
                $potion = $inv->getItem($potionSlot);
                if ($potion->isNull()) {
                    continue;
                }

                $recipeDetails = BrewingAPI::matchRecipeDetails($ingredient, $potion);
                if ($recipeDetails !== null) {
                    $recipeName = $recipeDetails['name'] ?? '';
                    $resultPotion = Utils::decodeSingleItemFromB64($recipeDetails['result_potion']);

                    $isUnlocked = in_array($recipeName, $unlocked, true)
                        || in_array($resultPotion->getVanillaName(), $unlocked, true)
                        || in_array($resultPotion->getName(), $unlocked, true)
                        || in_array('haste_potion', $unlocked, true);

                    if (!$isUnlocked) {
                        $frostPlayer->sendMessage('§cYou have not unlocked the ' . ($recipeName !== '' ? $recipeName : 'brewing') . ' recipe yet!');
                        return $transaction->discard();
                    }

                    $inv->setItem($potionSlot, clone $resultPotion);
                    $brewedAny = true;
                }
            }

            if ($brewedAny) {
                $ingredient->pop();
                $inv->setItem(self::SLOT_INGREDIENT, $ingredient);
                $frostPlayer->getWorld()->addSound($frostPlayer->getPosition(), new PotionFinishBrewingSound());
                $frostPlayer->sendMessage('§aBrewing complete!');
            } else {
                $frostPlayer->sendMessage('§cNo matching brewing recipe found for these items!');
            }

            return $transaction->discard();
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $player, Inventory $inventory): void
    {
        $slotsToReturn = [self::SLOT_INGREDIENT, ...self::SLOTS_POTIONS];
        foreach ($slotsToReturn as $slot) {
            $item = $inventory->getItem($slot);
            if (!$item->isNull()) {
                $player->getInventory()->addItem(clone $item);
            }
        }
    }
}
