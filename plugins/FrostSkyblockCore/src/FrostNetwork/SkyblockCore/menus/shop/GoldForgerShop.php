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
use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\VanillaItems;

class GoldForgerShop
{
    public static function shopMenu(FrostPlayer $player)
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, VanillaItems::GOLD_INGOT());

                    break;

                case 1:
                    self::goldArmor($player);

                    break;

                case 2:
                    BuyMenu::buyMenu($player, API::getItem(CustomItemIds::FANCY_SWORD));

                    break;

                case 3:
                    BuyMenu::buyMenu($player, VanillaItems::GOLDEN_AXE());

                    break;

                case 4:
                    BuyMenu::buyMenu($player, VanillaItems::GOLDEN_PICKAXE());

                    break;

                case 5:
                    BuyMenu::buyMenu($player, VanillaItems::GOLDEN_SHOVEL());

                    break;

                case 6:
                    (new SellMenu($player));

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rGold Forger');
        $form->setContent('(1) Welcome to the Gold Forger Shop! Choose an option below:');
        $form->addButton('Gold Ingot', 'textures/items/gold_ingot');
        $form->addButton('Golden Armor', 'textures/items/golden_helmet');
        $form->addButton('Fancy Sword', 'textures/items/swords/fancy_sword');
        $form->addButton('Golden Axe', 'textures/items/gold_axe');
        $form->addButton('Golden Pickaxe', 'textures/items/gold_pickaxe');
        $form->addButton('Golden Shovel', 'textures/items/gold_shovel');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $player->sendForm($form);
    }

    private static function goldArmor(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            /** @var null|FrostEnchantment $ench1 */
            $ench1 = EnchantmentIdMap::getInstance()->fromId(102);

            /** @var null|FrostEnchantment $ench2 */
            $ench2 = EnchantmentIdMap::getInstance()->fromId(103);

            if (
                !$ench1 instanceof FrostEnchantment
                || !$ench2 instanceof FrostEnchantment
            ) {
                return;
            }

            $build = function (string $itemName) use ($ench1, $ench2) {
                $item = API::getItem($itemName)
                    ->addEnchantment(new EnchantmentInstance($ench1))
                    ->addEnchantment(new EnchantmentInstance($ench2))
                ;

                $item = $ench1->updateItem($item, 1, 0);

                return $ench2->updateItem($item, 1, 0);
            };

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, $build('Golden Helmet'));

                    break;

                case 1:
                    BuyMenu::buyMenu($player, $build('Golden Chestplate'));

                    break;

                case 2:
                    BuyMenu::buyMenu($player, $build('Golden Leggings'));

                    break;

                case 3:
                    BuyMenu::buyMenu($player, $build('Golden Boots'));

                    break;

                case 4:
                    new SellMenu($player);

                    break;

                case 5:
                    self::shopMenu($player);

                    break;
            }
        });

        $form->setTitle('§s§h§o§p§rGold Forger');
        $form->setContent('(2) Welcome to the Gold Forger Shop! Choose an option below:');

        $form->addButton('Golden Helmet', 'textures/items/gold_helmet');
        $form->addButton('Golden Chestplate', 'textures/items/gold_chestplate');
        $form->addButton('Golden Leggings', 'textures/items/gold_leggings');
        $form->addButton('Golden Boots', 'textures/items/gold_boots');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');

        $player->sendForm($form);
    }
}
