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

namespace FrostNetwork\SkyblockCore\items;

use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\utils\TextFormat;

abstract class FrostItem extends Item
{
    use ItemAttribute;

    public function updateDescription(): void
    {
        $lore = [];

        $attributes = $this->getAllItemAttributes();

        foreach ($attributes as $key => $value) {
            if (0 === (int) $value) {
                continue;
            }

            $sine = '+';

            if ($value < 0) {
                $sine = '';
            }

            $formatted = match (strtolower($key)) {
                'damage' => "§r§7Damage: §c{$sine}{$value}",
                'strength' => "§r§7Strength: §c{$sine}{$value}",
                'defence' => "§r§7Defense: §a{$sine}{$value}",
                'health' => "§r§7Health: §a{$sine}{$value} HP",
                'fishingspeed' => "§r§7Fishing Speed: §a{$sine}{$value}",
                'crit_chance' => "§r§7Crit Chance: §1{$sine}{$value}%",
                'crit_damage' => "§r§7Crit Damage: §1{$sine}{$value}%",
                'intelligence' => "§r§7Intelligence: §b{$sine}{$value}",
                default => "§r§7{$key}: §e{$sine}{$value}",
            };

            $lore[] = $formatted;
        }

        if (!empty($attributes)) {
            $lore[] = ' ';
        }

        $enchantmentNames = [];
        foreach ($this->getEnchantments() as $enchantment) {
            $type = $enchantment->getType();
            if ($type instanceof FrostEnchantment) {
                $enchantmentNames[] = TextFormat::RESET.TextFormat::BLUE.$type->getName().' '.Utils::roman($enchantment->getLevel())."\n".implode("\n", $type->getDescription($enchantment->getLevel()));
            }
        }

        if (!empty($enchantmentNames)) {
            $lore[] = implode("\n", $enchantmentNames);
            $lore[] = ' ';
        }

        foreach ($this->getDescription() as $line) {
            $lore[] = $line;
        }

        $this->setLore($lore);
    }

    public function addGlow(): void
    {
        $this->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId(Main::FAKE_ENCH_ID)));
    }

    public function isCoopSoulBond(): bool
    {
        return false;
    }

    public function getItemName(): string
    {
        return 'FrostItem';
    }

    abstract public function getRarity(): string;

    abstract public function getDescription(): array;

    public function isAuctionble(): bool
    {
        return false;
    }

    public function isReforgeable(): bool
    {
        return false;
    }

    public function getExtraDamage(Living $entity): int
    {
        return 0;
    }

    public function onAttack(FrostPlayer $player, playerAttackEntity $entity): void {}
}
