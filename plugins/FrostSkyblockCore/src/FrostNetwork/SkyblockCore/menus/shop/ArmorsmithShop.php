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

class ArmorsmithShop
{
    public static function shopMenu(FrostPlayer $player)
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::leatherArmor($player);

                    break;

                case 1:
                    self::ironArmor($player);

                    break;

                case 2:
                    self::diamondArmor($player);

                    break;

                case 3:
                    (new SellMenu($player));

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rArmorsmithShop');
        $form->setContent('(1) Welcome to the Armorsmith Shop! Choose an option below:');
        $form->addButton('Leather Armor', 'textures/items/leather_helmet');
        $form->addButton('Iron Armor', 'textures/items/iron_helmet');
        $form->addButton('Diamond Armor', 'textures/items/diamond_helmet');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $player->sendForm($form);
    }

    private static function leatherArmor(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, VanillaItems::LEATHER_CAP());

                    break;

                case 1:
                    BuyMenu::buyMenu($player, VanillaItems::LEATHER_TUNIC());

                    break;

                case 2:
                    BuyMenu::buyMenu($player, VanillaItems::LEATHER_PANTS());

                    break;

                case 3:
                    BuyMenu::buyMenu($player, VanillaItems::LEATHER_BOOTS());

                    break;

                case 4:
                    (new SellMenu($player));

                    break;

                case 5:
                    self::shopMenu($player);

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rArmorsmithShop');
        $form->setContent('(2) Welcome to the Armorsmith Shop! Choose an option below:');
        $form->addButton('Leather Helmet', 'textures/items/leather_helmet');
        $form->addButton('Leather Chestplate', 'textures/items/leather_chestplate');
        $form->addButton('Leather Leggings', 'textures/items/leather_leggings');
        $form->addButton('Leather Boots', 'textures/items/leather_boots');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function ironArmor(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, VanillaItems::IRON_HELMET());

                    break;

                case 1:
                    BuyMenu::buyMenu($player, VanillaItems::IRON_CHESTPLATE());

                    break;

                case 2:
                    BuyMenu::buyMenu($player, VanillaItems::IRON_LEGGINGS());

                    break;

                case 3:
                    BuyMenu::buyMenu($player, VanillaItems::IRON_BOOTS());

                    break;

                case 4:
                    (new SellMenu($player));

                    break;

                case 5:
                    self::shopMenu($player);

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rArmorsmithShop');
        $form->setContent('(2) Welcome to the Armorsmith Shop! Choose an option below:');
        $form->addButton('Iron Helmet', 'textures/items/iron_helmet');
        $form->addButton('Iron Chestplate', 'textures/items/iron_chestplate');
        $form->addButton('Iron Leggings', 'textures/items/iron_leggings');
        $form->addButton('Iron Boots', 'textures/items/iron_boots');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');
        $player->sendForm($form);
    }

    private static function diamondArmor(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }

            $ench = EnchantmentIdMap::getInstance()->fromId(102);
            if ($ench instanceof FrostEnchantment) {
                $type = $ench;
            }

            $helmet = API::getItem('Diamond Helmet')->addEnchantment(new EnchantmentInstance($ench));
            $chestplate = API::getItem('Diamond Chestplate')->addEnchantment(new EnchantmentInstance($ench));
            $leggings = API::getItem('Diamond Leggings')->addEnchantment(new EnchantmentInstance($ench));
            $boots = API::getItem('Diamond Boots')->addEnchantment(new EnchantmentInstance($ench));

            switch ($data) {
                case 0:
                    BuyMenu::buyMenu($player, $type->updateItem($helmet, 1, 0));

                    break;

                case 1:
                    BuyMenu::buyMenu($player, $type->updateItem($chestplate, 1, 0));

                    break;

                case 2:
                    BuyMenu::buyMenu($player, $type->updateItem($leggings, 1, 0));

                    break;

                case 3:
                    BuyMenu::buyMenu($player, $type->updateItem($boots, 1, 0));

                    break;

                case 4:
                    (new SellMenu($player));

                    break;

                case 5:
                    self::shopMenu($player);

                    break;
            }
        });
        $form->setTitle('§s§h§o§p§rArmorsmithShop');
        $form->setContent('(2) Welcome to the Armorsmith Shop! Choose an option below:');
        $form->addButton('Diamond Helmet', 'textures/items/diamond_helmet');
        $form->addButton('Diamond Chestplate', 'textures/items/diamond_chestplate');
        $form->addButton('Diamond Leggings', 'textures/items/diamond_leggings');
        $form->addButton('Diamond Boots', 'textures/items/diamond_boots');
        $form->addButton('§c§a§t§rSell Items', 'textures/items/gunpowder');
        $form->addButton('§c§a§t§rBack', 'textures/ui/redX1');
        $player->sendForm($form);
    }
}
