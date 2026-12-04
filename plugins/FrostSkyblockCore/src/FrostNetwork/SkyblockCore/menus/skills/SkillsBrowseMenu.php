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

namespace FrostNetwork\SkyblockCore\menus\skills;

use FrostNetwork\SkyblockCore\api\skills\CombatSkill;
use FrostNetwork\SkyblockCore\api\skills\FarmingSkill;
use FrostNetwork\SkyblockCore\api\skills\FishingSkill;
use FrostNetwork\SkyblockCore\api\skills\ForagingSkill;
use FrostNetwork\SkyblockCore\api\skills\MiningSkill;
use FrostNetwork\SkyblockCore\api\skills\Skill;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\menus\items\SkyblockMenu;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class SkillsBrowseMenu extends GUI
{
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', 'Skills');
    }

    public function Inventory(Inventory $inv, FrostPlayer $frostPlayer): void
    {
        $glass = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::GRAY())->asItem();
        for ($i = 0; $i <= 53; ++$i) {
            $inv->setItem($i, $glass);
        }

        $this->addSkillItem($inv, 20, new MiningSkill(), $frostPlayer);
        $this->addSkillItem($inv, 21, new CombatSkill(), $frostPlayer);
        $this->addSkillItem($inv, 22, new FarmingSkill(), $frostPlayer);
        $this->addSkillItem($inv, 23, new FishingSkill(), $frostPlayer);
        $this->addSkillItem($inv, 24, new ForagingSkill(), $frostPlayer);

        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo Back')->setLore(['§r§7To SkyBlock menu']));
    }

    public function addSkillItem(Inventory $inv, int $slot, Skill $skill, FrostPlayer $player): void
    {
        $i = $skill->getBaseItem($player);
        $lore = $i->getLore();
        $lore[] = '§r';
        $lore[] = '§r§eClick to view!';

        $i->setLore($lore);

        $inv->setItem($slot, $i);
    }

    public function transactionListener(FrostPlayer $player, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $slot = $transaction->getAction()->getSlot();
        $player = $transaction->getPlayer();

        if (20 === $slot) {
            new SkillsMenu($player, new MiningSkill(), $this);
        }

        if (21 === $slot) {
            new SkillsMenu($player, new CombatSkill(), $this);
        }

        if (22 === $slot) {
            new SkillsMenu($player, new FarmingSkill(), $this);
        }

        if (23 === $slot) {
            new SkillsMenu($player, new FishingSkill(), $this);
        }

        if (24 === $slot) {
            new SkillsMenu($player, new ForagingSkill(), $this);
        }

        if (48 === $slot) {
            SkyblockMenu::send($player);
        }

        return $transaction->discard();
    }
}
