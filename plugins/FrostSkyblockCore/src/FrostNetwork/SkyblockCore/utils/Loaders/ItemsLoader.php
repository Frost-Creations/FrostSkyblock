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

namespace FrostNetwork\SkyblockCore\utils\Loaders;

use customiesdevs\customies\item\CustomiesItemFactory;
use FrostNetwork\SkyblockCore\utils\Utils;
use FrostNetwork\SkyblockCore\items\accessorys\hasteArtifact;
use FrostNetwork\SkyblockCore\items\accessorys\hasteRing;
use FrostNetwork\SkyblockCore\items\accessorys\intimidationTalisman;
use FrostNetwork\SkyblockCore\items\accessorys\mineAffinity;
use FrostNetwork\SkyblockCore\items\accessorys\scavengerTalisman;
use FrostNetwork\SkyblockCore\items\accessorys\skeletonTalisman;
use FrostNetwork\SkyblockCore\items\accessorys\villageAffinity;
use FrostNetwork\SkyblockCore\items\accessorys\zombieTalisman;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\minionItems\AutoSmelter;
use FrostNetwork\SkyblockCore\items\minionItems\Compactor;
use FrostNetwork\SkyblockCore\items\minionItems\CustomSkin;
use FrostNetwork\SkyblockCore\items\minionItems\DiamondSpreading;
use FrostNetwork\SkyblockCore\items\minionitems\enchantedLava;
use FrostNetwork\SkyblockCore\items\minionItems\FlintShovel;
use FrostNetwork\SkyblockCore\items\minionItems\ItemMinions;
use FrostNetwork\SkyblockCore\items\minionItems\SuperCompactor;
use FrostNetwork\SkyblockCore\items\skyblockItems\bait\MinnowBait;
use FrostNetwork\SkyblockCore\items\skyblockItems\BuilderWandItem;
use FrostNetwork\SkyblockCore\items\skyblockItems\Coins;
use FrostNetwork\SkyblockCore\items\skyblockitems\enchantedBook;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\AwkwardPotion;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\GlowstoneDust;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemBoots;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemChestplate;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemHat;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemHelmet;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemLeggings;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\hardenedDiamond\HardenedDiamondBoots;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\hardenedDiamond\HardenedDiamondChestplate;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\hardenedDiamond\HardenedDiamondHelmet;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\hardenedDiamond\HardenedDiamondLeggings;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\perfect\PerfectBoots;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\perfect\PerfectChestplate;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\perfect\PerfectHelmet;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\perfect\PerfectLeggings;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\prospecting\ProspectingBoots;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\prospecting\ProspectingChestplate;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\prospecting\ProspectingHelmet;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\prospecting\ProspectingLeggings;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\HastePotion;
use FrostNetwork\SkyblockCore\items\skyblockItems\BoosterCookie;
use FrostNetwork\SkyblockCore\items\skyblockItems\CrystallizedHeart;
use FrostNetwork\SkyblockCore\items\skyblockItems\Lock;
use FrostNetwork\SkyblockCore\items\skyblockItems\RevenantFlesh;
use FrostNetwork\SkyblockCore\items\skyblockItems\potions\SplashHastePotion;
use FrostNetwork\SkyblockCore\items\skyblockItems\UndeadCatalyst;
use FrostNetwork\SkyblockCore\items\skyblockItems\ZombieHeart;
use FrostNetwork\SkyblockCore\items\skyblockItems\portal\GoldPortal;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\BeginnerSack;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\LargeEnchantedSack;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\LargeSack;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\MediumSack;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\SmallSack;
use FrostNetwork\SkyblockCore\items\skyblockItems\SkyblockMenuItem;
use FrostNetwork\SkyblockCore\items\skyblockItems\StonePlatform;
use FrostNetwork\SkyblockCore\items\skyblockItems\TargetDummy;
use FrostNetwork\SkyblockCore\items\skyblockItems\WeatherStick;
use FrostNetwork\SkyblockCore\items\tools\fishingRod\FishingRod;
use FrostNetwork\SkyblockCore\items\tools\hoe\RookieHoe;
use FrostNetwork\SkyblockCore\items\vanillaItems\Armors\Boots;
use FrostNetwork\SkyblockCore\items\vanillaItems\Armors\Chestplate;
use FrostNetwork\SkyblockCore\items\vanillaItems\Armors\Helmet;
use FrostNetwork\SkyblockCore\items\vanillaItems\Armors\Leggings;
use FrostNetwork\SkyblockCore\items\vanillaItems\Tools\VanillaAxe;
use FrostNetwork\SkyblockCore\items\vanillaItems\Tools\VanillaHoe;
use FrostNetwork\SkyblockCore\items\vanillaItems\Tools\VanillaPickaxe;
use FrostNetwork\SkyblockCore\items\vanillaItems\Tools\VanillaShovel;
use FrostNetwork\SkyblockCore\items\vanillaItems\Tools\VanillaSword;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaBow;
use FrostNetwork\SkyblockCore\items\weapons\CleaverSword;
use FrostNetwork\SkyblockCore\items\weapons\FancySword;
use FrostNetwork\SkyblockCore\items\weapons\GolemSword;
use FrostNetwork\SkyblockCore\items\weapons\RogueSword;
use FrostNetwork\SkyblockCore\items\weapons\UndeadSword;
use pocketmine\block\VanillaBlocks;
use pocketmine\crafting\CraftingManagerFromDataHelper;
use pocketmine\data\bedrock\item\ItemTypeNames;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\StringToItemParser;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\VanillaArmorMaterials;
use pocketmine\item\VanillaItems;
use pocketmine\Server;
use Symfony\Component\Filesystem\Path;

class ItemsLoader
{
    public static function init(): void
    {
        $factory = CustomiesItemFactory::getInstance();
        $factory->registerItem(SkyblockMenuItem::class, CustomItemIds::SKYBLOCK_MENU, 'Skyblock Menu', 'menu');
        $factory->registerItem(SkyblockMenuItem::class, CustomItemIds::INV, 'inv', 'inv'); // just a invsible item!!
        $factory->registerItem(AutoSmelter::class, CustomItemIds::AUTOSMELTER, 'Auto Smelter', 'auto_smelter');
        $factory->registerItem(ItemMinions::class, CustomItemIds::UPDATE, 'Update', 'upgrade');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COLLECT, 'Collect', 'collect');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REMOVE, 'Update', 'remove');
        $factory->registerItem(Compactor::class, CustomItemIds::COMPACTOR, 'Compactor', 'compactor');
        $factory->registerItem(CustomSkin::class, CustomItemIds::CUSTOM_SKIN, "Legend's Skin", 'technoblade_skin');
        $factory->registerItem(DiamondSpreading::class, CustomItemIds::DIAMONDSPREADING, 'Diamond Spreading', 'diamond_spreading');
        $factory->registerItem(FlintShovel::class, CustomItemIds::FLINT_SHOVEL, 'Flint Shovel', 'flint_shovel');
        $factory->registerItem(BuilderWandItem::class, CustomItemIds::BUILDER_WAND, 'Build Wand', 'blaze_rod');
        $factory->registerItem(Coins::class, CustomItemIds::COINS, 'Coins', 'coins');
        $factory->registerItem(Lock::class, CustomItemIds::LOCK, 'Lock', 'lock');
        $factory->registerItem(RevenantFlesh::class, CustomItemIds::REVENANT_FLESH, 'Revenant Flesh', 'revenant_flesh');
        $factory->registerItem(BoosterCookie::class, CustomItemIds::BOOSTER_COOKIE, 'Booster Cookie', 'booster_cookie');

        $factory->registerItem(TargetDummy::class, CustomItemIds::TRAGET_DUMMY, 'Dummy');

        $factory->registerItem(enchantedBook::class, CustomItemIds::ENCHENTED_BOOK, 'Enchanted Book', 'book');

        $factory->registerItem(zombieTalisman::class, CustomItemIds::ZOMBIE_TALISMAN, 'Zombie Talisman');
        $factory->registerItem(skeletonTalisman::class, CustomItemIds::SKELETON_TALISMAN, 'Skeleton Talisman');
        $factory->registerItem(villageAffinity::class, CustomItemIds::VILLAGE_AFFINITY_TALISMAN, 'Village Affinity');
        $factory->registerItem(mineAffinity::class, CustomItemIds::MINE_AFFINITY_TALISMAN, 'Mine Affinity');
        $factory->registerItem(intimidationTalisman::class, CustomItemIds::INTIMIDATION_TALISMAN, 'Intimidation Talisman');
        $factory->registerItem(scavengerTalisman::class, CustomItemIds::SCAVENGER_TALISMAN, 'Scavenger Talisman');

        $factory->registerItem(RogueSword::class, CustomItemIds::ROGUE_SWORD, 'Rogue Sword');
        $factory->registerItem(CleaverSword::class, CustomItemIds::CLEAVER, 'Cleaver Sword');
        $factory->registerItem(FancySword::class, CustomItemIds::FANCY_SWORD, 'Fancy asword');
        $factory->registerItem(UndeadSword::class, CustomItemIds::UNDEAD_SWORD, 'Undead Sword');
        $factory->registerItem(GolemSword::class, CustomItemIds::GOLEM_SWORD, 'Golem Sword', 'golem_sword');

        $factory->registerItem(RookieHoe::class, CustomItemIds::ROOKIEHOE, 'Rookiehoe');

        $factory->registerItem(MinnowBait::class, CustomItemIds::MINNIOW_BAIT, 'Minnow Bait');

        $factory->registerItem(GolemHelmet::class, CustomItemIds::GOLEM_HELMET, 'Golem Helmet', 'golem_helmet');
        $factory->registerItem(GolemChestplate::class, CustomItemIds::GOLEM_CHESTPLATE, 'Golem Chestplate', 'golem_chestplate');
        $factory->registerItem(GolemLeggings::class, CustomItemIds::GOLEM_LEGGINGS, 'Golem Leggings', 'golem_leggings');
        $factory->registerItem(GolemBoots::class, CustomItemIds::GOLEM_BOOTS, 'Golem Boots', 'golem_boots');
        $factory->registerItem(GolemHat::class, CustomItemIds::GOLEM_HAT, 'Golem Hat', 'golem_hat');

        $factory->registerItem(ProspectingHelmet::class, CustomItemIds::PROSPECTING_HELMET, 'Prospecting Helmet', 'prospecting_armor_helmet');
        $factory->registerItem(ProspectingChestplate::class, CustomItemIds::PROSPECTING_CHESTPLATE, 'Prospecting Chestplate', 'prospecting_armor_chestplate');
        $factory->registerItem(ProspectingLeggings::class, CustomItemIds::PROSPECTING_LEGGINGS, 'Prospecting Leggings', 'prospecting_armor_leggings');
        $factory->registerItem(ProspectingBoots::class, CustomItemIds::PROSPECTING_BOOTS, 'Prospecting Boots', 'prospecting_armor_boots');

        $factory->registerItem(HardenedDiamondHelmet::class, CustomItemIds::HARDENED_DIAMOND_HELMET, 'Hardened Diamond Helmet', 'hardened_diamond_helmet');
        $factory->registerItem(HardenedDiamondChestplate::class, CustomItemIds::HARDENED_DIAMOND_CHESTPLATE, 'Hardened Diamond Chestplate', 'hardened_diamond_chestplate');
        $factory->registerItem(HardenedDiamondLeggings::class, CustomItemIds::HARDENED_DIAMOND_LEGGINGS, 'Hardened Diamond Leggings', 'hardened_diamond_leggings');
        $factory->registerItem(HardenedDiamondBoots::class, CustomItemIds::HARDENED_DIAMOND_BOOTS, 'Hardened Diamond Boots', 'hardened_diamond_boots');

        for ($tier = 1; $tier <= 13; $tier++) {
            $roman = Utils::roman($tier);
            $factory->registerItem(static fn () => new PerfectHelmet(new ItemIdentifier(ItemTypeIds::newId()), "Perfect Helmet - Tier {$roman}", $tier, "perfect_{$tier}_helmet"), CustomItemIds::PREFIX . "perfect_{$tier}_helmet", "Perfect Helmet - Tier {$roman}", "perfect_{$tier}_helmet");
            $factory->registerItem(static fn () => new PerfectChestplate(new ItemIdentifier(ItemTypeIds::newId()), "Perfect Chestplate - Tier {$roman}", $tier, "perfect_{$tier}_chestplate"), CustomItemIds::PREFIX . "perfect_{$tier}_chestplate", "Perfect Chestplate - Tier {$roman}", "perfect_{$tier}_chestplate");
            $factory->registerItem(static fn () => new PerfectLeggings(new ItemIdentifier(ItemTypeIds::newId()), "Perfect Leggings - Tier {$roman}", $tier, "perfect_{$tier}_leggings"), CustomItemIds::PREFIX . "perfect_{$tier}_leggings", "Perfect Leggings - Tier {$roman}", "perfect_{$tier}_leggings");
            $factory->registerItem(static fn () => new PerfectBoots(new ItemIdentifier(ItemTypeIds::newId()), "Perfect Boots - Tier {$roman}", $tier, "perfect_{$tier}_boots"), CustomItemIds::PREFIX . "perfect_{$tier}_boots", "Perfect Boots - Tier {$roman}", "perfect_{$tier}_boots");
        }

        $factory->overideItem(static fn () => new VanillaPickaxe(new ItemIdentifier(VanillaItems::WOODEN_PICKAXE()->getTypeId()), VanillaItems::WOODEN_PICKAXE()->getName(), 'wood_pickaxe', 2, 1, 15, ''), VanillaItems::WOODEN_PICKAXE(), 'frost:wooden_pickaxe');
        $factory->overideItem(static fn () => new VanillaPickaxe(new ItemIdentifier(VanillaItems::GOLDEN_PICKAXE()->getTypeId()), VanillaItems::GOLDEN_PICKAXE()->getName(), 'gold_pickaxe', 12, 2, 15, ''), VanillaItems::GOLDEN_PICKAXE(), 'frost:golden_pickaxe');
        $factory->overideItem(static fn () => new VanillaPickaxe(new ItemIdentifier(VanillaItems::STONE_PICKAXE()->getTypeId()), VanillaItems::STONE_PICKAXE()->getName(), 'stone_pickaxe', 4, 3, 20, ''), VanillaItems::STONE_PICKAXE(), 'frost:stone_pickaxe');
        $factory->overideItem(static fn () => new VanillaPickaxe(new ItemIdentifier(VanillaItems::IRON_PICKAXE()->getTypeId()), VanillaItems::IRON_PICKAXE()->getName(), 'iron_pickaxe', 6, 4, 25, ''), VanillaItems::IRON_PICKAXE(), 'frost:iron_pickaxe');
        $factory->overideItem(static fn () => new VanillaPickaxe(new ItemIdentifier(VanillaItems::DIAMOND_PICKAXE()->getTypeId()), VanillaItems::DIAMOND_PICKAXE()->getName(), 'diamond_pickaxe', 8, 5, 30, ''), VanillaItems::DIAMOND_PICKAXE(), 'frost:diamond_pickaxe');

        $factory->overideItem(static fn () => new VanillaAxe(new ItemIdentifier(VanillaItems::WOODEN_AXE()->getTypeId()), VanillaItems::WOODEN_AXE()->getName(), 'wood_axe', 2, 1, 10, ''), VanillaItems::WOODEN_AXE(), 'frost:wooden_axe');
        $factory->overideItem(static fn () => new VanillaAxe(new ItemIdentifier(VanillaItems::GOLDEN_AXE()->getTypeId()), VanillaItems::GOLDEN_AXE()->getName(), 'gold_axe', 12, 2, 15, ''), VanillaItems::GOLDEN_AXE(), 'frost:golden_axe');
        $factory->overideItem(static fn () => new VanillaAxe(new ItemIdentifier(VanillaItems::STONE_AXE()->getTypeId()), VanillaItems::STONE_AXE()->getName(), 'stone_axe', 4, 3, 20, ''), VanillaItems::STONE_AXE(), 'frost:stone_axe');
        $factory->overideItem(static fn () => new VanillaAxe(new ItemIdentifier(VanillaItems::IRON_AXE()->getTypeId()), VanillaItems::IRON_AXE()->getName(), 'iron_axe', 6, 4, 25, ''), VanillaItems::IRON_AXE(), 'frost:iron_axe');
        $factory->overideItem(static fn () => new VanillaAxe(new ItemIdentifier(VanillaItems::DIAMOND_AXE()->getTypeId()), VanillaItems::DIAMOND_AXE()->getName(), 'diamond_axe', 8, 5, 30, ''), VanillaItems::DIAMOND_AXE(), 'frost:diamond_axe');

        $factory->overideItem(static fn () => new VanillaSword(new ItemIdentifier(VanillaItems::WOODEN_SWORD()->getTypeId()), VanillaItems::WOODEN_SWORD()->getName(), 'wood_sword', 2, 1, 20, ''), VanillaItems::WOODEN_SWORD(), 'frost:wooden_sword');
        $factory->overideItem(static fn () => new VanillaSword(new ItemIdentifier(VanillaItems::GOLDEN_SWORD()->getTypeId()), VanillaItems::GOLDEN_SWORD()->getName(), 'gold_sword', 12, 2, 20, ''), VanillaItems::GOLDEN_SWORD(), 'frost:golden_sword');
        $factory->overideItem(static fn () => new VanillaSword(new ItemIdentifier(VanillaItems::STONE_SWORD()->getTypeId()), VanillaItems::STONE_SWORD()->getName(), 'stone_sword', 4, 3, 25, ''), VanillaItems::STONE_SWORD(), 'frost:stone_sword');
        $factory->overideItem(static fn () => new VanillaSword(new ItemIdentifier(VanillaItems::IRON_SWORD()->getTypeId()), VanillaItems::IRON_SWORD()->getName(), 'iron_sword', 6, 4, 30, ''), VanillaItems::IRON_SWORD(), 'frost:iron_sword');
        $factory->overideItem(static fn () => new VanillaSword(new ItemIdentifier(VanillaItems::DIAMOND_SWORD()->getTypeId()), VanillaItems::DIAMOND_SWORD()->getName(), 'diamond_sword', 8, 5, 35, ''), VanillaItems::DIAMOND_SWORD(), 'frost:diamond_sword');

        $factory->overideItem(static fn () => new VanillaShovel(new ItemIdentifier(VanillaItems::WOODEN_SHOVEL()->getTypeId()), VanillaItems::WOODEN_SHOVEL()->getName(), 'wood_shovel', 2, 1, 15, ''), VanillaItems::WOODEN_SHOVEL(), 'frost:wooden_shovel');
        $factory->overideItem(static fn () => new VanillaShovel(new ItemIdentifier(VanillaItems::GOLDEN_SHOVEL()->getTypeId()), VanillaItems::GOLDEN_SHOVEL()->getName(), 'gold_shovel', 12, 2, 15, ''), VanillaItems::GOLDEN_SHOVEL(), 'frost:golden_shovel');
        $factory->overideItem(static fn () => new VanillaShovel(new ItemIdentifier(VanillaItems::STONE_SHOVEL()->getTypeId()), VanillaItems::STONE_SHOVEL()->getName(), 'stone_shovel', 4, 3, 20, ''), VanillaItems::STONE_SHOVEL(), 'frost:stone_shovel');
        $factory->overideItem(static fn () => new VanillaShovel(new ItemIdentifier(VanillaItems::IRON_SHOVEL()->getTypeId()), VanillaItems::IRON_SHOVEL()->getName(), 'iron_shovel', 6, 4, 25, ''), VanillaItems::IRON_SHOVEL(), 'frost:iron_shovel');
        $factory->overideItem(static fn () => new VanillaShovel(new ItemIdentifier(VanillaItems::DIAMOND_SHOVEL()->getTypeId()), VanillaItems::DIAMOND_SHOVEL()->getName(), 'diamond_shovel', 8, 5, 30, ''), VanillaItems::DIAMOND_SHOVEL(), 'frost:diamond_shovel');

        $factory->overideItem(static fn () => new VanillaHoe(new ItemIdentifier(VanillaItems::WOODEN_HOE()->getTypeId()), VanillaItems::WOODEN_HOE()->getName(), 'wood_hoe', 2, 1, 15, ''), VanillaItems::WOODEN_HOE(), 'frost:wooden_hoe');
        $factory->overideItem(static fn () => new VanillaHoe(new ItemIdentifier(VanillaItems::GOLDEN_HOE()->getTypeId()), VanillaItems::GOLDEN_HOE()->getName(), 'gold_hoe', 12, 2, 15, ''), VanillaItems::GOLDEN_HOE(), 'frost:golden_hoe');
        $factory->overideItem(static fn () => new VanillaHoe(new ItemIdentifier(VanillaItems::STONE_HOE()->getTypeId()), VanillaItems::STONE_HOE()->getName(), 'stone_hoe', 4, 3, 20, ''), VanillaItems::STONE_HOE(), 'frost:stone_hoe');
        $factory->overideItem(static fn () => new VanillaHoe(new ItemIdentifier(VanillaItems::IRON_HOE()->getTypeId()), VanillaItems::IRON_HOE()->getName(), 'iron_hoe', 6, 4, 25, ''), VanillaItems::IRON_HOE(), 'frost:iron_hoe');
        $factory->overideItem(static fn () => new VanillaHoe(new ItemIdentifier(VanillaItems::DIAMOND_HOE()->getTypeId()), VanillaItems::DIAMOND_HOE()->getName(), 'diamond_hoe', 8, 5, 30, ''), VanillaItems::DIAMOND_HOE(), 'frost:diamond_hoe');

        $factory->overideItem(static fn () => new Helmet(new ItemIdentifier(VanillaItems::CHAINMAIL_HELMET()->getTypeId()), VanillaItems::CHAINMAIL_HELMET()->getName(), 'chainmail_helmet', VanillaArmorMaterials::CHAINMAIL(), 12, ''), VanillaItems::CHAINMAIL_HELMET(), 'frost:chainmail_helmet');
        $factory->overideItem(static fn () => new Helmet(new ItemIdentifier(VanillaItems::GOLDEN_HELMET()->getTypeId()), VanillaItems::GOLDEN_HELMET()->getName(), 'gold_helmet', VanillaArmorMaterials::GOLD(), 10, ''), VanillaItems::GOLDEN_HELMET(), 'frost:golden_helmet');
        $factory->overideItem(static fn () => new Helmet(new ItemIdentifier(VanillaItems::IRON_HELMET()->getTypeId()), VanillaItems::IRON_HELMET()->getName(), 'iron_helmet', VanillaArmorMaterials::IRON(), 12, ''), VanillaItems::IRON_HELMET(), 'frost:iron_helmet');
        $factory->overideItem(static fn () => new Helmet(new ItemIdentifier(VanillaItems::DIAMOND_HELMET()->getTypeId()), VanillaItems::DIAMOND_HELMET()->getName(), 'diamond_helmet', VanillaArmorMaterials::DIAMOND(), 15, ''), VanillaItems::DIAMOND_HELMET(), 'frost:diamond_helmet');

        $factory->overideItem(static fn () => new Chestplate(new ItemIdentifier(VanillaItems::CHAINMAIL_CHESTPLATE()->getTypeId()), VanillaItems::CHAINMAIL_CHESTPLATE()->getName(), 'chainmail_chestplate', VanillaArmorMaterials::CHAINMAIL(), 30, ''), VanillaItems::CHAINMAIL_CHESTPLATE(), 'frost:chainmail_chestplate');
        $factory->overideItem(static fn () => new Chestplate(new ItemIdentifier(VanillaItems::GOLDEN_CHESTPLATE()->getTypeId()), VanillaItems::GOLDEN_CHESTPLATE()->getName(), 'gold_chestplate', VanillaArmorMaterials::GOLD(), 25, ''), VanillaItems::GOLDEN_CHESTPLATE(), 'frost:golden_chestplate');
        $factory->overideItem(static fn () => new Chestplate(new ItemIdentifier(VanillaItems::IRON_CHESTPLATE()->getTypeId()), VanillaItems::IRON_CHESTPLATE()->getName(), 'iron_chestplate', VanillaArmorMaterials::IRON(), 30, ''), VanillaItems::IRON_CHESTPLATE(), 'frost:iron_chestplate');
        $factory->overideItem(static fn () => new Chestplate(new ItemIdentifier(VanillaItems::DIAMOND_CHESTPLATE()->getTypeId()), VanillaItems::DIAMOND_CHESTPLATE()->getName(), 'diamond_chestplate', VanillaArmorMaterials::DIAMOND(), 40, ''), VanillaItems::DIAMOND_CHESTPLATE(), 'frost:diamond_chestplate');

        $factory->overideItem(static fn () => new Leggings(new ItemIdentifier(VanillaItems::CHAINMAIL_LEGGINGS()->getTypeId()), VanillaItems::CHAINMAIL_LEGGINGS()->getName(), 'chainmail_leggings', VanillaArmorMaterials::CHAINMAIL(), 20, ''), VanillaItems::CHAINMAIL_LEGGINGS(), 'frost:chainmail_leggings');
        $factory->overideItem(static fn () => new Leggings(new ItemIdentifier(VanillaItems::GOLDEN_LEGGINGS()->getTypeId()), VanillaItems::GOLDEN_LEGGINGS()->getName(), 'gold_leggings', VanillaArmorMaterials::GOLD(), 15, ''), VanillaItems::GOLDEN_LEGGINGS(), 'frost:golden_leggings');
        $factory->overideItem(static fn () => new Leggings(new ItemIdentifier(VanillaItems::IRON_LEGGINGS()->getTypeId()), VanillaItems::IRON_LEGGINGS()->getName(), 'iron_leggings', VanillaArmorMaterials::IRON(), 25, ''), VanillaItems::IRON_LEGGINGS(), 'frost:iron_leggings');
        $factory->overideItem(static fn () => new Leggings(new ItemIdentifier(VanillaItems::DIAMOND_LEGGINGS()->getTypeId()), VanillaItems::DIAMOND_LEGGINGS()->getName(), 'diamond_leggings', VanillaArmorMaterials::DIAMOND(), 30, ''), VanillaItems::DIAMOND_LEGGINGS(), 'frost:diamond_leggings');

        $factory->overideItem(static fn () => new Boots(new ItemIdentifier(VanillaItems::CHAINMAIL_BOOTS()->getTypeId()), VanillaItems::CHAINMAIL_BOOTS()->getName(), 'chainmail_boots', VanillaArmorMaterials::CHAINMAIL(), 7, ''), VanillaItems::CHAINMAIL_BOOTS(), 'frost:chainmail_boots');
        $factory->overideItem(static fn () => new Boots(new ItemIdentifier(VanillaItems::GOLDEN_BOOTS()->getTypeId()), VanillaItems::GOLDEN_BOOTS()->getName(), 'gold_boots', VanillaArmorMaterials::GOLD(), 5, ''), VanillaItems::GOLDEN_BOOTS(), 'frost:golden_boots');
        $factory->overideItem(static fn () => new Boots(new ItemIdentifier(VanillaItems::IRON_BOOTS()->getTypeId()), VanillaItems::IRON_BOOTS()->getName(), 'iron_boots', VanillaArmorMaterials::IRON(), 10, ''), VanillaItems::IRON_BOOTS(), 'frost:iron_boots');
        $factory->overideItem(static fn () => new Boots(new ItemIdentifier(VanillaItems::DIAMOND_BOOTS()->getTypeId()), VanillaItems::DIAMOND_BOOTS()->getName(), 'diamond_boots', VanillaArmorMaterials::DIAMOND(), 15, ''), VanillaItems::DIAMOND_BOOTS(), 'frost:diamond_boots');

        $factory->overideItem(static fn () => new FishingRod(new ItemIdentifier(VanillaItems::FISHING_ROD()->getTypeId())), VanillaItems::FISHING_ROD(), ItemTypeNames::FISHING_ROD);

        $factory->overideItem(static fn () => new VanillaBow(new ItemIdentifier(VanillaItems::BOW()->getTypeId()), VanillaItems::BOW()->getName()), VanillaItems::BOW(), 'frost:bow');
        StringToItemParser::getInstance()->override('glowstone dust', fn() => VanillaItems::GLOWSTONE_DUST());
        StringToItemParser::getInstance()->override('glowstone_dust', fn() => VanillaItems::GLOWSTONE_DUST());
        StringToItemParser::getInstance()->override('glowstone', fn() => VanillaBlocks::GLOWSTONE()->asItem());
        // Recreating the creative inventory.
        CreativeInventory::reset();
        CreativeInventory::getInstance();

        /**
         * Overwriting the servers crafting manager.
         */
        (function (): void {
            Server::getInstance()->craftingManager = CraftingManagerFromDataHelper::make(Path::join(\pocketmine\BEDROCK_DATA_PATH, 'recipes'));
        })->call(Server::getInstance());

        $factory->registerItem(WeatherStick::class, CustomItemIds::WEATHER, 'Weather', 'weather_stick');
        $factory->registerItem(hasteRing::class, CustomItemIds::HASTE_RING, 'Haste Ring', 'haste_ring');
        $factory->registerItem(StonePlatform::class, CustomItemIds::STONE_PALTFORM, 'Stone Platform', 'stone_platform');
        $factory->registerItem(hasteArtifact::class, CustomItemIds::HASTE_ARTIFACT, 'Haste Artifact', 'haste_artifact');

        $factory->registerItem(HastePotion::class, CustomItemIds::HASTE_POTION, 'Haste Potion', 'haste_potion');
        $factory->registerItem(SplashHastePotion::class, CustomItemIds::SPLASH_HASTE_POTION, 'Splash Haste Potion', 'splash_haste_potion');
        $factory->registerItem(AwkwardPotion::class, CustomItemIds::AWKWARD_POTION, 'Awkward Potion', 'awkward_potion');
        $factory->registerItem(ZombieHeart::class, CustomItemIds::ZOMBIE_HEART, "Zombie's Heart", 'zombie_heart');
        $factory->registerItem(CrystallizedHeart::class, CustomItemIds::CRYSTALLIZED_HEART, "Crystallized Heart", 'crystallized_heart');
        $factory->registerItem(UndeadCatalyst::class, CustomItemIds::UNDEAD_CATALYST, "Undead Catalyst", 'undead_catalyst');
        $factory->registerItem(SuperCompactor::class, CustomItemIds::SUPER_COMPACTOR, 'Super-Compactor', 'super_compactor');
        $factory->registerItem(BeginnerSack::class, CustomItemIds::BEGINNER_SACK, 'Beginner Sack', 'beginner_sack');
        $factory->registerItem(SmallSack::class, CustomItemIds::SMALL_SACK, 'Small Sack', 'small_sack');
        $factory->registerItem(MediumSack::class, CustomItemIds::MEDIUM_SACK, 'Medium Sack', 'medium_sack');
        $factory->registerItem(LargeSack::class, CustomItemIds::LARGE_SACK, 'Large Sack', 'large_sack');
        $factory->registerItem(LargeEnchantedSack::class, CustomItemIds::LARGE_ENCHANTED_SACK, 'Large Enchanted Sack', 'large_enchanted_sack');
        $factory->registerItem(enchantedLava::class, CustomItemIds::ENCHENTED_LAVA, 'Enchanted Lava', 'enchanted_lava_bucket');
        $factory->registerItem(GoldPortal::class, CustomItemIds::GOLD_PORTAL, 'Gold Portal', 'gold_portal');

        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_1, 'cobblestone_1', 'cobblestone_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_2, 'cobblestone_2', 'cobblestone_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_3, 'cobblestone_3', 'cobblestone_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_4, 'cobblestone_4', 'cobblestone_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_5, 'cobblestone_5', 'cobblestone_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_6, 'cobblestone_6', 'cobblestone_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_7, 'cobblestone_7', 'cobblestone_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_8, 'cobblestone_8', 'cobblestone_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_9, 'cobblestone_9', 'cobblestone_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_10, 'cobblestone_10', 'cobblestone_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COBBLESTONE_11, 'cobblestone_11', 'cobblestone_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_1, 'acacia_1', 'acacia_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_2, 'acacia_2', 'acacia_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_3, 'acacia_3', 'acacia_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_4, 'acacia_4', 'acacia_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_5, 'acacia_5', 'acacia_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_6, 'acacia_6', 'acacia_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_7, 'acacia_7', 'acacia_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_8, 'acacia_8', 'acacia_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_9, 'acacia_9', 'acacia_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_10, 'acacia_10', 'acacia_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ACACIA_11, 'acacia_11', 'acacia_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_1, 'birch_1', 'birch_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_2, 'birch_2', 'birch_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_3, 'birch_3', 'birch_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_4, 'birch_4', 'birch_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_5, 'birch_5', 'birch_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_6, 'birch_6', 'birch_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_7, 'birch_7', 'birch_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_8, 'birch_8', 'birch_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_9, 'birch_9', 'birch_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_10, 'birch_10', 'birch_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BIRCH_11, 'birch_11', 'birch_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_1, 'blaze_1', 'blaze_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_2, 'blaze_2', 'blaze_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_3, 'blaze_3', 'blaze_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_4, 'blaze_4', 'blaze_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_5, 'blaze_5', 'blaze_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_6, 'blaze_6', 'blaze_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_7, 'blaze_7', 'blaze_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_8, 'blaze_8', 'blaze_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_9, 'blaze_9', 'blaze_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_10, 'blaze_10', 'blaze_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::BLAZE_11, 'blaze_11', 'blaze_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_1, 'cactus_1', 'cactus_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_2, 'cactus_2', 'cactus_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_3, 'cactus_3', 'cactus_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_4, 'cactus_4', 'cactus_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_5, 'cactus_5', 'cactus_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_6, 'cactus_6', 'cactus_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_7, 'cactus_7', 'cactus_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_8, 'cactus_8', 'cactus_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_9, 'cactus_9', 'cactus_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_10, 'cactus_10', 'cactus_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CACTUS_11, 'cactus_11', 'cactus_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_1, 'carrot_1', 'carrot_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_2, 'carrot_2', 'carrot_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_3, 'carrot_3', 'carrot_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_4, 'carrot_4', 'carrot_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_5, 'carrot_5', 'carrot_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_6, 'carrot_6', 'carrot_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_7, 'carrot_7', 'carrot_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_8, 'carrot_8', 'carrot_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_9, 'carrot_9', 'carrot_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_10, 'carrot_10', 'carrot_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CARROT_11, 'carrot_11', 'carrot_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_1, 'cave_spider_1', 'cave_spider_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_2, 'cave_spider_2', 'cave_spider_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_3, 'cave_spider_3', 'cave_spider_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_4, 'cave_spider_4', 'cave_spider_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_5, 'cave_spider_5', 'cave_spider_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_6, 'cave_spider_6', 'cave_spider_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_7, 'cave_spider_7', 'cave_spider_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_8, 'cave_spider_8', 'cave_spider_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_9, 'cave_spider_9', 'cave_spider_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_10, 'cave_spider_10', 'cave_spider_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CAVE_SPIDER_11, 'cave_spider_11', 'cave_spider_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_1, 'clay_1', 'clay_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_2, 'clay_2', 'clay_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_3, 'clay_3', 'clay_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_4, 'clay_4', 'clay_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_5, 'clay_5', 'clay_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_6, 'clay_6', 'clay_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_7, 'clay_7', 'clay_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_8, 'clay_8', 'clay_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_9, 'clay_9', 'clay_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_10, 'clay_10', 'clay_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CLAY_11, 'clay_11', 'clay_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_1, 'chicken_1', 'chicken_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_2, 'chicken_2', 'chicken_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_3, 'chicken_3', 'chicken_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_4, 'chicken_4', 'chicken_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_5, 'chicken_5', 'chicken_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_6, 'chicken_6', 'chicken_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_7, 'chicken_7', 'chicken_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_8, 'chicken_8', 'chicken_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_9, 'chicken_9', 'chicken_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_10, 'chicken_10', 'chicken_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CHICKEN_11, 'chicken_11', 'chicken_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_1, 'coal_1', 'coal_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_2, 'coal_2', 'coal_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_3, 'coal_3', 'coal_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_4, 'coal_4', 'coal_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_5, 'coal_5', 'coal_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_6, 'coal_6', 'coal_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_7, 'coal_7', 'coal_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_8, 'coal_8', 'coal_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_9, 'coal_9', 'coal_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_10, 'coal_10', 'coal_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COAL_11, 'coal_11', 'coal_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_1, 'cocoa_1', 'cocoa_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_2, 'cocoa_2', 'cocoa_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_3, 'cocoa_3', 'cocoa_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_4, 'cocoa_4', 'cocoa_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_5, 'cocoa_5', 'cocoa_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_6, 'cocoa_6', 'cocoa_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_7, 'cocoa_7', 'cocoa_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_8, 'cocoa_8', 'cocoa_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_9, 'cocoa_9', 'cocoa_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_10, 'cocoa_10', 'cocoa_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COCOA_11, 'cocoa_11', 'cocoa_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_1, 'cow_1', 'cow_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_2, 'cow_2', 'cow_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_3, 'cow_3', 'cow_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_4, 'cow_4', 'cow_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_5, 'cow_5', 'cow_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_6, 'cow_6', 'cow_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_7, 'cow_7', 'cow_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_8, 'cow_8', 'cow_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_9, 'cow_9', 'cow_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_10, 'cow_10', 'cow_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::COW_11, 'cow_11', 'cow_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_1, 'creeper_1', 'creeper_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_2, 'creeper_2', 'creeper_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_3, 'creeper_3', 'creeper_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_4, 'creeper_4', 'creeper_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_5, 'creeper_5', 'creeper_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_6, 'creeper_6', 'creeper_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_7, 'creeper_7', 'creeper_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_8, 'creeper_8', 'creeper_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_9, 'creeper_9', 'creeper_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_10, 'creeper_10', 'creeper_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::CREEPER_11, 'creeper_11', 'creeper_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_1, 'dark_oak_1', 'dark_oak_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_2, 'dark_oak_2', 'dark_oak_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_3, 'dark_oak_3', 'dark_oak_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_4, 'dark_oak_4', 'dark_oak_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_5, 'dark_oak_5', 'dark_oak_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_6, 'dark_oak_6', 'dark_oak_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_7, 'dark_oak_7', 'dark_oak_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_8, 'dark_oak_8', 'dark_oak_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_9, 'dark_oak_9', 'dark_oak_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_10, 'dark_oak_10', 'dark_oak_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DARK_OAK_11, 'dark_oak_11', 'dark_oak_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_1, 'diamond_1', 'diamond_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_2, 'diamond_2', 'diamond_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_3, 'diamond_3', 'diamond_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_4, 'diamond_4', 'diamond_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_5, 'diamond_5', 'diamond_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_6, 'diamond_6', 'diamond_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_7, 'diamond_7', 'diamond_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_8, 'diamond_8', 'diamond_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_9, 'diamond_9', 'diamond_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_10, 'diamond_10', 'diamond_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::DIAMOND_11, 'diamond_11', 'diamond_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_1, 'emerald_1', 'emerald_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_2, 'emerald_2', 'emerald_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_3, 'emerald_3', 'emerald_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_4, 'emerald_4', 'emerald_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_5, 'emerald_5', 'emerald_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_6, 'emerald_6', 'emerald_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_7, 'emerald_7', 'emerald_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_8, 'emerald_8', 'emerald_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_9, 'emerald_9', 'emerald_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_10, 'emerald_10', 'emerald_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::EMERALD_11, 'emerald_11', 'emerald_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_1, 'enderman_1', 'enderman_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_2, 'enderman_2', 'enderman_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_3, 'enderman_3', 'enderman_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_4, 'enderman_4', 'enderman_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_5, 'enderman_5', 'enderman_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_6, 'enderman_6', 'enderman_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_7, 'enderman_7', 'enderman_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_8, 'enderman_8', 'enderman_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_9, 'enderman_9', 'enderman_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_10, 'enderman_10', 'enderman_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDERMAN_11, 'enderman_11', 'enderman_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_1, 'endstone_1', 'endstone_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_2, 'endstone_2', 'endstone_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_3, 'endstone_3', 'endstone_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_4, 'endstone_4', 'endstone_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_5, 'endstone_5', 'endstone_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_6, 'endstone_6', 'endstone_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_7, 'endstone_7', 'endstone_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_8, 'endstone_8', 'endstone_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_9, 'endstone_9', 'endstone_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_10, 'endstone_10', 'endstone_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ENDSTONE_11, 'endstone_11', 'endstone_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_1, 'fishing_1', 'fishing_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_2, 'fishing_2', 'fishing_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_3, 'fishing_3', 'fishing_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_4, 'fishing_4', 'fishing_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_5, 'fishing_5', 'fishing_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_6, 'fishing_6', 'fishing_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_7, 'fishing_7', 'fishing_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_8, 'fishing_8', 'fishing_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_9, 'fishing_9', 'fishing_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_10, 'fishing_10', 'fishing_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FISHING_11, 'fishing_11', 'fishing_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_1, 'flower_1', 'flower_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_2, 'flower_2', 'flower_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_3, 'flower_3', 'flower_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_4, 'flower_4', 'flower_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_5, 'flower_5', 'flower_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_6, 'flower_6', 'flower_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_7, 'flower_7', 'flower_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_8, 'flower_8', 'flower_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_9, 'flower_9', 'flower_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_10, 'flower_10', 'flower_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::FLOWER_11, 'flower_11', 'flower_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_1, 'ghast_1', 'ghast_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_2, 'ghast_2', 'ghast_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_3, 'ghast_3', 'ghast_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_4, 'ghast_4', 'ghast_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_5, 'ghast_5', 'ghast_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_6, 'ghast_6', 'ghast_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_7, 'ghast_7', 'ghast_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_8, 'ghast_8', 'ghast_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_9, 'ghast_9', 'ghast_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_10, 'ghast_10', 'ghast_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GHAST_11, 'ghast_11', 'ghast_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_1, 'glowstone_1', 'glowstone_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_2, 'glowstone_2', 'glowstone_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_3, 'glowstone_3', 'glowstone_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_4, 'glowstone_4', 'glowstone_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_5, 'glowstone_5', 'glowstone_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_6, 'glowstone_6', 'glowstone_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_7, 'glowstone_7', 'glowstone_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_8, 'glowstone_8', 'glowstone_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_9, 'glowstone_9', 'glowstone_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_10, 'glowstone_10', 'glowstone_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GLOWSTONE_11, 'glowstone_11', 'glowstone_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_1, 'gold_1', 'gold_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_2, 'gold_2', 'gold_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_3, 'gold_3', 'gold_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_4, 'gold_4', 'gold_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_5, 'gold_5', 'gold_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_6, 'gold_6', 'gold_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_7, 'gold_7', 'gold_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_8, 'gold_8', 'gold_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_9, 'gold_9', 'gold_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_10, 'gold_10', 'gold_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GOLD_11, 'gold_11', 'gold_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_1, 'gravel_1', 'gravel_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_2, 'gravel_2', 'gravel_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_3, 'gravel_3', 'gravel_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_4, 'gravel_4', 'gravel_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_5, 'gravel_5', 'gravel_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_6, 'gravel_6', 'gravel_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_7, 'gravel_7', 'gravel_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_8, 'gravel_8', 'gravel_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_9, 'gravel_9', 'gravel_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_10, 'gravel_10', 'gravel_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::GRAVEL_11, 'gravel_11', 'gravel_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_1, 'ice_1', 'ice_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_2, 'ice_2', 'ice_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_3, 'ice_3', 'ice_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_4, 'ice_4', 'ice_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_5, 'ice_5', 'ice_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_6, 'ice_6', 'ice_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_7, 'ice_7', 'ice_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_8, 'ice_8', 'ice_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_9, 'ice_9', 'ice_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_10, 'ice_10', 'ice_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ICE_11, 'ice_11', 'ice_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_1, 'iron_1', 'iron_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_2, 'iron_2', 'iron_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_3, 'iron_3', 'iron_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_4, 'iron_4', 'iron_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_5, 'iron_5', 'iron_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_6, 'iron_6', 'iron_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_7, 'iron_7', 'iron_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_8, 'iron_8', 'iron_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_9, 'iron_9', 'iron_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_10, 'iron_10', 'iron_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::IRON_11, 'iron_11', 'iron_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_1, 'jungle_1', 'jungle_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_2, 'jungle_2', 'jungle_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_3, 'jungle_3', 'jungle_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_4, 'jungle_4', 'jungle_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_5, 'jungle_5', 'jungle_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_6, 'jungle_6', 'jungle_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_7, 'jungle_7', 'jungle_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_8, 'jungle_8', 'jungle_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_9, 'jungle_9', 'jungle_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_10, 'jungle_10', 'jungle_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::JUNGLE_11, 'jungle_11', 'jungle_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_1, 'lapis_1', 'lapis_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_2, 'lapis_2', 'lapis_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_3, 'lapis_3', 'lapis_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_4, 'lapis_4', 'lapis_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_5, 'lapis_5', 'lapis_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_6, 'lapis_6', 'lapis_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_7, 'lapis_7', 'lapis_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_8, 'lapis_8', 'lapis_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_9, 'lapis_9', 'lapis_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_10, 'lapis_10', 'lapis_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::LAPIS_11, 'lapis_11', 'lapis_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_1, 'magma_cube_1', 'magma_cube_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_2, 'magma_cube_2', 'magma_cube_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_3, 'magma_cube_3', 'magma_cube_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_4, 'magma_cube_4', 'magma_cube_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_5, 'magma_cube_5', 'magma_cube_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_6, 'magma_cube_6', 'magma_cube_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_7, 'magma_cube_7', 'magma_cube_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_8, 'magma_cube_8', 'magma_cube_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_9, 'magma_cube_9', 'magma_cube_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_10, 'magma_cube_10', 'magma_cube_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MAGMA_CUBE_11, 'magma_cube_11', 'magma_cube_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_1, 'melon_1', 'melon_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_2, 'melon_2', 'melon_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_3, 'melon_3', 'melon_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_4, 'melon_4', 'melon_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_5, 'melon_5', 'melon_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_6, 'melon_6', 'melon_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_7, 'melon_7', 'melon_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_8, 'melon_8', 'melon_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_9, 'melon_9', 'melon_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_10, 'melon_10', 'melon_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MELON_11, 'melon_11', 'melon_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_1, 'mushroom_1', 'mushroom_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_2, 'mushroom_2', 'mushroom_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_3, 'mushroom_3', 'mushroom_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_4, 'mushroom_4', 'mushroom_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_5, 'mushroom_5', 'mushroom_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_6, 'mushroom_6', 'mushroom_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_7, 'mushroom_7', 'mushroom_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_8, 'mushroom_8', 'mushroom_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_9, 'mushroom_9', 'mushroom_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_10, 'mushroom_10', 'mushroom_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::MUSHROOM_11, 'mushroom_11', 'mushroom_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_1, 'nether_wart_1', 'nether_wart_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_2, 'nether_wart_2', 'nether_wart_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_3, 'nether_wart_3', 'nether_wart_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_4, 'nether_wart_4', 'nether_wart_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_5, 'nether_wart_5', 'nether_wart_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_6, 'nether_wart_6', 'nether_wart_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_7, 'nether_wart_7', 'nether_wart_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_8, 'nether_wart_8', 'nether_wart_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_9, 'nether_wart_9', 'nether_wart_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_10, 'nether_wart_10', 'nether_wart_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::NETHER_WART_11, 'nether_wart_11', 'nether_wart_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_1, 'oak_1', 'oak_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_2, 'oak_2', 'oak_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_3, 'oak_3', 'oak_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_4, 'oak_4', 'oak_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_5, 'oak_5', 'oak_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_6, 'oak_6', 'oak_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_7, 'oak_7', 'oak_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_8, 'oak_8', 'oak_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_9, 'oak_9', 'oak_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_10, 'oak_10', 'oak_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OAK_11, 'oak_11', 'oak_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_1, 'obsidian_1', 'obsidian_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_2, 'obsidian_2', 'obsidian_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_3, 'obsidian_3', 'obsidian_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_4, 'obsidian_4', 'obsidian_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_5, 'obsidian_5', 'obsidian_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_6, 'obsidian_6', 'obsidian_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_7, 'obsidian_7', 'obsidian_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_8, 'obsidian_8', 'obsidian_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_9, 'obsidian_9', 'obsidian_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_10, 'obsidian_10', 'obsidian_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::OBSIDIAN_11, 'obsidian_11', 'obsidian_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_1, 'pig_1', 'pig_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_2, 'pig_2', 'pig_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_3, 'pig_3', 'pig_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_4, 'pig_4', 'pig_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_5, 'pig_5', 'pig_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_6, 'pig_6', 'pig_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_7, 'pig_7', 'pig_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_8, 'pig_8', 'pig_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_9, 'pig_9', 'pig_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_10, 'pig_10', 'pig_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PIG_11, 'pig_11', 'pig_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_1, 'potato_1', 'potato_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_2, 'potato_2', 'potato_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_3, 'potato_3', 'potato_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_4, 'potato_4', 'potato_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_5, 'potato_5', 'potato_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_6, 'potato_6', 'potato_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_7, 'potato_7', 'potato_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_8, 'potato_8', 'potato_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_9, 'potato_9', 'potato_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_10, 'potato_10', 'potato_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::POTATO_11, 'potato_11', 'potato_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_1, 'pumpkin_1', 'pumpkin_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_2, 'pumpkin_2', 'pumpkin_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_3, 'pumpkin_3', 'pumpkin_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_4, 'pumpkin_4', 'pumpkin_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_5, 'pumpkin_5', 'pumpkin_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_6, 'pumpkin_6', 'pumpkin_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_7, 'pumpkin_7', 'pumpkin_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_8, 'pumpkin_8', 'pumpkin_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_9, 'pumpkin_9', 'pumpkin_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_10, 'pumpkin_10', 'pumpkin_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::PUMPKIN_11, 'pumpkin_11', 'pumpkin_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_1, 'quartz_1', 'quartz_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_2, 'quartz_2', 'quartz_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_3, 'quartz_3', 'quartz_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_4, 'quartz_4', 'quartz_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_5, 'quartz_5', 'quartz_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_6, 'quartz_6', 'quartz_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_7, 'quartz_7', 'quartz_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_8, 'quartz_8', 'quartz_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_9, 'quartz_9', 'quartz_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_10, 'quartz_10', 'quartz_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::QUARTZ_11, 'quartz_11', 'quartz_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_1, 'rabbit_1', 'rabbit_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_2, 'rabbit_2', 'rabbit_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_3, 'rabbit_3', 'rabbit_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_4, 'rabbit_4', 'rabbit_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_5, 'rabbit_5', 'rabbit_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_6, 'rabbit_6', 'rabbit_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_7, 'rabbit_7', 'rabbit_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_8, 'rabbit_8', 'rabbit_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_9, 'rabbit_9', 'rabbit_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_10, 'rabbit_10', 'rabbit_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::RABBIT_11, 'rabbit_11', 'rabbit_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_1, 'redstone_1', 'redstone_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_2, 'redstone_2', 'redstone_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_3, 'redstone_3', 'redstone_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_4, 'redstone_4', 'redstone_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_5, 'redstone_5', 'redstone_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_6, 'redstone_6', 'redstone_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_7, 'redstone_7', 'redstone_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_8, 'redstone_8', 'redstone_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_9, 'redstone_9', 'redstone_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_10, 'redstone_10', 'redstone_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::REDSTONE_11, 'redstone_11', 'redstone_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_1, 'sand_1', 'sand_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_2, 'sand_2', 'sand_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_3, 'sand_3', 'sand_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_4, 'sand_4', 'sand_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_5, 'sand_5', 'sand_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_6, 'sand_6', 'sand_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_7, 'sand_7', 'sand_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_8, 'sand_8', 'sand_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_9, 'sand_9', 'sand_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_10, 'sand_10', 'sand_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SAND_11, 'sand_11', 'sand_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_1, 'sheep_1', 'sheep_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_2, 'sheep_2', 'sheep_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_3, 'sheep_3', 'sheep_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_4, 'sheep_4', 'sheep_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_5, 'sheep_5', 'sheep_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_6, 'sheep_6', 'sheep_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_7, 'sheep_7', 'sheep_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_8, 'sheep_8', 'sheep_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_9, 'sheep_9', 'sheep_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_10, 'sheep_10', 'sheep_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SHEEP_11, 'sheep_11', 'sheep_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_1, 'skeleton_1', 'skeleton_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_2, 'skeleton_2', 'skeleton_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_3, 'skeleton_3', 'skeleton_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_4, 'skeleton_4', 'skeleton_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_5, 'skeleton_5', 'skeleton_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_6, 'skeleton_6', 'skeleton_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_7, 'skeleton_7', 'skeleton_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_8, 'skeleton_8', 'skeleton_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_9, 'skeleton_9', 'skeleton_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_10, 'skeleton_10', 'skeleton_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SKELETON_11, 'skeleton_11', 'skeleton_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_1, 'slime_1', 'slime_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_2, 'slime_2', 'slime_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_3, 'slime_3', 'slime_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_4, 'slime_4', 'slime_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_5, 'slime_5', 'slime_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_6, 'slime_6', 'slime_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_7, 'slime_7', 'slime_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_8, 'slime_8', 'slime_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_9, 'slime_9', 'slime_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_10, 'slime_10', 'slime_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SLIME_11, 'slime_11', 'slime_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_1, 'spider_1', 'spider_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_2, 'spider_2', 'spider_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_3, 'spider_3', 'spider_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_4, 'spider_4', 'spider_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_5, 'spider_5', 'spider_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_6, 'spider_6', 'spider_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_7, 'spider_7', 'spider_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_8, 'spider_8', 'spider_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_9, 'spider_9', 'spider_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_10, 'spider_10', 'spider_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPIDER_11, 'spider_11', 'spider_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_1, 'spruce_1', 'spruce_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_2, 'spruce_2', 'spruce_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_3, 'spruce_3', 'spruce_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_4, 'spruce_4', 'spruce_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_5, 'spruce_5', 'spruce_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_6, 'spruce_6', 'spruce_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_7, 'spruce_7', 'spruce_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_8, 'spruce_8', 'spruce_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_9, 'spruce_9', 'spruce_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_10, 'spruce_10', 'spruce_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SPRUCE_11, 'spruce_11', 'spruce_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_1, 'sugar_cane_1', 'sugar_cane_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_2, 'sugar_cane_2', 'sugar_cane_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_3, 'sugar_cane_3', 'sugar_cane_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_4, 'sugar_cane_4', 'sugar_cane_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_5, 'sugar_cane_5', 'sugar_cane_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_6, 'sugar_cane_6', 'sugar_cane_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_7, 'sugar_cane_7', 'sugar_cane_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_8, 'sugar_cane_8', 'sugar_cane_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_9, 'sugar_cane_9', 'sugar_cane_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_10, 'sugar_cane_10', 'sugar_cane_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::SUGAR_CANE_11, 'sugar_cane_11', 'sugar_cane_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_1, 'wheat_1', 'wheat_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_2, 'wheat_2', 'wheat_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_3, 'wheat_3', 'wheat_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_4, 'wheat_4', 'wheat_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_5, 'wheat_5', 'wheat_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_6, 'wheat_6', 'wheat_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_7, 'wheat_7', 'wheat_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_8, 'wheat_8', 'wheat_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_9, 'wheat_9', 'wheat_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_10, 'wheat_10', 'wheat_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::WHEAT_11, 'wheat_11', 'wheat_11');

        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_1, 'zombie_1', 'zombie_1');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_2, 'zombie_2', 'zombie_2');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_3, 'zombie_3', 'zombie_3');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_4, 'zombie_4', 'zombie_4');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_5, 'zombie_5', 'zombie_5');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_6, 'zombie_6', 'zombie_6');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_7, 'zombie_7', 'zombie_7');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_8, 'zombie_8', 'zombie_8');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_9, 'zombie_9', 'zombie_9');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_10, 'zombie_10', 'zombie_10');
        $factory->registerItem(ItemMinions::class, CustomItemIds::ZOMBIE_11, 'zombie_11', 'zombie_11');
    }
}
