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

namespace FrostNetwork\SkyblockCore\api\pet;

use customiesdevs\customies\entity\CustomiesEntityFactory;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\pet\types\TeddyPet;
use FrostNetwork\SkyblockCore\api\pet\types\VoidCatPet;
use FrostNetwork\SkyblockCore\api\pet\types\YetiPet;
use FrostNetwork\SkyblockCore\entitys\pet\YetiPetEntity;
use FrostNetwork\SkyblockCore\items\ItemAttributes;

class PetAPI extends BaseAPI
{
    /** @var array<string, PetType> */
    private static array $petTypes = [];

    public static function init(): void
    {
        self::registerPetType(new YetiPet());
        self::registerPetType(new TeddyPet());
        self::registerPetType(new VoidCatPet());
    }

    public static function registerPetType(PetType $type): void
    {
        self::$petTypes[strtolower($type->getId())] = $type;
    }

    public static function getPetType(string $id): ?PetType
    {
        return self::$petTypes[strtolower($id)] ?? null;
    }

    /**
     * @return array<string, PetType>
     */
    public static function getAllPetTypes(): array
    {
        return self::$petTypes;
    }

    public static function createPet(string $typeId, string $rarity = PetRarity::LEGENDARY, int $level = 1, float $exp = 0.0): ?Pet
    {
        $type = self::getPetType($typeId);
        if (null === $type) {
            return null;
        }

        $uuid = bin2hex(random_bytes(8));
        return new Pet($uuid, $typeId, $rarity, $level, $exp, false);
    }

    public static function getExpForLevel(int $level): float
    {
        if ($level <= 1) {
            return 0.0;
        }
        return floor(100 * pow(1.15, $level - 1));
    }

    public static function formatPetLore(Pet $pet): array
    {
        $type = $pet->getType();
        if (null === $type) {
            return [];
        }

        $rarityColor = PetRarity::getColor($pet->getRarity());
        $rarityName = PetRarity::getFormattedName($pet->getRarity());

        $lore = [];
        $lore[] = "§r§8[§7Lvl " . $pet->getLevel() . "§8] " . $rarityColor . "§l" . $type->getName();
        $lore[] = "§r§7Category: §e" . $type->getCategory() . " §8| §7Type: " . PetMovementType::getFormattedName($type->getMovementType());
        $lore[] = "§r";

        if ($pet->getLevel() < 100) {
            $currentExp = number_format($pet->getExp());
            $nextExp = number_format($pet->getExpForNextLevel());
            $percent = number_format(($pet->getExp() / max(1.0, $pet->getExpForNextLevel())) * 100, 1);
            $lore[] = "§r§7Progress to Lvl " . ($pet->getLevel() + 1) . ": §a" . $percent . "%";
            $lore[] = "§r§8[§a" . $currentExp . " §f/ §a" . $nextExp . " XP§8]";
        } else {
            $lore[] = "§r§5§lMAX LEVEL!";
        }

        $lore[] = "§r";
        $lore[] = "§r" . $rarityName . " PET";
        $lore[] = $pet->isActive() ? "§r§a§l[ACTIVE PET]" : "§r§eClick to spawn/equip this pet!";

        return $lore;
    }

    public static function formatStatName(string $statKey): string
    {
        return match ($statKey) {
            ItemAttributes::STRENGTH => '§cStrength',
            ItemAttributes::DEFENSE => '§aDefense',
            ItemAttributes::HEALTH => '§cHealth',
            ItemAttributes::INTIELLIGENCE => '§bIntelligence',
            ItemAttributes::CRITCHANCE => '§cCrit Chance',
            ItemAttributes::CRITDAMAGE => '§cCrit Damage',
            ItemAttributes::MININGSPEED => '§6Mining Speed',
            ItemAttributes::MININGFORTUNE => '§6Mining Fortune',
            ItemAttributes::FARMINGFORTUNE => '§aFarming Fortune',
            ItemAttributes::FORAGINGFORTUNE => '§eForaging Fortune',
            ItemAttributes::FISHINGSPEED => '§3Fishing Speed',
            default => '§7' . ucfirst($statKey),
        };
    }
}
