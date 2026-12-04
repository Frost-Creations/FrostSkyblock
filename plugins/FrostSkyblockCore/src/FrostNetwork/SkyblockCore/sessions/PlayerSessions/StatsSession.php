<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\sessions\PlayerSessions;

use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemAttributes;

trait StatsSession
{
    private array $states = [];

    public function loadStates(): void
    {
        $this->states = json_decode($this->getDatabase()->get("{$this->profileID}.{$this->frostPlayer}.states") ?? '[]', true);
    }

    public function saveStates(): void
    {
        $this->getDatabase()->set("{$this->profileID}.{$this->frostPlayer}.states", json_encode($this->states));

        if (!isset($this->states)) {
            return;
        }
        unset($this->states);
    }

    public function getHealth(): float
    {
        return $this->states['health'] ?? 100.0;
    }

    public function setMagicDamage(float $v): void
    {
        $this->states['magicDamage'] = $v;
    }

    public function getMagicDamage(): float
    {
        return $this->states['magicDamage'] ?? 0;
    }

    public function getMaxHealth(): float
    {
        return ($this->states['Maxhealth'] ?? 100.0) + $this->getPermanentSlayerHealthBonus();
    }

    public function setHealth(float $health): void
    {
        $this->states['health'] = $health;
    }

    public function setMaxHealth(float $maxHealth): void
    {
        $this->states['Maxhealth'] = $maxHealth;
    }

    public function getDefense(): float
    {
        return $this->states['defense'] ?? 0.0;
    }

    public function setDefense(float $defense): void
    {
        $this->states['defense'] = $defense;
    }

    public function getStrength(): float
    {
        $strength = 0;
        $item = $this->getPlayer()->getInventory()->getItemInHand();

        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $strength += $item->getItemAttributeValue(ItemAttributes::STRENGTH);
        }

        return ($this->states['strength'] ?? 0.0) + $strength;
    }

    public function getMiningSpeed(): float
    {
        return $this->states['miningSpeed'] ?? 0.0;
    }

    public function setMiningSpeed(float $speed): void
    {
        $this->states['miningSpeed'] = $speed;
    }

    public function setStrength(float $strength): void
    {
        $this->states['strength'] = $strength;
    }

    public function getSpeed(): float
    {
        return $this->states['speed'] ?? 100.0;
    }

    public function setSpeed(float $speed): void
    {
        $this->states['speed'] = $speed;
        $this->getPlayer()->setMovementSpeed($speed / 1000);
        $this->getPlayer()->setSprinting(false);
        $this->getPlayer()->setSprinting(true);
    }

    public function getCritChance(): float
    {
        $cc = 0;
        $item = $this->getPlayer()->getInventory()->getItemInHand();

        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $cc += $item->getItemAttributeValue(ItemAttributes::CRITCHANCE);
        }

        return ($this->states['critChance'] ?? 30) + $cc;
    }

    public function setAutoInv(bool $vaule): void
    {
        $this->states['autoInv'] = $vaule;
    }

    public function getAutoInv(): bool
    {
        return $this->states['autoInv'] ?? false;
    }

    public function isGodMode(): bool
    {
        return $this->states['godmode'] ?? false;
    }

    public function setGodMode(bool $v): void
    {
        $this->states['godmode'] = $v;
    }

    public function toggleGodMode(): bool
    {
        $current = $this->isGodMode();
        $this->setGodMode(!$current);

        return !$current;
    }

    public function setCritChance(float $critChance): void
    {
        $this->states['critChance'] = $critChance;
    }

    public function getCritDamage(): float
    {
        $cd = 0;
        $item = $this->getPlayer()->getInventory()->getItemInHand();

        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $cd += $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE);
        }

        return ($this->states['critDamage'] ?? 50) + $cd;
    }

    public function setCritDamage(float $critDamage): void
    {
        $this->states['critDamage'] = $critDamage;
    }

    public function getFishingSpeed(): float
    {
        $fishingSpeed = 0;
        $item = $this->getPlayer()->getInventory()->getItemInHand();

        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $fishingSpeed += $item->getItemAttributeValue(ItemAttributes::FISHINGSPEED);
        }

        return ($this->states['fishingSpeed'] ?? 0.0) + $fishingSpeed;
    }

    public function setFishingSpeed(float $fishingSpeed): void
    {
        $this->states['fishingSpeed'] = $fishingSpeed;
    }

    public function getMiningFortune(): float
    {
        return $this->states['miningFortune'] ?? 0.0;
    }

    public function setMiningFortune(float $miningFortune): void
    {
        $this->states['miningFortune'] = $miningFortune;
    }

    public function getFarmingFortune(): float
    {
        return $this->states['farmingFortune'] ?? 0.0;
    }

    public function setFarmingFortune(float $farmingFortune): void
    {
        $this->states['farmingFortune'] = $farmingFortune;
    }

    public function getForagingFortune(): float
    {
        return $this->states['foragingFortune'] ?? 0.0;
    }

    public function setForagingFortune(float $foragingFortune): void
    {
        $this->states['foragingFortune'] = $foragingFortune;
    }

    public function getIntelligence(): float
    {
        return $this->states['intelligence'] ?? 100.0;
    }

    public function setIntelligence(float $intelligence): void
    {
        $this->states['intelligence'] = $intelligence;
    }

    public function getMaxIntelligence(): float
    {
        $Intelligence = 0;
        $item = $this->getPlayer()->getInventory()->getItemInHand();

        if ($item instanceof FrostItem || $item instanceof FrostArmor) {
            $Intelligence += $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE);
        }

        return ($this->states['maxIntelligence'] ?? 100.0) + $Intelligence;
    }

    public function setMaxIntelligence(float $maxIntelligence): void
    {
        $this->states['maxIntelligence'] = $maxIntelligence;
    }

    public function getMagicFind(): float
    {
        $mf = $this->states['magicFind'] ?? 0.0;
        if ($this->hasBoosterCookie()) {
            $mf += 10.0;
        }

        return $mf;
    }

    public function setMagicFind(float $magicFind): void
    {
        $this->states['magicFind'] = $magicFind;
    }
}
