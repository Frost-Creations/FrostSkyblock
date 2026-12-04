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

namespace FrostNetwork\SkyblockCore\menus\admin;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Chicken;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Cow;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Pig;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Sheep;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\CaveSpider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Skeleton;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Slime;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Spider;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\player\Player;

class adminItemsMenu
{
    public static function menu(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::Enchntendmenu($player);

                    break;

                case 1:
                    self::send($player);

                    break;

                case 2:
                    self::potionsMenu($player);

                    break;
            }
        });
        $form->setTitle('Admin Items Menu');
        $form->addButton('Enchantend Items');
        $form->addButton('Minion Items');
        $form->addButton('Potions');
        $player->sendForm($form);
    }

    public static function potionsMenu(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }

            $potions = [
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\AwkwardPotion::create(),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion::create(1, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion::create(2, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion::create(3, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion::create(4, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\SplashHastePotion::create(1, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\SplashHastePotion::create(2, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\SplashHastePotion::create(3, 180),
                \FrostNetwork\SkyblockCore\items\skyblockItems\potions\SplashHastePotion::create(4, 180),
            ];

            $potion = $potions[$data] ?? null;
            if ($potion !== null) {
                $player->getInventory()->addItem(clone $potion);
                $player->sendMessage('§aYou received: §r' . $potion->getName());
            }
        });

        $form->setTitle('§l§6Admin Potions Menu');
        $form->addButton('Awkward Potion');
        $form->addButton('Haste I Potion (3:00)');
        $form->addButton('Haste II Potion (3:00)');
        $form->addButton('Haste III Potion (3:00)');
        $form->addButton('Haste IV Potion (3:00)');
        $form->addButton('Splash Haste I Potion (3:00)');
        $form->addButton('Splash Haste II Potion (3:00)');
        $form->addButton('Splash Haste III Potion (3:00)');
        $form->addButton('Splash Haste IV Potion (3:00)');

        $player->sendForm($form);
    }

    public static function Enchntendmenu(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }

            $keys = array_keys(EnchantedItem::$itemsName);
            $selectedKey = $keys[$data] ?? null;

            if (null !== $selectedKey) {
                $item = StringToItemParser::getInstance()->parse($selectedKey);
                $enchanted = EnchantedItem::get($item)->setCount(64);
                $player->getInventory()->addItem($enchanted);
                $player->sendMessage('§aYou received: §r'.$enchanted->getName());
            }
        });

        $form->setTitle('§l§6Admin Enchanted Items Menu');

        foreach (EnchantedItem::$itemsName as $key => $displayName) {
            $form->addButton($displayName);
        }

        $player->sendForm($form);
    }

    public static function send(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }

            switch ($data) {
                case 0:
                    self::sendFarmer($player);

                    break;

                case 1:
                    self::sendMiner($player);

                    break;

                case 2:
                    $Item = API::getItem('frost:minionchest');
                    $Item->setCustomName('§r§1Large Storage');
                    $Item->setLore([
                        '§r§7Place this chest next to a',
                        '§r§7minion and the minion will store',
                        '§r§7items inside once its storage is',
                        '§r§7full!',
                        '§r',
                        '§r§7Storage space: §a21 §7slots',
                        '§r',
                    ]);
                    $Item->getNamedTag()->setInt('slots', 21);
                    $player->getInventory()->addItem($Item);

                    break;

                case 3:
                    $Item = API::getItem('frost:minionchest');
                    $Item->setCustomName('§r§aMedium Storage');
                    $Item->setLore([
                        '§r§7Place this chest next to a',
                        '§r§7minion and the minion will store',
                        '§r§7items inside once its storage is',
                        '§r§7full!',
                        '§r',
                        '§r§7Storage space: §a14 §7slots',
                        '§r',
                    ]);
                    $Item->getNamedTag()->setInt('slots', 14);
                    $player->getInventory()->addItem($Item);

                    break;

                case 4:
                    $Item = API::getItem('frost:minionchest');
                    $Item->setCustomName('§rSmall Storage');
                    $Item->setLore([
                        '§r§7Place this chest next to a',
                        '§r§7minion and the minion will store',
                        '§r§7items inside once its storage is',
                        '§r§7full!',
                        '§r',
                        '§r§7Storage space: §a7 §7slots',
                        '§r',
                    ]);
                    $Item->getNamedTag()->setInt('slots', 7);
                    $player->getInventory()->addItem($Item);

                    break;

                case 5:
                    self::sendForaging($player);

                    break;

                case 6:
                    $item = VanillaItems::ZOMBIE_SPAWN_EGG();
                    $item->setCustomName('§r§6 Fishing Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'fishing_')->setString('Type', 'Fishing')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaItems::RAW_FISH()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 7:
                    self::sendSlayer($player);

                    break;
            }
        });
        $form->setTitle('Admin Minion Items Menu');
        $form->addButton('Farmer Minions');
        $form->addButton('Miner Minions');
        $form->addButton('Large Minions');
        $form->addButton('Medium Minions');
        $form->addButton('Small Minions');
        $form->addButton('Foraging Minion');
        $form->addButton('Fishing Minion');
        $form->addButton('Slayer Minion');
        $player->sendForm($form);
    }

    public static function sendFarmer(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }
            $item = API::getItem(CustomItemIds::ZOMBIE_1);

            switch ($data) {
                case 0:
                    $item->setCustomName('§r§6 Pumpkin Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'pumpkin_')->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::PUMPKIN()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 1:
                    $item->setCustomName('§r§6 Wheat Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'wheat_')->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::WHEAT()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 2:
                    $item->setCustomName('§r§6 Carrot Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'carrot_')->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::CARROTS()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 3:
                    $item->setCustomName('§r§6 Melon Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'melon_')->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::MELON()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 4:
                    $item->setCustomName('§r§6 Sugarcane Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'sugar_cane_')->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::SUGARCANE()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 5:
                    $item->setCustomName('§r§6 Patato Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'potato_')->setString('Type', 'Farmer')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::POTATOES()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;
            }
        });
        $form->setTitle('Admin Minion Item Menu');
        $form->addButton('Pumpkin');
        $form->addButton('Wheat');
        $form->addButton('Carrot');
        $form->addButton('Melon');
        $form->addButton('Sugarcane');
        $form->addButton('Potato');
        $player->sendForm($form);
    }

    public static function sendForaging(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }
            $item = API::getItem(CustomItemIds::ZOMBIE_1);

            switch ($data) {
                case 0:
                    $item->setCustomName('§r§6 Oak Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'oak_')->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::OAK_LOG()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 1:
                    $item->setCustomName('§r§6 BIRCH Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'birch_')->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::BIRCH_LOG()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 2:
                    $item->setCustomName('§r§6 ACACIA Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'acacia_')->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::ACACIA_LOG()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 3:
                    $item->setCustomName('§r§6 Jungle Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'jungle_')->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::JUNGLE_LOG()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 4:
                    $item->setCustomName('§r§6 Spurce Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'spurce_')->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::SPRUCE_LOG()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 5:
                    $item->setCustomName('§r§6 Dark Oak Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'dark_oak_')->setString('Type', 'Foraging')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::DARK_OAK_LOG()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;
            }
        });
        $form->setTitle('Admin Minion Item Menu');
        $form->addButton('Oak Log');
        $form->addButton('Birch Log');
        $form->addButton('Acacia Log');
        $form->addButton('Jungle Log');
        $form->addButton('Spuce Log');
        $form->addButton('Dark Oak Log');
        $player->sendForm($form);
    }

    public static function sendMiner(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }
            $item = API::getItem(CustomItemIds::ZOMBIE_1);

            switch ($data) {
                case 0:
                    $item->setCustomName('§r§6 Cobblestone Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'cobblestone_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::COBBLESTONE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 1:
                    $item->setCustomName('§r§6 Iron Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'iron_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::IRON_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 2:
                    $item->setCustomName('§r§6 Gold Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'gold_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::GOLD_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 3:
                    $item->setCustomName('§r§6 Clay Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'clay_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::CLAY()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 4:
                    $item->setCustomName('§r§6 Coal Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'coal_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::COAL_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 5:
                    $item->setCustomName('§r§6 Gravel Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'gravel_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::GRAVEL()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 6:
                    $item->setCustomName('§r§6 Diamond Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'diamond_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::DIAMOND_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 7:
                    $item->setCustomName('§r§6 OBSIDIAN Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'obsidian_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::OBSIDIAN()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 8:
                    $item->setCustomName('§r§6 Redstone Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'redstone_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::REDSTONE_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 9:
                    $item->setCustomName('§r§6 Lapis Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'lapis_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::LAPIS_LAZULI_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 10:
                    $item->setCustomName('§r§6 Emerlad Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'emerald_')->setString('Type', 'Miner')->setString('Upgrades', $Upgrades)->setString('TargetId', VanillaBlocks::EMERALD_ORE()->asItem()->getName()));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;
            }
        });
        $form->setTitle('Admin Minion Item Menu');
        $form->addButton('CobbleStone');
        $form->addButton('Iron');
        $form->addButton('Gold');
        $form->addButton('Clay');
        $form->addButton('Coal');
        $form->addButton('Gravel');
        $form->addButton('Diamond');
        $form->addButton('OBSIDIAN');
        $form->addButton('Redstone');
        $form->addButton('Lapis');
        $form->addButton('Emerald');
        $player->sendForm($form);
    }

    public static function sendSlayer(Player $player): void
    {
        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if (null === $data) {
                return;
            }
            $item = API::getItem(CustomItemIds::ZOMBIE_1);

            switch ($data) {
                case 0:
                    $item->setCustomName('§r§6 Zombie Minion I');
                    $Upgrades = 'Null, Null, Null';
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()->setInt('Level', 1)->setString('skin', 'zombie_')->setString('Type', 'Slayer')->setString('Upgrades', $Upgrades)->setString('TargetId', Zombie::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 1:
                    $item->setCustomName('§r§6 Slime Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'slime_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Slime::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 2:
                    $item->setCustomName('§r§6 Skeleton Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'skeleton_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Skeleton::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 3:
                    $item->setCustomName('§r§6 Spider Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'spider_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Spider::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 4:
                    $item->setCustomName('§r§6 Cave Spider Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'spider_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', CaveSpider::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 5:
                    $item->setCustomName('§r§6 Creeper Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'creeper_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Creeper::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 6:
                    $item->setCustomName('§r§6 Sheep Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'sheep_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Sheep::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 7:
                    $item->setCustomName('§r§6 Chicken Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'chicken_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Chicken::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 8:
                    $item->setCustomName('§r§6 Pig Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'pig_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Pig::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;

                case 9:
                    $item->setCustomName('§r§6 Cow Minion I');
                    $nbt = $item->getNamedTag();
                    $nbt->setTag('Information', CompoundTag::create()
                        ->setInt('Level', 1)
                        ->setString('skin', 'cow_')
                        ->setString('Type', 'Slayer')
                        ->setString('Upgrades', 'Null, Null, Null')
                        ->setString('TargetId', Cow::class));
                    $nbt->setString('minion', 'true');
                    $item->setNamedTag($nbt);
                    $player->getInventory()->addItem($item);

                    break;
            }
        });
        $form->setTitle('Admin Minion Item Menu');
        $form->addButton('Zombie');
        $form->addButton('Slime');
        $form->addButton('Skeleton');
        $form->addButton('Spider');
        $form->addButton('Cave Spider');
        $form->addButton('Creeper');
        $form->addButton('Sheep');
        $form->addButton('Chicken');
        $form->addButton('Pig');
        $form->addButton('Cow');

        $player->sendForm($form);
    }
}
