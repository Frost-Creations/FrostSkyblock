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

namespace FrostNetwork\SkyblockCore\items\skyblockItems;

use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Block;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class BoosterCookie extends Item implements ItemComponents
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = 'Booster Cookie', string $icon = 'booster_cookie')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId(Main::FAKE_ENCH_ID)));
        $this->setCustomName('§r§fBooster Cookie');
        $this->setLore([
            '§r§7Consume this item to grant the',
            '§r§dCookie Buff §r§7for §e4 days§r§7!',
            '',
            '§r§7Grants many amazing perks and',
            '§r§7allows you to keep effects on',
            '§r§7death!',
            '',
            '§r§eRight-click to consume!',
            '',
            '§r',
        ]);
    }

    public function isFireProof(): bool
    {
        return true;
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function onClickAir(FrostPlayer|Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        return $this->consumeCookie($player);
    }

    public function onInteractBlock(Player $player, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, array &$returnedItems): ItemUseResult
    {
        return $this->consumeCookie($player);
    }

    private function consumeCookie(Player $player): ItemUseResult
    {
        if (!$player instanceof FrostPlayer) {
            return ItemUseResult::FAIL();
        }

        $session = $player->getSession();
        $session->addBoosterCookieTime(345600); // 4 days

        $flavors = ['Sweet!', 'Delicious!', 'Savory!', 'Yummy!', 'Tasty!', 'Delectable!', 'Scrumptious!', 'Delightful!', 'Divine!'];
        $flavor = $flavors[array_rand($flavors)];

        $player->sendMessage("§aYou consumed a Booster Cookie! §e[{$flavor}]");
        $formattedTime = Utils::formatTime($session->getBoosterCookieTimeRemaining());
        $player->sendToasts('§5Cookie Buff Active!', "§fDuration: §e{$formattedTime}");

        Utils::playSound($player, 'random.eat', 1.0, 1.0);
        Utils::playSound($player, 'random.burp', 1.0, 1.0);

        $this->pop();

        return ItemUseResult::SUCCESS();
    }
}
