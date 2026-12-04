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

namespace FrostNetwork\SkyblockCore\items\vanillaItems\Tools;

use customiesdevs\customies\item\component\DiggerComponent;
use customiesdevs\customies\item\component\HandEquippedComponent;
use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaTools;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\BlockToolType;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\utils\TextFormat;

class VanillaHoe extends VanillaTools
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost', private float $miningSpeed = 1.0, private int $toolType = 1, private int $damage = 0, private string $rarity = 'Common')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::HOE]);
        $this->initComponent($icon);
        $this->addComponent(new HandEquippedComponent(true));

        $destroySpeeds = [];
        foreach (
            [
                'minecraft:mangrove_leaves',
                'minecraft:moss_block',
                'minecraft:leaves',
                'minecraft:shroomlight',
                'minecraft:sponge',
                'minecraft:target',
                'minecraft:hay_block',
                'minecraft:leaves2',
                'minecraft:warped_wart_block',
                'minecraft:nether_wart_block',
                'minecraft:sculk',
                'minecraft:sculk_catalyst',
                'minecraft:sculk_shrieker',
                'minecraft:sculk_vein',
                'minecraft:sculk_sensor',
                'minecraft:dried_kelp_block',
            ] as $block) {
            $destroySpeeds[] = [
                'block' => ['name' => $block, 'states' => [], 'tags' => ''],
                'speed' => (int) $this->miningSpeed
            ];
        }
        $this->addComponent(new DiggerComponent(true, $destroySpeeds));

        $this->setLore($this->getDescription());
    }

    public function getDamage(): int
    {
        return $this->damage;
    }

    public function getItemName(): string
    {
        return $this->getVanillaName();
    }

    public function getDescription(): array
    {
        return [
            "§r§7Damage: §c+{$this->damage}",
            '',
            "{$this->rarity}  ",
        ];
    }

    public function getBlockToolType(): int
    {
        return BlockToolType::HOE;
    }

    public function getBlockToolHarvestLevel(): int
    {
        return $this->toolType;
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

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
                'defense' => "§r§7Defense: §a{$sine}{$value}",
                'health' => "§r§7Health: §a{$sine}{$value} HP",
                'fishingspeed' => "§r§7Fishing Speed: §a{$sine}{$value}",
                'crit_chance' => "§r§7Crit Chance: §1{$sine}{$value}%",
                'crit_damage' => "§r§7Crit Damage: §1{$sine}{$value}%",
                'intelligence' => "§r§7Intelligence: §b{$sine}{$value}",
                default => "§r§7{$key}: §e{$sine}{$value}",
            };

            if ('damage' === $key) {
                $this->damage += $value;
            }

            $lore[] = $formatted;
        }

        foreach ($this->getDescription() as $line) {
            $lore[] = $line;
        }

        $enchantmentNames = [];
        foreach ($this->getEnchantments() as $enchantment) {
            $type = $enchantment->getType();
            if ($type instanceof FrostEnchantment) {
                $enchantmentNames[] = TextFormat::RESET.TextFormat::BLUE.$type->getName().' '.Utils::roman($enchantment->getLevel())."\n".implode("\n", $type->getDescription($enchantment->getLevel()));
            }
        }

        if (!empty($enchantmentNames)) {
            $lore[] = implode(', ', $enchantmentNames);
            $lore[] = ' ';
        }

        $this->setLore($lore);
    }
}
