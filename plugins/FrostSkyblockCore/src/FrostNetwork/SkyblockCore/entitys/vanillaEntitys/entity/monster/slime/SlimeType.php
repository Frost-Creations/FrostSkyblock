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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\slime;

use Closure;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\utils\EnumTrait;

/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 *
 * @see build/generate-registry-annotations.php
 *
 * @generate-registry-docblock
 *
 * @method static SlimeType LARGE()
 * @method static SlimeType MEDIUM()
 * @method static SlimeType SMALL()
 */
final class SlimeType
{
    use EnumTrait {
        __construct as Enum___construct;
    }

    /**
     * @phpstan-param null|Closure() : Item[] $dropsGenerator
     */
    private function __construct(
        string $enumName,
        private float $scale,
        private int $health,
        private float $movementSpeed,
        private float $attackDamage,
        private ?SlimeType $splitType = null,
        private ?\Closure $dropsGenerator = null
    ) {
        $this->Enum___construct($enumName);
    }

    protected static function setup(): void
    {
        self::register(new self(
            'small',
            scale: 1,
            health: 1,
            movementSpeed: 0.3,
            attackDamage: 0,
            dropsGenerator: fn () => [VanillaItems::SLIMEBALL()->setCount(\mt_rand(0, 2))]
        ));
        self::register(new self(
            'medium',
            scale: 2,
            health: 4,
            movementSpeed: 0.4,
            attackDamage: 2,
            splitType: SlimeType::SMALL()
        ));
        self::register(new self(
            'large',
            scale: 4,
            health: 16,
            movementSpeed: 0.6,
            attackDamage: 4,
            splitType: SlimeType::MEDIUM()
        ));
    }

    public function getScale(): float
    {
        return $this->scale;
    }

    public function getHealth(): int
    {
        return $this->health;
    }

    public function getMovementSpeed(): float
    {
        return $this->movementSpeed;
    }

    public function getAttackDamage(): float
    {
        return $this->attackDamage;
    }

    public function getSplitType(): ?SlimeType
    {
        return $this->splitType;
    }

    /**
     * @phpstan-return null|Closure() : Item[]
     */
    public function getDropsGenerator(): ?\Closure
    {
        return $this->dropsGenerator;
    }
}
