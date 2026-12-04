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

namespace FrostNetwork\SkyblockCore\items\skyblockItems;

use customiesdevs\customies\item\component\HandEquippedComponent;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\items\weatherStickMenu;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class WeatherStick extends Item implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown', string $icon = 'frost')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId(Main::FAKE_ENCH_ID)));
        $this->addComponent(new HandEquippedComponent());
        $this->getNamedTag()->setString('value', '0');
        $this->setCustomName('§r§aWeather Stick');
        $this->setLore([
            '§r§6Ability : Weather §e§lRIGHT CLICK',
            '§r§rAllow you to change the weather in your island.',
            '§r§7Cooldown: §a5s',
            '',
            '',
        ]);
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function onClickAir(FrostPlayer|Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if (!$player instanceof FrostPlayer) {
            return ItemUseResult::FAIL();
        }

        $world = $player->getWorld();

        if ($player->getCurrentProfileID() !== $world->getFolderName()) {
            $player->sendToasts('§eWeather Stick', '§cYou need to be on your island to use this!');

            return ItemUseResult::FAIL();
        }

        if (!$player->isOnCooldownByName('weatherStick', $player)) {
            weatherStickMenu::stickMenu($player);
            $player->setCooldownByName('weatherStick', $player, 5);
        }

        return ItemUseResult::SUCCESS();
    }
}
