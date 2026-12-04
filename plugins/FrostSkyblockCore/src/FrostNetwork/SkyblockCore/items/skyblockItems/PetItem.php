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

namespace FrostNetwork\SkyblockCore\items\skyblockItems;

use FrostNetwork\SkyblockCore\api\pet\Pet;
use FrostNetwork\SkyblockCore\api\pet\PetAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;

class PetItem
{
    public static function createItem(Pet $pet): Item
    {
        $type = $pet->getType();
        $item = VanillaItems::BONE();
        $lore = PetAPI::formatPetLore($pet);

        $item->setCustomName($lore[0] ?? '§r§6Pet');
        $item->setLore(array_merge($lore, [
            '§r',
            '§r§eRight-click to add to your Pet Inventory!',
        ]));

        $petTag = CompoundTag::create()
            ->setString('uuid', $pet->getUuid())
            ->setString('typeId', $pet->getTypeId())
            ->setString('rarity', $pet->getRarity())
            ->setInt('level', $pet->getLevel())
            ->setFloat('exp', $pet->getExp());

        $item->getNamedTag()->setTag('pet_data', $petTag);

        return $item;
    }

    public static function redeemItem(FrostPlayer $player, Item $item): bool
    {
        $nbt = $item->getNamedTag()->getCompoundTag('pet_data');
        if (null === $nbt) {
            return false;
        }

        $typeId = $nbt->getString('typeId');
        $rarity = $nbt->getString('rarity');
        $level = $nbt->getInt('level');
        $exp = $nbt->getFloat('exp');

        $pet = PetAPI::createPet($typeId, $rarity, $level, $exp);
        if (null === $pet) {
            return false;
        }

        $player->getSession()->addPet($pet);
        $player->sendMessage('§a§lPET ADDED! §r§7Added §6' . $pet->getType()?->getName() . ' §7to your pet menu!');
        Utils::playSound($player, 'random.orb', 1.0, 1.0);

        $item->pop();
        $player->getInventory()->setItemInHand($item);
        return true;
    }
}
