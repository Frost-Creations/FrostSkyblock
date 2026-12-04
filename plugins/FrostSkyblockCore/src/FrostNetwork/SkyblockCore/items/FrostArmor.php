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

namespace FrostNetwork\SkyblockCore\items;

use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Living;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\Armor as PocketMineArmor;
use pocketmine\item\ArmorMaterial;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

abstract class FrostArmor extends PocketMineArmor implements ItemComponents
{
    use ItemAttribute;
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', array $enchantmentTags = [], ?ArmorTypeInfo $info = null)
    {
        $info ??= new ArmorTypeInfo(0, 0, $this->getArmorSlot());
        parent::__construct($identifier, $name, $info, $enchantmentTags);
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function getArmorSlot(): int
    {
        return parent::getArmorSlot();
    }

    public function onArmorHeld(FrostPlayer $player): void
    {
        $player->getSession()->setDefense($player->getSession()->getDefense() + $this->getItemAttributeValue(ItemAttributes::DEFANCE));
        $player->getSession()->setMaxHealth($player->getSession()->getMaxHealth() + $this->getItemAttributeValue(ItemAttributes::HEALTH));
        $player->getSession()->setStrength($player->getSession()->getStrength() + $this->getItemAttributeValue(ItemAttributes::STRENGTH));
        $player->getSession()->setSpeed($player->getSession()->getSpeed() + $this->getItemAttributeValue(ItemAttributes::SPEED));
        $player->getSession()->setIntelligence($player->getSession()->getIntelligence() + $this->getItemAttributeValue(ItemAttributes::INTIELLIGENCE));
        $player->getSession()->setCritChance($player->getSession()->getCritChance() + $this->getItemAttributeValue(ItemAttributes::CRITCHANCE));
        $player->getSession()->setCritDamage($player->getSession()->getCritDamage() + $this->getItemAttributeValue(ItemAttributes::CRITDAMAGE));
    }

    public function onArmorUnHeld(FrostPlayer $player): void
    {
        $player->getSession()->setDefense($player->getSession()->getDefense() - $this->getItemAttributeValue(ItemAttributes::DEFANCE));
        $player->getSession()->setMaxHealth($player->getSession()->getMaxHealth() - $this->getItemAttributeValue(ItemAttributes::HEALTH));
        $player->getSession()->setStrength($player->getSession()->getStrength() - $this->getItemAttributeValue(ItemAttributes::STRENGTH));
        $player->getSession()->setSpeed($player->getSession()->getSpeed() - $this->getItemAttributeValue(ItemAttributes::SPEED));
        $player->getSession()->setIntelligence($player->getSession()->getIntelligence() - $this->getItemAttributeValue(ItemAttributes::INTIELLIGENCE));
        $player->getSession()->setCritChance($player->getSession()->getCritChance() - $this->getItemAttributeValue(ItemAttributes::CRITCHANCE));
        $player->getSession()->setCritDamage($player->getSession()->getCritDamage() - $this->getItemAttributeValue(ItemAttributes::CRITDAMAGE));
    }

    public function getMaterial(): ArmorMaterial
    {
        return parent::getMaterial();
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

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        $existing = $player->getArmorInventory()->getItem($this->getArmorSlot());
        $thisCopy = clone $this;
        $new = $thisCopy->pop();
        $player->getArmorInventory()->setItem($this->getArmorSlot(), $new);
        $player->getInventory()->setItemInHand($existing);

        if ($new instanceof FrostArmor) {
            $new->onArmorHeld($player);
        }

        if ($existing instanceof FrostArmor) {
            $existing->onArmorUnHeld($player);
        }

        $sound = $new->getMaterial()->getEquipSound();
        if (null !== $sound) {
            $player->broadcastSound($sound);
        }
        if (!$thisCopy->isNull()) {
            $returnedItems[] = $thisCopy;
        }

        return ItemUseResult::SUCCESS;
    }
}
