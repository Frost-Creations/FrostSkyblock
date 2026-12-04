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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\bazaar\BazaarAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;

class ManageOfferMenu extends GUI
{
    public function __construct(FrostPlayer $frostPlayer)
    {
        parent::__construct($frostPlayer, 'DoubleChest', 'Manage Offers');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $offers = BazaarAPI::getOffers();
        $slot = 0;
        foreach ($offers as $offerId) {
            if ($slot >= 54) {
                break;
            }
            $data = BazaarAPI::getOfferData($offerId);
            if (null === $data) {
                continue;
            }
            $sellerID = $data['sellerID'];
            if ($sellerID === $frostPlayer->getUniqueId()->toString()) {
                $item = Utils::decodeSingleItemFromB64($data['item']);
                $price = $data['price'];
                $sold = $data['sold'];
                $count = $item->getCount() - $sold;
                $lore = [
                    '§r§7━━━━━━━━━━━━━━━',
                    "§r§7Progress: §e{$sold}§7/§e{$item->getCount()}",
                    '§r§7━━━━━━━━━━━━━━━',
                    "§r§7Price Per Unit: §e{$price}",
                    '§r§7Total: §e'.($price * $item->getCount()),
                    '§r§7━━━━━━━━━━━━━━━',
                ];
                if ($count === $item->getCount()) {
                    $lore[] = '§r§7Click to cancel';
                } elseif ($sold === $item->getCount()) {
                    $lore[] = '§r§7Click to claim';
                }
                $itemObj = $item->setLore($lore);
                $inv->setItem($slot, $itemObj);
                ++$slot;
            }
        }
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $itemOutName = $transaction->getOut()->getCustomName();
        if ('§r §7 §r' !== $itemOutName) {
            $offers = BazaarAPI::getOffers();
            foreach ($offers as $offerId) {
                $data = BazaarAPI::getOfferData($offerId);
                if (null === $data) {
                    continue;
                }
                $sellerID = $data['sellerID'];
                if ($sellerID === $frostPlayer->getUniqueId()->toString()) {
                    $item = Utils::decodeSingleItemFromB64($data['item']);
                    $count = $item->getCount() - $data['sold'];
                    if ($itemOut->equals($item->setCount($count))) {
                        if ($count === $item->getCount()) {
                            API::giveItemsToPlayer($frostPlayer, $item);
                            $redis = BazaarAPI::getDatabase()->getRedis();
                            $redis->srem('bazaar:offers', $offerId);
                            $redis->del("bazaar:offer:{$offerId}");
                            $frostPlayer->sendMessage(str_replace('{ITEM}', $itemOut->getName(), LanguageAPI::translate($frostPlayer, 'bazaar.offer_cancelled')));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'Orb', 2, 2);
                        } elseif ($data['sold'] === $item->getCount()) {
                            $price = $data['price'];
                            $totalMoney = $price * $item->getCount();
                            EconomyAPI::addMoney($frostPlayer, $totalMoney, 'Bazaar Offer Claim');
                            $redis = BazaarAPI::getDatabase()->getRedis();
                            $redis->srem('bazaar:offers', $offerId);
                            $redis->del("bazaar:offer:{$offerId}");
                            $frostPlayer->sendMessage(str_replace(['{ITEM}', '{PRICE}'], [$itemOut->getName(), $totalMoney], LanguageAPI::translate($frostPlayer, 'bazaar.offer_claimed')));
                            $frostPlayer->removeCurrentWindow();
                            Utils::playSound($frostPlayer, 'Orb', 2, 2);
                        }

                        break;
                    }
                }
            }
        }

        return $transaction->discard();
    }
}
