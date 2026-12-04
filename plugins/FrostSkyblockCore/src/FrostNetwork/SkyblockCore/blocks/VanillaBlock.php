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

namespace FrostNetwork\SkyblockCore\blocks;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Opaque;
use pocketmine\utils\CloningRegistryTrait;

/**
 * @method static Opaque MossBlock()
 * @method static Opaque MossCarpet()
 * @method static Opaque FloweringAzalea()
 * @method static Opaque DripstoneBlock()
 * @method static Opaque Azalea()
 */
final class VanillaBlock
{
    use CloningRegistryTrait;

    private function __construct()
    {
        // NOOP
    }

    protected static function setup(): void
    {
        self::register('end_portal', new Opaque(new BlockIdentifier(BlockTypeIds::newId()), 'End Portal', new BlockTypeInfo(BlockBreakInfo::instant())));
        self::register('moss_block', new Opaque(new BlockIdentifier(BlockTypeIds::newId()), 'Moss Block', new BlockTypeInfo(BlockBreakInfo::instant())));
        self::register('moss_carpet', new Opaque(new BlockIdentifier(BlockTypeIds::newId()), 'Moss Carpet', new BlockTypeInfo(BlockBreakInfo::instant())));
        self::register('flowering_azalea', new Opaque(new BlockIdentifier(BlockTypeIds::newId()), 'Flowering Azalea', new BlockTypeInfo(BlockBreakInfo::instant())));
        self::register('dripstone_block', new Opaque(new BlockIdentifier(BlockTypeIds::newId()), 'Dripstone Block', new BlockTypeInfo(BlockBreakInfo::instant())));
        self::register('azalea', new Opaque(new BlockIdentifier(BlockTypeIds::newId()), 'Azalea', new BlockTypeInfo(BlockBreakInfo::instant())));
    }

    /**
     * @return Block[]
     *
     * @phpstan-return array<string, Block>
     */
    public static function getAll(): array
    {
        // phpstan doesn't support generic traits yet :(
        // @var Block[] $result
        return self::_registryGetAll();
    }

    protected static function register(string $name, Block $block): void
    {
        self::_registryRegister($name, $block);
    }
}
