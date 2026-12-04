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

namespace FrostNetwork\SkyblockCore\api\dropchance;

class DropPool
{
    /** @var array<string, float> */
    private array $entries = [];

    /**
     * @param string $name
     * @param float $baseChance
     */
    public function addEntry(string $name, float $baseChance): self
    {
        $this->entries[$name] = $baseChance;
        return $this;
    }

    /**
     * @return array<string, float>
     */
    public function getEntries(): array
    {
        return $this->entries;
    }

    public function getHighestChance(): float
    {
        if (empty($this->entries)) {
            return 0.0;
        }
        return max($this->entries);
    }

    public function getSumOfChances(): float
    {
        return array_sum($this->entries);
    }

    /**
     * Rolls on the pool given player stats (Magic Find & Pet Luck).
     * Returns the chosen item name or null if no drop occurred.
     */
    public function roll(float $magicFind = 0.0, float $petLuck = 0.0, bool $isPetDrop = false): ?string
    {
        if (empty($this->entries)) {
            return null;
        }

        $highestChance = $this->getHighestChance();

        $effectiveChance = $highestChance;
        if ($highestChance < 5.0) {
            $boost = $isPetDrop ? $petLuck : $magicFind;
            $effectiveChance = $highestChance * (1 + ($boost / 100));
        }

        $roll = mt_rand(0, 1000000) / 10000;
        if ($roll > $effectiveChance) {
            return null;
        }

        $sum = $this->getSumOfChances();
        if ($sum <= 0) {
            return null;
        }

        $randomWeight = mt_rand(1, (int)(max($sum * 1000, 1)));
        $currentWeight = 0;

        foreach ($this->entries as $name => $chance) {
            $currentWeight += (int)($chance * 1000);
            if ($randomWeight <= $currentWeight) {
                return $name;
            }
        }

        $keys = array_keys($this->entries);
        return end($keys) ?: null;
    }
}
