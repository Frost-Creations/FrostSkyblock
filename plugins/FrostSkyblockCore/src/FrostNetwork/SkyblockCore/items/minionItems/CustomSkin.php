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

namespace FrostNetwork\SkyblockCore\items\minionItems;

use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\entity\Skin;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

class CustomSkin extends Item implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId(Main::FAKE_ENCH_ID)));
        $this->setCustomName('§r§dTecnoblades Skin');
        $this->setLore([
            '',
            '§r§7This item can be used as a',
            '§r§7minion upgrade. This will',
            '§r§7change minion skin',
            '',
            '§r ',
        ]);
    }

    /**
     * @return array<int: countNeeded, int: ItemID>
     */
    public static function setSkin(BaseMinion $minion, self $item): void
    {
        if ($minion->hasCustomskin()) {
            return;
        }

        $skinPath = Main::getInstance()->getDataFolder().'minion/custom/technoblade.png';
        $geometryPath = Main::getInstance()->getDataFolder().'minion/minion.geo.json';
        $bytes = Utils::calculateSkinBytes($skinPath);
        $minionSkin = new Skin('Minion', $bytes, '', 'geometry.minion', file_get_contents($geometryPath));

        // TODO: Fix sendSkin
        $class = get_class($minion);
        $newMinion = new $class($minion->getLocation(), $minionSkin, $minion->getNBT());
        $minion->flagForDespawn();
        $newMinion->addCustomSkin($item);
        $newMinion->getArmorInventory()->clearAll();
        $newMinion->spawnToAll();
    }

    public static function removeSkin(BaseMinion $minion): void
    {
        if (!$minion->hasCustomskin()) {
            return;
        }

        $skinID = $minion->getSkinID();
        $skin = $skinID.$minion->getLevel();
        $skinFile = $skinID = rtrim($minion->getSkinID(), '_');
        $skinPath = Main::getInstance()->getDataFolder()."minion/{$skinFile}/{$skin}.png";
        $geometryPath = Main::getInstance()->getDataFolder().'minion/minion.geo.json';
        $bytes = Utils::calculateSkinBytes($skinPath);
        $minionSkin = new Skin('Minion', $bytes, '', 'geometry.minion', file_get_contents($geometryPath));

        // TODO: FIx sendSkin
        $class = get_class($minion);
        $newMinion = new $class($minion->getLocation(), $minionSkin, $minion->getNBT());
        $minion->flagForDespawn();
        $newMinion->removeCustomSkin();
        $newMinion->setupAppearance();
        $newMinion->spawnToAll();
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }
}
