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
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class bazaarUIMenu
{
    private const MAX_ORDERS = 5;
    private const MAX_OFFERS = 5;

    /**
     * Opens a form for the player to enter the item count for creating an order or offer.
     *
     * @param mixed $item
     */
    public static function ItemCountMenu(FrostPlayer $player, $item, string $type): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, $data) use ($item, $type) {
            if (null === $data) {
                $player->sendMessage('§cPlease enter a numeric value.');

                return true;
            }

            $count = $data[0];
            if (!is_numeric($count) || $count <= 0) {
                $player->sendMessage('§cPlease enter a valid positive number.');

                return false;
            }

            $item->setCount((int) $count);

            if ('Order' === $type) {
                new OrderMenu($player, $item);
            } elseif ('Offer' === $type) {
                if (!BazaarAPI::hasItem($item, $player->getInventory(), true)) {
                    $player->sendMessage("§cYou don't have that many items in your inventory.");

                    return false;
                }
                new OfferMenu($player, $item);
            }

            return true;
        });

        $form->setTitle('§bItem §3Count');
        $form->addInput('Please Enter The Numeric');
        $player->sendForm($form);
    }

    /**
     * Opens a form for instant buying/selling with a fixed price.
     *
     * @param mixed $item
     */
    public static function InstantItemCountMenu(FrostPlayer $player, $item, int $price, string $type): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, $data) use ($item, $type, $price) {
            if (null === $data) {
                $player->sendMessage('§cPlease enter a numeric value.');

                return;
            }

            $count = $data[0];
            if (!is_numeric($count) || $count <= 0) {
                $player->sendMessage('§cPlease enter a valid positive number.');

                return;
            }

            $item->setCount((int) $count);
            $totalCost = $price * $item->getCount();

            if ('Order' === $type) {
                if (BazaarAPI::getOrderCount($player) >= self::MAX_ORDERS) {
                    $player->sendMessage("§cYou can't create more than ".self::MAX_ORDERS.' orders.');

                    return;
                }

                if (EconomyAPI::getMoney($player) < $totalCost) {
                    $player->sendMessage("§cYou don't have enough money.");

                    return;
                }

                EconomyAPI::removeMoney($player, $totalCost, 'Bazaar Order');
                BazaarAPI::createOrder($player, $item, $price);
                $player->sendMessage("§aOrder created §e{$item->getName()} §afor §e{$price} per unit.");
            } elseif ('Offer' === $type) {
                if (!BazaarAPI::hasItem($item, $player->getInventory(), true)) {
                    $player->sendMessage("§cYou don't have that many items in your inventory.");

                    return;
                }

                if (BazaarAPI::getOfferCount($player) >= self::MAX_OFFERS) {
                    $player->sendMessage("§cYou can't create more than ".self::MAX_OFFERS.' offers.');

                    return;
                }

                BazaarAPI::removeItem($player, $item);
                BazaarAPI::createOffer($player, $item, $price);
                $player->sendMessage("§aOffer created §e{$item->getName()} §afor §e{$price} per unit.");
            }
        });

        $form->setTitle('§bItem §3Count');
        $form->addInput('Please Enter The Numeric');
        $player->sendForm($form);
    }

    /**
     * Opens a form for setting a custom price for an order or offer.
     *
     * @param mixed $item
     */
    public static function CustomBazaarPrice(FrostPlayer $player, $item, string $type): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, $data) use ($item, $type) {
            if (null === $data) {
                $player->sendMessage('§cPlease enter a numeric value.');

                return true;
            }

            $priceInput = $data[0];
            $price = is_numeric($priceInput) ? Utils::prefixToInt($priceInput) : null;

            if (!is_numeric($price) || $price < 1 || $price > PHP_INT_MAX) {
                $player->sendMessage('§cPlease enter a valid price.');

                return false;
            }

            $totalCost = $price * $item->getCount();

            if ('Order' === $type) {
                $balance = EconomyAPI::getMoney($player);
                if (!is_numeric($balance) || $balance < $totalCost) {
                    $player->sendMessage("§cYou don't have enough money.");

                    return true;
                }

                if (BazaarAPI::getOrderCount($player) >= self::MAX_ORDERS) {
                    $player->sendMessage("§cYou can't create more than ".self::MAX_ORDERS.' orders.');

                    return true;
                }

                EconomyAPI::removeMoney($player, $totalCost, 'Bazaar Order');
                BazaarAPI::createOrder($player, $item, $price);
                $player->sendMessage("§aOrder created §e{$item->getName()} §afor §e{$price} per unit.");
            } elseif ('Offer' === $type) {
                if (!BazaarAPI::hasItem($item, $player->getInventory(), true)) {
                    $player->sendMessage("§cYou don't have that many items in your inventory.");

                    return false;
                }

                if (BazaarAPI::getOfferCount($player) >= self::MAX_OFFERS) {
                    $player->sendMessage("§cYou can't create more than ".self::MAX_OFFERS.' offers.');

                    return false;
                }

                BazaarAPI::removeItem($player, $item);
                BazaarAPI::createOffer($player, $item, $price);
                $player->sendMessage("§aOffer created §e{$item->getName()} §afor §e{$price} per unit.");
            }

            return true;
        });

        $form->setTitle('§bCustom §3Price');
        $form->addInput('Please Enter The Numeric');
        $player->sendForm($form);
    }
}
