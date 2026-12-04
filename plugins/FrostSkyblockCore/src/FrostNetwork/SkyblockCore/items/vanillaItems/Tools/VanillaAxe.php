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

class VanillaAxe extends VanillaTools
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost', private float $miningSpeed = 1.0, private int $toolType = 1, private int $damage = 0, private string $rarity = 'Common')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::AXE]);
        $this->initComponent($icon);
        $this->addComponent(new HandEquippedComponent(true));

        $destroySpeeds = [];
        foreach (
            [
                'minecraft:mangrove_fence_gate',
                'minecraft:mangrove_fence',
                'minecraft:mangrove_planks',
                'minecraft:mangrove_button',
                'minecraft:mangrove_double_slab',
                'minecraft:mangrove_slab',
                'minecraft:mangrove_door',
                'minecraft:carved_pumpkin',
                'minecraft:lit_pumpkin',
                'minecraft:warped_pressure_plate',
                'minecraft:crimson_pressure_plate',
                'minecraft:mangrove_pressure_plate',
                'minecraft:dark_oak_pressure_plate',
                'minecraft:acacia_pressure_plate',
                'minecraft:jungle_pressure_plate',
                'minecraft:birch_pressure_plate',
                'minecraft:spruce_pressure_plate',
                'minecraft:wooden_pressure_plate',
                'minecraft:warped_standing_sign',
                'minecraft:crimson_standing_sign',
                'minecraft:mangrove_standing_sign',
                'minecraft:darkoak_standing_sign',
                'minecraft:acacia_standing_sign',
                'minecraft:jungle_standing_sign',
                'minecraft:birch_standing_sign',
                'minecraft:spruce_standing_sign',
                'minecraft:standing_sign',
                'minecraft:smithing_table',
                'minecraft:fletching_table',
                'minecraft:stripped_mangrove_wood',
                'minecraft:mangrove_wood',
                'minecraft:wood',
                'minecraft:stripped_mangrove_log',
                'minecraft:mangrove_log',
                'minecraft:stripped_dark_oak_log',
                'minecraft:stripped_acacia_log',
                'minecraft:stripped_jungle_log',
                'minecraft:stripped_birch_log',
                'minecraft:stripped_spruce_log',
                'minecraft:stripped_oak_log',
                'minecraft:log',
                'minecraft:log2',
                'minecraft:chest',
                'minecraft:melon_block',
                'minecraft:crafting_table',
                'minecraft:crimson_planks',
                'minecraft:crimson_stem',
                'minecraft:stripped_crimson_stem',
                'minecraft:stripped_crimson_hyphae',
                'minecraft:crimson_hyphae',
                'minecraft:crimson_slab',
                'minecraft:crimson_pressure_plate',
                'minecraft:crimson_fence',
                'minecraft:crimson_trapdoor',
                'minecraft:crimson_fence_gate',
                'minecraft:oak_stairs',
                'minecraft:spruce_stairs',
                'minecraft:jungle_stairs',
                'minecraft:acacia_stairs',
                'minecraft:dark_oak_stairs',
                'minecraft:crimson_stairs',
                'minecraft:warped_stairs',
                'minecraft:mangrove_stairs',
                'minecraft:crimson_stairs',
                'minecraft:warped_stairs',
                'minecraft:crimson_button',
                'minecraft:crimson_wall_sign',
                'minecraft:warped_planks',
                'minecraft:warped_stem',
                'minecraft:stripped_warped_stem',
                'minecraft:stripped_warped_hyphae',
                'minecraft:warped_hyphae',
                'minecraft:warped_slab',
                'minecraft:warped_pressure_plate',
                'minecraft:warped_fence',
                'minecraft:warped_trapdoor',
                'minecraft:warped_fence_gate',
                'minecraft:warped_button',
                'minecraft:warped_door',
                'minecraft:warped_wall_sign',
                'minecraft:crimson_door',
                'minecraft:loom',
                'minecraft:trapped_chest',
                'minecraft:lectern',
                'minecraft:bookshelf',
                'minecraft:composter',
                'minecraft:jukebox',
                'minecraft:soul_campfire',
                'minecraft:campfire',
                'minecraft:bee_nest',
                'minecraft:beehive',
                'minecraft:cartography_table',
                'minecraft:scaffolding',
                'minecraft:noteblock',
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
        return BlockToolType::AXE;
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
