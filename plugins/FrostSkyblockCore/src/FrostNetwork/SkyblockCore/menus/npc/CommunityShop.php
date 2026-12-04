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

namespace FrostNetwork\SkyblockCore\menus\npc;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\utils\Utils;

class CommunityShop
{
    public static function shopMenu(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::buyMenu($player);

                    break;

                case 1:
                    self::shopMenu($player);

                    break;

                case 2:
                    $player->sendMessage('§e§l[Community Center] §r§7Ranks shop is coming soon!');

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rCommunityShop');
        $form->setContent('(1) Welcome to the Community Shop! Choose an option below:');
        $form->addButton('Booster Cookie', 'textures/items/cookie');
        $form->addButton('§c§a§t§rCommunity Shop', 'textures/items/cookie');
        $form->addButton('§c§a§t§rRanks Shop', 'textures/items/gold_nugget');
        $player->sendForm($form);
    }

    public static function buyMenu(FrostPlayer $player): void
    {
        $item = API::getItem(CustomItemIds::BOOSTER_COOKIE);
        if (null === $item) {
            return;
        }

        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $item->updateDescription();
        }

        $price = 325;
        $balance = (int) EconomyAPI::getGems($player);
        $count = intdiv($balance, $price);

        if ([] !== $item->getLore()) {
            $lore = implode("\n", $item->getLore());
        } else {
            $lore = Utils::getRarity($item).' '.Utils::itemTag($item);
        }

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($item, $price, $count): void {
            if (null === $data) {
                return;
            }

            if (!isset($data[1]) || !is_numeric($data[1])) {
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
                $player->sendMessage('§cYou do not have enough §aGems§c to complete this purchase.');
                Utils::playSound($player, 'mob.villager.no', 2, 3);

                return;
            }

            API::giveItemsToPlayer($player, $item->setCount($amount));
            EconomyAPI::removeGems($player, (float) ($price * $amount), 'CommunityShop Purchase');
            Utils::playSound($player, 'random.orb', 2, 3);

            $cookieText = 1 === $amount ? '1 Booster Cookie' : "{$amount} Booster Cookies";
            $player->sendMessage('§a§lPURCHASE SUCCESS! §r§7You bought §f' . $cookieText . ' §7for §a' . number_format($price * $amount) . ' Gems§7!');
        });

        $form->setTitle('§c§u§s§t§o§m§rBuy Menu');
        $form->addLabel("{$item->getName()}\n{$lore}\n\n§7Price: §a{$price} Gems\n§7Your Balance: §a{$balance} Gems\n§7Stock: §aUnlimited");
        $form->addInput('Count', $count > 0 ? '1 - '.$count : '1');
        $player->sendForm($form);
    }
}
