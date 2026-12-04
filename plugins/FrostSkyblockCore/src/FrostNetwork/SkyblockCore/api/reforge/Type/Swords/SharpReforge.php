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

namespace FrostNetwork\SkyblockCore\api\reforge\Type\Swords;

use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\utils\Interface\ReforgeInterface;
use pocketmine\item\enchantment\ItemEnchantmentTags;

final class SharpReforge implements ReforgeInterface
{
    public function getId(): string
    {
        return 'sharp_sword';
    }

    public function getType(): array
    {
        return [ItemEnchantmentTags::SWORD, ItemEnchantmentTags::FISHING_ROD];
    }

    public function getName(): string
    {
        return 'Sharp';
    }

    public function apply(FrostItem $item): void
    {
        switch ($item->getRarity()) {
            case ItemRarity::COMMON:
                $item->setCustomName('§r'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 10);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 20);
                $item->updateDescription();

                break;

            case ItemRarity::UNCOMMON:
                $item->setCustomName('§r§a'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 12);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 30);
                $item->updateDescription();

                break;

            case ItemRarity::RARE:
                $item->setCustomName('§r§1'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 14);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 40);
                $item->updateDescription();

                break;

            case ItemRarity::EPIC:
                $item->setCustomName('§r§5'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 17);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 55);
                $item->updateDescription();

                break;

            case ItemRarity::LEGENDERY:
                $item->setCustomName('§r§e'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 20);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 75);
                $item->updateDescription();

                break;
        }
    }

    public function remove(FrostItem $item): void
    {
        switch ($item->getRarity()) {
            case ItemRarity::COMMON:
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 10);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 20);

                break;

            case ItemRarity::UNCOMMON:
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 12);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 30);

                break;

            case ItemRarity::RARE:
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 14);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 40);

                break;

            case ItemRarity::EPIC:
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 17);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 55);

                break;

            case ItemRarity::LEGENDERY:
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 20);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 75);

                break;
        }
    }
}
