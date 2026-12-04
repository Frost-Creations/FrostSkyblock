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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\utils;

use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\SuspiciousStewType;
use pocketmine\utils\SingletonTrait;

final class SuspiciousStewTypeFlowerMap
{
    use SingletonTrait;

    /**
     * @var SuspiciousStewType[]
     *
     * @phpstan-var array<int, SuspiciousStewType>
     */
    private array $flowerToEnum = [];

    /**
     * @var Block[]
     *
     * @phpstan-var array<int, Block>
     */
    private array $enumToFlower = [];

    private function __construct()
    {
        $this->register(VanillaBlocks::POPPY(), SuspiciousStewType::POPPY());
        $this->register(VanillaBlocks::CORNFLOWER(), SuspiciousStewType::CORNFLOWER());

        $this->register(VanillaBlocks::ORANGE_TULIP(), SuspiciousStewType::TULIP());
        $this->register(VanillaBlocks::PINK_TULIP(), SuspiciousStewType::TULIP());
        $this->register(VanillaBlocks::RED_TULIP(), SuspiciousStewType::TULIP());
        $this->register(VanillaBlocks::WHITE_TULIP(), SuspiciousStewType::TULIP());

        $this->register(VanillaBlocks::AZURE_BLUET(), SuspiciousStewType::AZURE_BLUET());
        $this->register(VanillaBlocks::LILY_OF_THE_VALLEY(), SuspiciousStewType::LILY_OF_THE_VALLEY());
        $this->register(VanillaBlocks::DANDELION(), SuspiciousStewType::DANDELION());
        $this->register(VanillaBlocks::BLUE_ORCHID(), SuspiciousStewType::BLUE_ORCHID());
        $this->register(VanillaBlocks::ALLIUM(), SuspiciousStewType::ALLIUM());
        $this->register(VanillaBlocks::OXEYE_DAISY(), SuspiciousStewType::OXEYE_DAISY());
        $this->register(VanillaBlocks::WITHER_ROSE(), SuspiciousStewType::WITHER_ROSE());
    }

    public function fromFlower(Block $flower): ?SuspiciousStewType
    {
        return $this->flowerToEnum[$flower->getTypeId()] ?? null;
    }

    public function toFlower(SuspiciousStewType $type): Block
    {
        if (!isset($this->enumToFlower[$type->id()])) {
            throw new \InvalidArgumentException('Type does not have a mapped ID');
        }

        return $this->enumToFlower[$type->id()];
    }

    private function register(Block $flower, SuspiciousStewType $type): void
    {
        $this->flowerToEnum[$flower->getTypeId()] = $type;
        $this->enumToFlower[$type->id()] = $flower;
    }
}
