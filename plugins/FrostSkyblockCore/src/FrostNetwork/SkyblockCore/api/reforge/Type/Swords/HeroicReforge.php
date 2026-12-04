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

final class HeroicReforge implements ReforgeInterface
{
    public function getId(): string
    {
        return 'heroic_sword';
    }

    public function getType(): array
    {
        return [ItemEnchantmentTags::SWORD, ItemEnchantmentTags::FISHING_ROD];
    }

    public function getName(): string
    {
        return 'Heroic';
    }

    public function apply(FrostItem $item): void
    {
        switch ($item->getRarity()) {
            case ItemRarity::COMMON:
                $item->setCustomName('§r'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) + 15);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 40);
                $item->updateDescription();

                break;

            case ItemRarity::UNCOMMON:
                $item->setCustomName('§r§a'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) + 20);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 50);
                $item->updateDescription();

                break;

            case ItemRarity::RARE:
                $item->setCustomName('§r§1'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) + 25);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 65);
                $item->updateDescription();

                break;

            case ItemRarity::EPIC:
                $item->setCustomName('§r§5'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) + 32);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 80);
                $item->updateDescription();

                break;

            case ItemRarity::LEGENDERY:
                $item->setCustomName('§r§e'.$this->getName().' '.$item->getItemName());
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) + 40);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) + 100);
                $item->updateDescription();

                break;
        }
    }

    public function remove(FrostItem $item): void
    {
        switch ($item->getRarity()) {
            case ItemRarity::COMMON:
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) - 15);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 40);

                break;

            case ItemRarity::UNCOMMON:
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) - 20);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 50);

                break;

            case ItemRarity::RARE:
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) - 25);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 65);

                break;

            case ItemRarity::EPIC:
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) - 32);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 80);

                break;

            case ItemRarity::LEGENDERY:
                $item->setItemAttribute(ItemAttributes::STRENGTH, $item->getItemAttributeValue(ItemAttributes::STRENGTH) - 40);
                $item->setItemAttribute(ItemAttributes::INTIELLIGENCE, $item->getItemAttributeValue(ItemAttributes::INTIELLIGENCE) - 100);

                break;
        }
    }
}
