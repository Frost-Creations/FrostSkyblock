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

namespace FrostNetwork\SkyblockCore\menus\auction;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\auction\AuctionAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\accessorys\accessoryItem;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaBow;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaTools;
use FrostNetwork\SkyblockCore\items\weapons\FrostSwords;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\ItemBlock;
use pocketmine\item\VanillaItems;

class AuctionBrowseMenu extends GUI
{
    private const ITEMS_PER_PAGE = 18;
    private int $page = 1;
    private array $slotToListing = [];
    private ?string $searchQuery = null;
    private bool $formTransition = false;
    private string $category = 'mics';

    public function __construct(FrostPlayer $player, int $page = 1, ?string $searchQuery = null)
    {
        $this->page = $page;
        $this->searchQuery = $searchQuery;
        parent::__construct($player, 'DoubleChest', '§mc§c§f§a§ah4');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $listings = array_values(AuctionAPI::getListings($player->getUniqueId()->toString()));

        if (null !== $this->searchQuery && '' !== $this->searchQuery) {
            $query = strtolower($this->searchQuery);
            $listings = array_filter($listings, function ($listing) use ($query) {
                $itemName = strtolower($listing->getItem()->getName());
                $seller = strtolower($listing->getPlayerName());

                return str_contains($itemName, $query) || str_contains($seller, $query);
            });
            $listings = array_values($listings);
        }

        $start = ($this->page - 1) * self::ITEMS_PER_PAGE;
        $pageListings = array_slice($listings, $start, self::ITEMS_PER_PAGE);

        $slot = 10;
        foreach ($pageListings as $listing) {
            $items = [];

            switch ($this->category) {
                case 'mics':
                    $items[] = $listing->getItem();

                    break;

                case 'weapons':
                    $item = $listing->getItem();
                    if ($item instanceof VanillaTools || $item instanceof VanillaBow || $item instanceof FrostSwords) {
                        $items[] = $item;
                    }

                    break;

                case 'armor':
                    if ($listing->getItem() instanceof FrostArmor) {
                        $items[] = $listing->getItem();
                    }

                    break;

                case 'accessories':
                    if ($listing->getItem() instanceof accessoryItem) {
                        $items[] = $listing->getItem();
                    }

                    break;

                case 'comsumables':
                    // TODO: add logic
                    break;

                case 'blocks':
                    if ($listing->getItem() instanceof ItemBlock) {
                        $items[] = $listing->getItem();
                    }

                    break;
            }

            if (empty($items)) {
                continue;
            }

            foreach ($items as $item) {
                $highestBidder = $listing->getHighestBidderName() ?? 'None';
                $item->setLore(array_merge(
                    $item->getLore(),
                    [
                        '',
                        '§r-----------------------------------------',
                        '§r§7Seller: §f'.$listing->getPlayerName(),
                        '§r§7Starting Bid: §a'.$listing->getStartBid(),
                        '§r§7Highest Bid: §b'.$listing->getHighestBidValue(),
                        '§r§7Highest Bidder: §e'.$highestBidder,
                        '§r§7Time Remaining: §e'.gmdate('H:i:s', $listing->getRemainingTime()),
                        '§r§8Click to view this auction.',
                    ]
                ));

                $inv->setItem($slot, $item);
                $this->slotToListing[$slot] = $listing;

                if (in_array($slot + 1, [17, 26, 35])) {
                    $slot += 3;
                }
                ++$slot;
            }
        }

        $inv->setItem(19, VanillaItems::GOLDEN_SWORD()->setCustomName(''));
        $inv->setItem(20, VanillaItems::DIAMOND_CHESTPLATE()->setCustomName(''));
        $inv->setItem(21, VanillaItems::CHERRY_SIGN()->setCustomName(''));
        $inv->setItem(22, VanillaItems::APPLE()->setCustomName(''));
        $inv->setItem(23, VanillaBlocks::COBBLESTONE()->asItem()->setCustomName(''));
        $inv->setItem(24, VanillaItems::STICK()->setCustomName(''));

        $inv->setItem(31, API::getItem(CustomItemIds::INV)->setCustomName('§r §aPrevious Page §r'));
        $inv->setItem(32, API::getItem(CustomItemIds::INV)->setCustomName('§r §aNext Page §r'));
        $inv->setItem(48, VanillaItems::BOOK()->setCustomName('§r §eSearch Auctions §r'));
        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r §cBack §r'));
        $inv->setItem(50, VanillaBlocks::HOPPER()->asItem()->setCustomName('§r §cFilter Items §r'));
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();
        $start = ($this->page - 1) * self::ITEMS_PER_PAGE;
        $listings = array_values(AuctionAPI::getListings($player->getUniqueId()->toString()));

        switch ($slot) {
            case 53:
                if ($start + self::ITEMS_PER_PAGE < count($listings)) {
                    new self($player, $this->page + 1, $this->searchQuery);
                    Utils::playSound($player, 'random.lever_click', 2, 3);
                }

                break;

            case 45:
                if ($this->page > 1) {
                    new self($player, $this->page - 1, $this->searchQuery);
                    Utils::playSound($player, 'random.lever_click', 2, 3);
                }

                break;

            case 49:
                new AuctionMainMenu($player);

                break;

            case 48:
                $this->handleFormSwitch($player, fn () => $this->openSearchForm($player));

                break;

            case 19:
                $this->category = 'weapons';
                $this->Inventory($this->getInventory(), $this->frostPlayer);

                break;

            case 20:
                $this->category = 'armor';
                $this->Inventory($this->getInventory(), $this->frostPlayer);

                break;

            case 21:
                $this->category = 'accessories';
                $this->Inventory($this->getInventory(), $this->frostPlayer);

                break;

            case 22:
                $this->category = 'comsumables';
                $this->Inventory($this->getInventory(), $this->frostPlayer);

                break;

            case 23:
                $this->category = 'blocks';
                $this->Inventory($this->getInventory(), $this->frostPlayer);

                break;

            case 24:
                $this->category = 'mics';
                $this->Inventory($this->getInventory(), $this->frostPlayer);

                break;

            default:
                if (isset($this->slotToListing[$slot])) {
                    $listing = $this->slotToListing[$slot];
                    new AuctionListingMenu($player, $listing);
                }

                break;
        }

        return $transaction->discard();
    }

    public function closeListener(FrostPlayer $player, Inventory $inventory): void
    {
        if ($this->formTransition) {
            return;
        }
    }

    /**
     * Safely switches from menu → form.
     */
    private function handleFormSwitch(FrostPlayer $player, callable $formCallback): void
    {
        $this->formTransition = true;
        $player->removeCurrentWindow();

        Utils::executeLater(function () use ($formCallback) {
            $formCallback();
        }, 3);
    }

    /**
     * Opens a form to search for auctions.
     */
    private function openSearchForm(FrostPlayer $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data): void {
            $this->formTransition = false;

            if (null === $data || '' === trim($data[0])) {
                new self($player);

                return;
            }

            $query = trim($data[0]);
            new self($player, 1, $query);
        });

        $form->setTitle('§eSearch Auctions');
        $form->addInput('Enter item name or seller name:', 'e.g. Diamond, Steve');
        $player->sendForm($form);
    }
}
