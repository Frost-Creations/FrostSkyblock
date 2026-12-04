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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\collection\MinionCollection;
use FrostNetwork\SkyblockCore\api\CraftingAPI;
use FrostNetwork\SkyblockCore\api\objective\objectives\CraftPickaxe;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\minionItems\ItemMinions;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\InvMenu\transaction\InvMenuTransaction;
use muqsit\InvMenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\event\EventPriority;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\PlayerInventory;
use pocketmine\item\Armor;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\StringToItemParser;
use pocketmine\item\Tool;
use pocketmine\item\VanillaItems;
use SOFe\AwaitGenerator\Await;

class CraftingTable extends GUI
{
    private array $suggestion = [];
    private int $suggestionPage = 0;
    private Inventory $inv;
    private Item $recipeOutput;

    private bool $active = true;

    /**
     * @throws \ReflectionException
     */
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', '§c§e§s§t§r');
        Await::f2c(function () use ($player) {
            while ($this->active && $player->isOnline()) {
                $data = yield Await::race([
                    BaseAPI::getStd()->awaitEvent(
                        InventoryTransactionEvent::class,
                        fn (InventoryTransactionEvent $event) => $event->getTransaction()->getSource()->getId() === $player->getId(),
                        true,
                        EventPriority::LOWEST,
                        true
                    ),
                ]);

                if ($this->active && $player->isOnline()) {
                    $transaction = $data[1]->getTransaction();
                    foreach ($transaction->getInventories() as $inventory) {
                        if ($inventory instanceof PlayerInventory) {
                            $this->delayedUpdateSuggestion($transaction->getSource());
                        }
                    }
                }
            }
        });
    }

    /**
     * Handles slot clicking.
     *
     * @param mixed $action
     */
    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $action->getSlot();
        $inv = $action->getInventory();
        $craftingGrid = [10, 11, 12, 19, 20, 21, 28, 29, 30];

        if (in_array($slot, $craftingGrid)) {
            $this->updateCraftingTable($craftingGrid, $inv, $frostPlayer);

            return $transaction->continue();
        }

        $suggestionGrid = [45, 46, 47, 48, 49, 50, 51, 52, 53];

        if (in_array($slot, $suggestionGrid, true)) {
            $index = ($slot - 45) + ($this->suggestionPage * 9);

            if (!isset($this->suggestion[$index])) {
                return $transaction->discard();
            }

            $output = $this->suggestion[$index];
            $recipes = CraftingAPI::getRecipesByOutput($output);
            $items = CraftingAPI::getCraftableRecipeIngredient($recipes, $frostPlayer);

            foreach ($items as $item) {
                foreach ($frostPlayer->getInventory()->getContents() as $invSlot => $content) {
                    if ($content->getStateId() === $item->getStateId() && $content->getName() === $item->getName()) {
                        $newCount = $content->getCount() - $item->getCount();
                        $content->setCount(max(0, $newCount));

                        if ($content->getCount() > 0) {
                            $frostPlayer->getInventory()->setItem($invSlot, $content);
                        } else {
                            $frostPlayer->getInventory()->setItem($invSlot, VanillaItems::AIR());
                        }

                        break;
                    }
                }
            }

            if (ItemTypeIds::WOODEN_PICKAXE === $output->getTypeId()) {
                CraftPickaxe::CraftPickaxe($frostPlayer);
            }

            API::giveItemsToPlayer($frostPlayer, $output);

            if ($output instanceof ItemMinions) {
                MinionCollection::addMinionCollection($frostPlayer, $output);
            }

            Utils::playSound($frostPlayer, 'random.pop', 0.750);

            $this->delayedUpdateSuggestion($frostPlayer);

            return $transaction->discard();
        }

        if (25 === $slot) {
            if (!$itemOut->isNull()) {
                $recipes = CraftingAPI::getRecipesByOutput($this->recipeOutput);
                CraftingAPI::removeItemsFromCraftingGrid($recipes, $inv, $craftingGrid);

                if (ItemTypeIds::WOODEN_PICKAXE === $inv->getItem(25)->getTypeId()) {
                    CraftPickaxe::CraftPickaxe($frostPlayer);
                }

                if ($itemOut instanceof ItemMinions) {
                    MinionCollection::addMinionCollection($frostPlayer, $itemOut);
                }

                $this->updateCraftingTable($craftingGrid, $inv, $frostPlayer);
                $this->delayedUpdateSuggestion($frostPlayer);

                return $transaction->continue();
            }

            if (!$itemIn->isNull()) {
                return $transaction->discard();
            }
        }

        if (31 === $slot && $this->suggestionPage >= 1) {
            --$this->suggestionPage;
            $this->updateSuggestion($this->suggestion, $inv);
            Utils::playSound($frostPlayer, 'random.lever_click', 2, 3);
        }

        if (32 === $slot && count($this->suggestion) > ($this->suggestionPage + 1) * 9) {
            ++$this->suggestionPage;
            $this->updateSuggestion($this->suggestion, $inv);
            Utils::playSound($frostPlayer, 'random.lever_click', 2, 3);
        }

        if (17 === $slot) {
            Utils::playSound($frostPlayer, 'note.bass', 1.5, 3);
            $frostPlayer->removeCurrentWindow();
        }

        return $transaction->discard();
    }

    /**
     * Return crafted items to player when closing GUI.
     */
    public function closeListener(FrostPlayer $frostPlayer, Inventory $inv): void
    {
        $craftingGrid = [10, 11, 12, 19, 20, 21, 28, 29, 30];

        foreach ($craftingGrid as $slot) {
            API::giveItemsToPlayer($frostPlayer, $inv->getItem($slot));
        }

        $this->active = false;
        parent::closeListener($frostPlayer, $inv);
    }

    /**
     * Initial inventory setup.
     */
    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $invSlot = API::getItem(CustomItemIds::INV);

        $inv->setItem(31, $invSlot->setCustomName('§r §bPrevious Page')->setLore([]));
        $inv->setItem(32, $invSlot->setCustomName('§r §bNext Page')->setLore([]));
        $inv->setItem(17, $invSlot->setCustomName('§r§cClose')->setLore([]));

        $this->inv = $inv;
        $this->delayedUpdateSuggestion($frostPlayer);
    }

    /**
     * Update output slot based on crafting inputs.
     */
    public function updateCraftingTable(array $slots, Inventory $inv, FrostPlayer $player): void
    {
        Utils::executeLater(function () use ($slots, $inv, $player): void {
            $items = [];
            for ($i = 0; $i < 9; ++$i) {
                $items[(string) $i] = $inv->getItem($slots[$i]);
            }

            $result = CraftingAPI::getRecipeOutput($items);
            $vanillaOutput = $result['vanilla'];
            $customOutput = $result['custom'];

            if (!$customOutput->isNull()) {
                $unlocked = $player->getSession()->getAllUnlockedRecipesIdentifiers();

                if (in_array($customOutput->getVanillaName(), $unlocked, true)) {
                    $finalOutput = $customOutput;
                } else {
                    $finalOutput = VanillaItems::AIR();
                }
            } else {
                $finalOutput = $vanillaOutput;
            }

            if ($finalOutput instanceof Tool || $finalOutput instanceof Armor) {
                $finalOutput = StringToItemParser::getInstance()->parse($finalOutput->getName());
            }

            $this->recipeOutput = clone $finalOutput;
            $inv->setItem(25, $finalOutput);
        }, 1);
    }

    /**
     * Update suggestion items (craftable items).
     */
    public function delayedUpdateSuggestion(FrostPlayer $player): void
    {
        Utils::executeLater(function () use ($player): void {
            $items = CraftingAPI::getCraftableOutputs($player);
            $suggestions = [];

            if (!empty($items)) {
                $vanilla = $items['vanilla'] ?? [];
                $custom = $items['custom'] ?? [];

                $unlocked = $player->getSession()->getAllUnlockedRecipesIdentifiers();

                $merged = array_merge(
                    $vanilla,
                    array_filter($custom, fn (Item $item) => in_array($item->getVanillaName(), $unlocked, true))
                );

                $unique = [];
                $seen = [];

                foreach ($merged as $item) {
                    $key = $item->getStateId().'::'.$item->getName();

                    if (!isset($seen[$key])) {
                        $seen[$key] = true;
                        $unique[] = $item;
                    }
                }

                $suggestions = $unique;
            }

            $this->updateSuggestion($suggestions, $this->inv);
        }, 3);
    }

    /**
     * Fill suggestion slots for current page.
     */
    public function updateSuggestion(array $value, Inventory $inv): void
    {
        $this->suggestion = $value;

        for ($i = $this->suggestionPage * 9; $i < ($this->suggestionPage * 9) + 9; ++$i) {
            $slot = 45 + ($i - $this->suggestionPage * 9);

            if (isset($this->suggestion[$i])) {
                $inv->setItem($slot, clone $this->suggestion[$i]);
            } else {
                $inv->setItem($slot, VanillaBlocks::AIR()->asItem());
            }
        }
    }
}
