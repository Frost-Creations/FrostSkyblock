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

final class OddReforge implements ReforgeInterface
{
    public function getId(): string
    {
        return 'odd_sword';
    }

    public function getType(): array
    {
        return [ItemEnchantmentTags::SWORD, ItemEnchantmentTags::FISHING_ROD];
    }

    public function getName(): string
    {
        return 'Odd';
    }

    public function apply(FrostItem $item): void
    {
        switch ($item->getRarity()) {
            case ItemRarity::COMMON:
                $item->setCustomName('§r'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 5);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 10);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 5);
                $item->updateDescription();

                break;

            case ItemRarity::UNCOMMON:
                $item->setCustomName('§r§a'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 10);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 12);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 10);
                $item->updateDescription();

                break;

            case ItemRarity::RARE:
                $item->setCustomName('§r§1'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 18);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 15);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 15);
                $item->updateDescription();

                break;

            case ItemRarity::EPIC:
                $item->setCustomName('§r§5'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 32);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 20);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 22);
                $item->updateDescription();

                break;

            case ItemRarity::LEGENDERY:
                $item->setCustomName('§r§e'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 50);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) + 25);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) + 30);
                $item->updateDescription();

                break;
        }
    }

    public function remove(FrostItem $item): void
    {
        switch ($item->getRarity()) {
            case ItemRarity::COMMON:
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 5);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 10);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 5);

                break;

            case ItemRarity::UNCOMMON:
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 10);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 12);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 10);

                break;

            case ItemRarity::RARE:
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 18);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 15);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 15);

                break;

            case ItemRarity::EPIC:
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 32);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 20);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 22);

                break;

            case ItemRarity::LEGENDERY:
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 50);
                $item->setItemAttribute(ItemAttributes::CRITCHANCE, $item->getItemAttributeValue(ItemAttributes::CRITCHANCE) - 25);
                $item->setItemAttribute(ItemAttributes::CRITDAMAGE, $item->getItemAttributeValue(ItemAttributes::CRITDAMAGE) - 30);

                break;
        }
    }
}
