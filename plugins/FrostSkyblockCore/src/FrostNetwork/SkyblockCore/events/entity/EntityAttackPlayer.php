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

namespace FrostNetwork\SkyblockCore\events\entity;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\event\Cancellable;
use pocketmine\event\CancellableTrait;
use pocketmine\event\Event;

class EntityAttackPlayer extends Event implements Cancellable
{
    use CancellableTrait;

    /** @var array<string, int> */
    private array $damageAmplifiers = [];

    /** @var array<string, int> */
    private array $damageReducers = [];

    /** @var array<string, int> */
    private array $damageMultipliers = [];

    /** @var array<string, int> */
    private array $damageDividers = [];

    public function __construct(
        protected Mob $entity,
        protected FrostPlayer $player,
        protected float $baseDamage,
        protected float $knockback = 0.4,
    ) {}

    public function getKnockback(): float
    {
        return $this->knockback;
    }

    public function setKnockback(float $knockback): void
    {
        $this->knockback = $knockback;
    }

    public function increaseDamage(float $damage, string $cause): void
    {
        $this->damageAmplifiers[$cause] = $damage;
    }

    public function decreaseDamage(float $damage, string $cause): void
    {
        $this->damageReducers[$cause] = $damage;
    }

    public function multiplyDamage(float $multiplier, string $cause): void
    {
        $this->damageMultipliers[$cause] = $multiplier;
    }

    public function divideDamage(float $divider, string $cause): void
    {
        $this->damageDividers[$cause] = $divider;
    }

    public function getFinalDamage(): float
    {
        $damage = $this->getBaseDamage();
        $damage += array_sum($this->damageAmplifiers);
        $damage -= array_sum($this->damageReducers);
        $damage *= array_sum($this->damageMultipliers) + 1;
        $damage /= array_sum($this->damageDividers) + 1;

        return $damage;
    }

    public function getEntity(): Mob
    {
        return $this->entity;
    }

    public function getPlayer(): FrostPlayer
    {
        return $this->player;
    }

    public function getBaseDamage(): float
    {
        return $this->baseDamage;
    }

    public function setBaseDamage(float $damage): void
    {
        $this->baseDamage = $damage;
    }
}
