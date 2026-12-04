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

class VanillaPickaxe extends VanillaTools
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost', private float $miningSpeed = 1.0, private int $toolType = 1, private int $damage = 0, private string $rarity = 'Common')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::PICKAXE]);
        $this->initComponent($icon);
        $this->addComponent(new HandEquippedComponent(true));

        $destroySpeeds = [];
        foreach (
            [
                'minecraft:stone_slab',
                'minecraft:stone_slab2',
                'minecraft:stone_slab3',
                'minecraft:stone_slab4',
                'minecraft:gold_ore',
                'minecraft:blackstone_double_slab',
                'minecraft:double_cut_copper_slab',
                'minecraft:exposed_double_cut_copper_slab',
                'minecraft:weathered_double_cut_copper_slab',
                'minecraft:oxidized_double_cut_copper_slab',
                'minecraft:waxed_double_cut_copper_slab',
                'minecraft:waxed_exposed_double_cut_copper_slab',
                'minecraft:waxed_weathered_double_cut_copper_slab',
                'minecraft:waxed_oxidized_double_cut_copper_slab',
                'minecraft:lit_redstone_ore',
                'minecraft:deepslate_coal_ore',
                'minecraft:deepslate_copper_ore',
                'minecraft:deepslate_iron_ore',
                'minecraft:deepslate_gold_ore',
                'minecraft:lit_deepslate_redstone_ore',
                'minecraft:deepslate_diamond_ore',
                'minecraft:deepslate_emerald_ore',
                'minecraft:lit_redstone_ore',
                'minecraft:hardened_clay',
                'minecraft:stained_hardened_clay',
                'minecraft:hardened_clay',
                'minecraft:stained_hardened_clay',
                'minecraft:ice',
                'minecraft:sandstone',
                'minecraft:blackstone',
                'minecraft:polished_blackstone_bricks',
                'minecraft:polished_blackstone_brick_stairs',
                'minecraft:blackstone_stairs',
                'minecraft:blackstone_wall',
                'minecraft:polished_blackstone_brick_wall',
                'minecraft:chiseled_polished_blackstone',
                'minecraft:cracked_polished_blackstone_bricks',
                'minecraft:gilded_blackstone',
                'minecraft:blackstone_slab',
                'minecraft:blackstone_double_slab',
                'minecraft:polished_blackstone_brick_slab',
                'minecraft:polished_blackstone_brick_double_slab',
                'minecraft:polished_blackstone',
                'minecraft:polished_blackstone_stairs',
                'minecraft:polished_blackstone_slab',
                'minecraft:polished_blackstone_double_slab',
                'minecraft:polished_blackstone_pressure_plate',
                'minecraft:polished_blackstone_button',
                'minecraft:polished_blackstone_wall',
                'minecraft:crying_obsidian',
                'minecraft:obsidian',
                'minecraft:netherite_block',
                'minecraft:emerald_ore',
                'minecraft:quartz_ore',
                'minecraft:nether_gold_ore',
                'minecraft:diamond_block',
                'minecraft:emerald_block',
                'minecraft:coal_block',
                'minecraft:lapis_block',
                'minecraft:redstone_block',
                'minecraft:red_sandstone',
                'minecraft:stonebrick',
                'minecraft:end_bricks',
                'minecraft:prismarine',
                'minecraft:purpur_block',
                'minecraft:quartz_block',
                'minecraft:quartz_bricks',
                'minecraft:smooth_stone',
                'minecraft:nether_brick',
                'minecraft:red_nether_brick',
                'minecraft:chiseled_nether_bricks',
                'minecraft:cracked_nether_bricks',
                'minecraft:bone_block',
                'minecraft:concrete',
                'minecraft:honeycomb_block',
                'minecraft:packed_ice',
                'minecraft:blue_ice',
                'minecraft:ancient_debris',
                'minecraft:netherrack',
                'minecraft:magma',
                'minecraft:mob_spawner',
                'minecraft:end_stone',
                'minecraft:ender_chest',
                'minecraft:shulker_box',
                'minecraft:undyed_shulker_box',
                'minecraft:basalt',
                'minecraft:polished_basalt',
                'minecraft:crimson_nylium',
                'minecraft:warped_nylium',
                'minecraft:coral',
                'minecraft:coral_block',
                'minecraft:coral_fan',
                'minecraft:coral_fan_dead',
                'minecraft:coral_fan_hang',
                'minecraft:coral_fan_hang2',
                'minecraft:coral_fan_hang3',
                'minecraft:purple_glazed_terracotta',
                'minecraft:white_glazed_terracotta',
                'minecraft:orange_glazed_terracotta',
                'minecraft:magenta_glazed_terracotta',
                'minecraft:light_blue_glazed_terracotta',
                'minecraft:yellow_glazed_terracotta',
                'minecraft:lime_glazed_terracotta',
                'minecraft:pink_glazed_terracotta',
                'minecraft:gray_glazed_terracotta',
                'minecraft:silver_glazed_terracotta',
                'minecraft:cyan_glazed_terracotta',
                'minecraft:blue_glazed_terracotta',
                'minecraft:brown_glazed_terracotta',
                'minecraft:green_glazed_terracotta',
                'minecraft:red_glazed_terracotta',
                'minecraft:black_glazed_terracotta',
                'minecraft:lantern',
                'minecraft:soul_lantern',
                'minecraft:grindstone',
                'minecraft:anvil',
                'minecraft:respawn_anchor',
                'minecraft:smoker',
                'minecraft:lit_smoker',
                'minecraft:beacon',
                'minecraft:conduit',
                'minecraft:bell',
                'minecraft:stonecutter',
                'minecraft:enchanting_table',
                'minecraft:furnace',
                'minecraft:lit_furnace',
                'minecraft:blast_furnace',
                'minecraft:lit_blast_furnace',
                'minecraft:observer',
                'minecraft:chain',
                'minecraft:dispenser',
                'minecraft:dropper',
                'minecraft:hopper',
                'minecraft:stonecutter_block',
                'minecraft:stone_slab',
                'minecraft:stone_slab2',
                'minecraft:stone_slab3',
                'minecraft:double_stone_slab',
                'minecraft:stone_stairs',
                'minecraft:brick_stairs',
                'minecraft:stone_brick_stairs',
                'minecraft:nether_brick_stairs',
                'minecraft:sandstone_stairs',
                'minecraft:quartz_stairs',
                'minecraft:red_sandstone_stairs',
                'minecraft:purpur_stairs',
                'minecraft:prismarine_stairs',
                'minecraft:prismarine_bricks_stairs',
                'minecraft:dark_prismarine_stairs',
                'minecraft:granite_stairs',
                'minecraft:diorite_stairs',
                'minecraft:polished_granite_stairs',
                'minecraft:andesite_stairs',
                'minecraft:polished_diorite_stairs',
                'minecraft:mossy_stone_brick_stairs',
                'minecraft:smooth_red_sandstone_stairs',
                'minecraft:smooth_sandstone_stairs',
                'minecraft:end_brick_stairs',
                'minecraft:mossy_cobblestone_stairs',
                'minecraft:normal_stone_stairs',
                'minecraft:red_nether_brick_stairs',
                'minecraft:smooth_quartz_stairs',
                'minecraft:polished_andesite_stairs',
                'minecraft:brewing_stand',
                'minecraft:lodestone',
                'minecraft:iron_door',
                'minecraft:iron_bars',
                'minecraft:iron_trapdoor',
                'minecraft:golden_rail',
                'minecraft:detector_rail',
                'minecraft:rail',
                'minecraft:activator_rail',
                'minecraft:nether_brick_fence',
                'minecraft:respawn_anchor',
                'minecraft:smooth_basalt',
                'minecraft:calcite',
                'minecraft:tuff',
                'minecraft:amethyst_block',
                'minecraft:budding_amethyst',
                'minecraft:dripstone_block',
                'minecraft:waxed_copper',
                'minecraft:waxed_cut_copper',
                'minecraft:waxed_cut_copper_slab',
                'minecraft:waxed_cut_copper_stairs',
                'minecraft:waxed_exposed_copper',
                'minecraft:waxed_exposed_cut_copper',
                'minecraft:waxed_exposed_cut_copper_slab',
                'minecraft:waxed_exposed_cut_copper_stairs',
                'minecraft:waxed_oxidized_copper',
                'minecraft:waxed_oxidized_cut_copper',
                'minecraft:waxed_oxidized_cut_copper_slab',
                'minecraft:waxed_oxidized_cut_copper_stairs',
                'minecraft:waxed_weathered_copper',
                'minecraft:waxed_weathered_cut_copper',
                'minecraft:waxed_weathered_cut_copper_slab',
                'minecraft:waxed_weathered_cut_copper_stairs',
                'minecraft:copper_block',
                'minecraft:copper_ore',
                'minecraft:cut_copper',
                'minecraft:cut_copper_slab',
                'minecraft:cut_copper_stairs',
                'minecraft:deepslate_copper_ore',
                'minecraft:exposed_copper',
                'minecraft:exposed_cut_copper',
                'minecraft:exposed_cut_copper_slab',
                'minecraft:exposed_cut_copper_stairs',
                'minecraft:oxidized_copper',
                'minecraft:oxidized_cut_copper',
                'minecraft:oxidized_cut_copper_slab',
                'minecraft:oxidized_cut_copper_stairs',
                'minecraft:raw_copper_block',
                'minecraft:weathered_copper',
                'minecraft:weathered_cut_copper',
                'minecraft:weathered_cut_copper_slab',
                'minecraft:weathered_cut_copper_stairs',
                'minecraft:deepslate',
                'minecraft:deepslate_brick_slab',
                'minecraft:deepslate_brick_stairs',
                'minecraft:deepslate_brick_wall',
                'minecraft:deepslate_bricks',
                'minecraft:deepslate_lapis_ore',
                'minecraft:deepslate_tile_slab',
                'minecraft:deepslate_tile_stairs',
                'minecraft:deepslate_tile_wall',
                'minecraft:deepslate_tiles',
                'minecraft:chiseled_deepslate',
                'minecraft:cobbled_deepslate',
                'minecraft:cobbled_deepslate_slab',
                'minecraft:cobbled_deepslate_stairs',
                'minecraft:cobbled_deepslate_wall',
                'minecraft:cracked_deepslate_bricks',
                'minecraft:cracked_deepslate_tiles',
                'minecraft:polished_deepslate',
                'minecraft:polished_deepslate_slab',
                'minecraft:polished_deepslate_stairs',
                'minecraft:polished_deepslate_wall',
                'minecraft:diamond_ore',
                'minecraft:redstone_ore',
                'minecraft:iron_ore',
                'minecraft:lapis_ore',
                'minecraft:coal_ore',
            ] as $block) {
            $destroySpeeds[] = [
                'block' => ['name' => $block, 'states' => [], 'tags' => ''],
                'speed' => (int) $this->miningSpeed
            ];
        }
        $destroySpeeds[] = [
            'block' => ['name' => '', 'states' => [], 'tags' => "(query.any_tag('stone', 'metal', 'cobblestone', 'bricks', 'iron_pick_diggable'))"],
            'speed' => (int) $this->miningSpeed
        ];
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

    public function getBreakingPower(): string
    {
        return match ($this->toolType) {
            1 => '§r§7Breaking Power §aI',
            2 => '§r§7Breaking Power §aII',
            3 => '§r§7Breaking Power §aIII',
            4 => '§r§7Breaking Power §aIV',
            5 => '§r§7Breaking Power §aV',
            default => '§r§7Breaking Power §aI'
        };
    }

    public function getBlockToolType(): int
    {
        return BlockToolType::PICKAXE;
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

        $enchantmentNames = [];
        foreach ($this->getEnchantments() as $enchantment) {
            $type = $enchantment->getType();
            if ($type instanceof FrostEnchantment) {
                $enchantmentNames[] = TextFormat::RESET.TextFormat::BLUE.$type->getName().' '.Utils::roman($enchantment->getLevel())."\n".implode("\n", $type->getDescription($enchantment->getLevel()));
            }
        }

        if (!empty($enchantmentNames)) {
            $lore[] = ' ';
            $lore[] = implode(', ', $enchantmentNames);
        }

        foreach ($this->getDescription() as $line) {
            $lore[] = $line;
        }

        $this->setLore(array_merge([$this->getBreakingPower(), ''], $lore));
    }
}
