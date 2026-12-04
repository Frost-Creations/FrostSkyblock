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

use customiesdevs\customies\block\component\CollisionBoxComponent;
use customiesdevs\customies\block\component\GeometryComponent;
use customiesdevs\customies\block\component\LightEmissionComponent;
use customiesdevs\customies\block\component\MaterialInstancesComponent;
use customiesdevs\customies\block\component\SelectionBoxComponent;
use customiesdevs\customies\block\CustomiesBlockFactory;
use customiesdevs\customies\block\properties\Box;
use customiesdevs\customies\block\properties\Material;
use customiesdevs\customies\block\properties\RenderMethod;
use FrostNetwork\SkyblockCore\blocks\FarmLand;
use FrostNetwork\SkyblockCore\blocks\hyperFurnace;
use FrostNetwork\SkyblockCore\blocks\minionChest;
use FrostNetwork\SkyblockCore\blocks\portal\IslandPortal;
use FrostNetwork\SkyblockCore\blocks\tile\HyperFurnaceTile;
use FrostNetwork\SkyblockCore\blocks\tile\minionChestTile;
use FrostNetwork\SkyblockCore\blocks\VanillaBlock;
use FrostNetwork\SkyblockCore\blocks\VanillaHopper;
use FrostNetwork\SkyblockCore\Main;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockToolType;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\block\tile\Hopper;
use pocketmine\block\VanillaBlocks;
use pocketmine\data\bedrock\block\BlockTypeNames;
use pocketmine\data\bedrock\item\ItemTypeNames;
use pocketmine\data\bedrock\item\SavedItemData;
use pocketmine\item\StringToItemParser;
use pocketmine\math\Vector3;
use pocketmine\scheduler\AsyncTask;
use pocketmine\world\format\io\GlobalBlockStateHandlers;
use pocketmine\world\format\io\GlobalItemDataHandlers;

final class BlocksLoader
{
    public static function createMinionChest(): minionChest
    {
        $block = new minionChest(new BlockIdentifier(9899, minionChestTile::class), 'Minion Chest', new BlockTypeInfo(new BlockBreakInfo(1.5, BlockToolType::AXE)));
        $block->addComponent(new GeometryComponent('geometry.custom_chest'));
        $block->addComponent(new MaterialInstancesComponent([new Material(Material::TARGET_ALL, 'palladiumchest', RenderMethod::BLEND)]));
        $block->addComponent((new CollisionBoxComponent())->addBox(Box::defaultBox()));
        $block->addComponent(new SelectionBoxComponent(true, new Vector3(-8, 0, -8), new Vector3(16, 16, 16)));
        return $block;
    }

    public static function createHyperFurnaceOff(): hyperFurnace
    {
        $block = new hyperFurnace(new BlockIdentifier(9809, HyperFurnaceTile::class), 'Hyper Furnace', new BlockTypeInfo(new BlockBreakInfo(1.5, BlockToolType::PICKAXE)), 0);
        $block->addComponent(new GeometryComponent('geometry.geo.hyperfurnace'));
        $block->addComponent(new MaterialInstancesComponent([new Material(Material::TARGET_ALL, 'hyperfurnace_off', RenderMethod::OPAQUE)]));
        $block->addComponent(new LightEmissionComponent(0));
        $block->addComponent((new CollisionBoxComponent())->addBox(Box::defaultBox()));
        $block->addComponent(new SelectionBoxComponent(true, new Vector3(-8, 0, -8), new Vector3(16, 16, 16)));
        return $block;
    }

    public static function createHyperFurnaceLit(): hyperFurnace
    {
        $block = new hyperFurnace(new BlockIdentifier(9811, HyperFurnaceTile::class), 'Hyper Furnace', new BlockTypeInfo(BlockBreakInfo::indestructible(0.0)), 13);
        $block->addComponent(new GeometryComponent('geometry.geo.hyperfurnace'));
        $block->addComponent(new MaterialInstancesComponent([new Material(Material::TARGET_ALL, 'hyperfurnace_lit', RenderMethod::OPAQUE)]));
        $block->addComponent(new LightEmissionComponent(13));
        $block->addComponent((new CollisionBoxComponent())->addBox(Box::defaultBox()));
        $block->addComponent(new SelectionBoxComponent(true, new Vector3(-8, 0, -8), new Vector3(16, 16, 16)));
        return $block;
    }

    public static function createIslandPortal(): IslandPortal
    {
        $block = new IslandPortal(new BlockIdentifier(9810), 'Island Portal', new BlockTypeInfo(BlockBreakInfo::indestructible(0.0)));
        $block->addComponent(new GeometryComponent('geometry.frost'));
        $block->addComponent(new MaterialInstancesComponent([new Material(Material::TARGET_ALL, 'portal', RenderMethod::ALPHA_TEST)]));
        $block->addComponent(new CollisionBoxComponent(false));
        $block->addComponent(new SelectionBoxComponent(true, new Vector3(-8, 0, -8), new Vector3(16, 16, 16)));
        return $block;
    }

    public static function init(): void
    {
        self::registerBlocks();
        self::registerAsync();
        self::registerFarmLand();

        CustomiesBlockFactory::getInstance()->registerBlock(static fn () => self::createMinionChest(), 'frost:minionchest');
        CustomiesBlockFactory::getInstance()->registerBlock(static fn () => self::createHyperFurnaceOff(), 'frost:hyperfurnace');
        CustomiesBlockFactory::getInstance()->registerBlock(static fn () => self::createHyperFurnaceLit(), 'frost:hyperfurnace_lit');
        CustomiesBlockFactory::getInstance()->registerBlock(static fn () => self::createIslandPortal(), 'frost:island_portal');

        $oldHopper = VanillaBlocks::HOPPER();
        $newHopper = new VanillaHopper(
            new BlockIdentifier($oldHopper->getTypeId(), Hopper::class),
            $oldHopper->getName(),
            new BlockTypeInfo($oldHopper->getBreakInfo(), $oldHopper->getTypeTags())
        );

        (function (VanillaHopper $block): void {
            $typeId = $block->getTypeId();
            RuntimeBlockStateRegistry::getInstance()->typeIndex[$typeId] = clone $block;
            foreach ($block->generateStatePermutations() as $v) {
                RuntimeBlockStateRegistry::getInstance()->fillStaticArrays($v->getStateId(), $v);
            }
        })->call(RuntimeBlockStateRegistry::getInstance(), $newHopper);

        $reflection = new \ReflectionClass(VanillaBlocks::class);

        /** @var array<string, Block> $blocks */
        $blocks = $reflection->getStaticPropertyValue('members');
        $blocks[mb_strtoupper('hopper')] = clone $newHopper;
        $reflection->setStaticPropertyValue('members', $blocks);

        (function (string $id, \Closure $deserializer): void {
            GlobalItemDataHandlers::getDeserializer()->map($id, $deserializer);
        })->call(
            GlobalItemDataHandlers::getDeserializer(),
            ItemTypeNames::HOPPER,
            fn (SavedItemData $data) => clone $newHopper->asItem()
        );

        (function (Block $block, \Closure $serializer): void {
            GlobalItemDataHandlers::getSerializer()->blockItemSerializers[$block->getTypeId()] = $serializer;
        })->call(
            GlobalItemDataHandlers::getSerializer(),
            $newHopper,
            fn () => new SavedItemData(ItemTypeNames::HOPPER)
        );
    }

    public static function registerBlocks(): void
    {
        self::registerSimpleBlock(BlockTypeNames::END_PORTAL, VanillaBlock::END_PORTAL(), ['end_portal']);
        self::registerSimpleBlock(BlockTypeNames::MOSS_BLOCK, VanillaBlock::MOSS_BLOCK(), ['moss_block']);
        self::registerSimpleBlock(BlockTypeNames::MOSS_CARPET, VanillaBlock::MOSS_CARPET(), ['moss_carpet']);
        self::registerSimpleBlock(BlockTypeNames::AZALEA, VanillaBlock::AZALEA(), ['azalea']);
        self::registerSimpleBlock(BlockTypeNames::FLOWERING_AZALEA, VanillaBlock::FLOWERING_AZALEA(), ['flowering_azalea']);
        self::registerSimpleBlock(BlockTypeNames::DRIPSTONE_BLOCK, VanillaBlock::DRIPSTONE_BLOCK(), ['dripstone_block']);
    }

    public static function registerAsync(): void
    {
        Main::getInstance()->getServer()->getAsyncPool()->addWorkerStartHook(function (int $worker): void {
            Main::getInstance()->getServer()->getAsyncPool()->submitTaskToWorker(new class extends AsyncTask {
                public function onRun(): void
                {
                    BlocksLoader::registerBlocks();
                }
            }, $worker);
        });
    }

    public static function registerFarmLand(): void
    {
        $oldFarmLand = VanillaBlocks::FARMLAND();
        $newFarmLand = new FarmLand(
            new BlockIdentifier($oldFarmLand->getTypeId()),
            $oldFarmLand->getName(),
            new BlockTypeInfo($oldFarmLand->getBreakInfo(), $oldFarmLand->getTypeTags())
        );

        (function (FarmLand $block): void {
            $typeId = $block->getTypeId();
            RuntimeBlockStateRegistry::getInstance()->typeIndex[$typeId] = clone $block;
            foreach ($block->generateStatePermutations() as $v) {
                RuntimeBlockStateRegistry::getInstance()->fillStaticArrays($v->getStateId(), $v);
            }
        })->call(RuntimeBlockStateRegistry::getInstance(), $newFarmLand);

        $reflection = new \ReflectionClass(VanillaBlocks::class);

        /** @var array<string, Block> $blocks */
        $blocks = $reflection->getStaticPropertyValue('members');
        $blocks[mb_strtoupper('farmland')] = clone $newFarmLand;
        $reflection->setStaticPropertyValue('members', $blocks);
    }

    private static function registerSimpleBlock(string $id, Block $block, array $stringToItemParserNames): void
    {
        RuntimeBlockStateRegistry::getInstance()->register($block);

        GlobalBlockStateHandlers::getDeserializer()->mapSimple($id, fn () => clone $block);
        GlobalBlockStateHandlers::getSerializer()->mapSimple($block, $id);

        foreach ($stringToItemParserNames as $name) {
            if (null === StringToItemParser::getInstance()->parse($name)) {
                StringToItemParser::getInstance()->registerBlock($name, fn () => clone $block);
            }
        }
    }
}
