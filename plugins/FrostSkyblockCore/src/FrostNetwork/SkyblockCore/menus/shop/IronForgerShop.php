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
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\VanillaItems;

class IronForgerShop
{
    public static function shopMenu(FrostPlayer $player)
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, VanillaItems::IRON_INGOT());

                    break;

                case 1:
                    self::ironArmor($player);

                    break;

                case 2:
                    $ench1 = EnchantmentIdMap::getInstance()->fromId(101);
                    $item = VanillaItems::IRON_PICKAXE()->addEnchantment(new EnchantmentInstance($ench1));
                    BuyMenu::buyMenu($player, $item);
                    break;

                case 3:
                    (new SellMenu($player));

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rIron Forger');
        $form->setContent('(1) Welcome to the Iron Forger Shop! Choose an option below:');
        $form->addButton('Iron Ingot', 'textures/items/iron_ingot');
        $form->addButton('Chainmail Armor', 'textures/items/chainmail_helmet');
        $form->addButton('Iron Pickaxe', 'textures/items/iron_pickaxe');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $player->sendForm($form);
    }

    private static function ironArmor(FrostPlayer $player): void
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
                    BuyMenu::buyMenu($player, $build('Chainmail Helmet'));

                    break;

                case 1:
                    BuyMenu::buyMenu($player, $build('Chainmail Chestplate'));

                    break;

                case 2:
                    BuyMenu::buyMenu($player, $build('Chainmail Leggings'));

                    break;

                case 3:
                    BuyMenu::buyMenu($player, $build('Chainmail Boots'));

                    break;

                case 4:
                    new SellMenu($player);

                    break;

                case 5:
                    self::shopMenu($player);

                    break;
            }
        });

        $form->setTitle('§s§h§o§p§rIron Forger');
        $form->setContent('(2) Welcome to the Iron Forger Shop! Choose an option below:');

        $form->addButton('Chainmail Helmet', 'textures/items/chainmail_helmet');
        $form->addButton('Chainmail Chestplate', 'textures/items/chainmail_chestplate');
        $form->addButton('Chainmail Leggings', 'textures/items/chainmail_leggings');
        $form->addButton('Chainmail Boots', 'textures/items/chainmail_boots');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');

        $player->sendForm($form);
    }
}
