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

namespace FrostNetwork\SkyblockCore\menus\shop;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\ShopAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\item\Item;

class BuyMenu
{
    public static function buyMenu(FrostPlayer $player, Item $item): void
    {
        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $item->updateDescription();
        }

        $rawName = preg_replace('/§[a-f0-9klmnor]/i', '', $item->getName());
        $price = ShopAPI::getItemPrice()[$rawName];
        $limit = ShopAPI::getItemLimit($player->getUniqueId()->toString(), $rawName);
        $balance = (int) EconomyAPI::getMoney($player);

        $count = intdiv($balance, $price);

        if (null !== $limit) {
            $count = min($count, $limit);
        }

        if ([] !== $item->getLore()) {
            $lore = implode("\n", $item->getLore());
        } else {
            $lore = Utils::getRarity($item).' '.Utils::itemTag($item);
        }

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($rawName, $item, $price, $count): void {
            if (null === $data) {
                return;
            }

            if (!is_numeric($data[1])) {
                $player->sendMessage('§cPlease enter a valid number.');

                return;
            }

            $amount = (int) $data[1];

            if (0 === $amount) {
                $player->sendMessage('§cYou must purchase at least one item.');
                Utils::playSound($player, 'mob.villager.no', 2, 3);

                return;
            }

            if ($amount > $count) {
                $player->sendMessage('§cYou do not have enough money or stock to complete this purchase.');
                Utils::playSound($player, 'mob.villager.no', 2, 3);

                return;
            }

            API::giveItemsToPlayer($player, $item->setCount($amount));
            EconomyAPI::removeMoney($player, $price * $amount, 'Shop Purchase');
            Utils::playSound($player, 'random.orb', 2, 3);
            ShopAPI::decreaseItemLimit($player->getUniqueId()->toString(), $rawName, $amount);
        });

        $form->setTitle('§c§u§s§t§o§m§rBuy Menu');
        $form->addLabel("{$item->getName()}\n{$lore}\n\n§7Price: §6{$price}\n§7Your Balance: §6{$balance}\n§7Stock: §c".(null !== $limit ? $limit : '§aUnlimited'));
        $form->addInput('Count', '1 - '.$count);
        $player->sendForm($form);
    }
}
