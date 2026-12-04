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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\data\bedrock;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\slime\SlimeType;
use pocketmine\utils\SingletonTrait;

final class SlimeTypeIdMap
{
    use SingletonTrait;

    /**
     * @var SlimeType[]
     *
     * @phpstan-var array<int, SlimeType>
     */
    private array $idToEnum = [];

    /**
     * @var int[]
     *
     * @phpstan-var array<int, int>
     */
    private array $enumToId = [];

    private function __construct()
    {
        $this->register(SlimeTypeIds::LARGE, SlimeType::LARGE());
        $this->register(SlimeTypeIds::MEDIUM, SlimeType::MEDIUM());
        $this->register(SlimeTypeIds::SMALL, SlimeType::SMALL());
    }

    public function fromId(int $id): ?SlimeType
    {
        return $this->idToEnum[$id] ?? null;
    }

    public function toId(SlimeType $type): int
    {
        if (!isset($this->enumToId[$type->id()])) {
            throw new \InvalidArgumentException('Type does not have a mapped ID');
        }

        return $this->enumToId[$type->id()];
    }

    private function register(int $id, SlimeType $type): void
    {
        $this->idToEnum[$id] = $type;
        $this->enumToId[$type->id()] = $id;
    }
}
