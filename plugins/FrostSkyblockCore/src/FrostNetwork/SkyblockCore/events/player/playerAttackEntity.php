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

namespace FrostNetwork\SkyblockCore\events\player;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\ability\ItemAbility;
use pocketmine\entity\projectile\Projectile;
use pocketmine\event\Event;

class playerAttackEntity extends Event
{
    /** @var array<string, int> */
    private array $damageAmplifiers = [];

    /** @var array<string, int> */
    private array $damageReducers = [];

    /** @var array<string, int> */
    private array $damageMultipliers = [];

    /** @var array<string, int> */
    private array $damageDividers = [];

    private bool $isMagicDamage = false;

    private ?Projectile $projectile = null;

    private array $data = []; // this data will be available to do like "cleave: true" so cleave wont just create a chain of reactions

    public function __construct(private FrostPlayer $player, private Mob $entity, private float $damage, private bool $critical = false, private float $knockback = 0.4, private ?ItemAbility $cause = null) {}

    public function __toString(): string
    {
        $string = 'Damager:§c '.$this->player->getName();
        $string .= "\nEntity:§c ";
        $string .= "\nBase Damage (without modifiers):§c ".$this->getBaseDamage();
        $string .= "\nFinal Damage:§c ".$this->getFinalDamage();

        $string .= "\nDamage Increases: ";
        foreach ($this->damageMultipliers as $k => $v) {
            $string .= "\n{$k}:§c +{$v} x damage";
        }
        foreach ($this->damageAmplifiers as $k => $v) {
            $string .= "\n{$k}:§c +{$v} damage";
        }

        $string .= "\nDamage Reducers: ";
        foreach ($this->damageDividers as $k => $v) {
            $string .= "\n{$k}:§c -{$v} x damage";
        }
        foreach ($this->damageReducers as $k => $v) {
            $string .= "\n{$k}:§c -{$v} damage";
        }

        return $string;
    }

    public function setIsMagicDamage(bool $isMagicDamage): void
    {
        $this->isMagicDamage = $isMagicDamage;
    }

    public function getCause(): ?ItemAbility
    {
        return $this->cause;
    }

    public function setCause(?ItemAbility $cause): void
    {
        $this->cause = $cause;
    }

    public function isMagicDamage(): bool
    {
        return $this->isMagicDamage;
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

        if ($this->isMagicDamage()) {
            $damage += API::getFinalMagicDamage($damage, $this->player);
        }

        $damage += $damage * ($this->player->getSession()->getSkillDamage() / 100);

        return max(0, $damage);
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
        return $this->damage;
    }

    public function setBaseDamage(float $damage): void
    {
        $this->damage = $damage;
    }

    public function isCritical(): bool
    {
        return $this->critical;
    }

    public function setCritical(bool $critical): void
    {
        $this->critical = $critical;
    }

    public function getKnockback(): float
    {
        return $this->knockback;
    }

    public function setKnockback(float $knockback): void
    {
        $this->knockback = $knockback;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): void
    {
        $this->data = $data;
    }

    public function getProjectile(): ?Projectile
    {
        return $this->projectile;
    }

    public function setProjectile(?Projectile $projectile): void
    {
        $this->projectile = $projectile;
    }
}
