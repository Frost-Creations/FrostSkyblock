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

use FrostNetwork\SkyblockCore\api\skills\Skill;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\StainedGlassPane;
use pocketmine\block\utils\DyeColor;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class SkillsMenu extends GUI
{
    private $fillingSlots = [
        9, 18, 27, 28, 29,
        20, 11, 2, 3, 4, 13,
        22, 31, 32, 33, 24, 15,
        6, 7, 8, 17, 26,
        35, 44, 53,
    ];

    private int $add = 0;

    public function __construct(private FrostPlayer $player, private Skill $skill)
    {
        parent::__construct($player, 'DoubleChest', 'Skills');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $level = $this->player->getSession()->getSkillLevel($this->skill::id());
        $xp = $this->player->getSession()->getSkillXp($this->skill::id());

        foreach ($this->fillingSlots as $index => $slot) {
            $lvl = $index + 1 + $this->add;

            $itemBlock = 0 === $lvl % 5 ? $this->skill->getMenuItemEvery5Levels() : VanillaBlocks::STAINED_GLASS_PANE();
            $string = ['§r'];
            $color = '§a';
            if ($level >= $lvl) {
                if ($itemBlock instanceof StainedGlassPane) {
                    $itemBlock->setColor(DyeColor::LIME());
                }
                $string[] = '§r§aUNLOCKED';
            } elseif ($level === $lvl - 1) {
                if ($itemBlock instanceof StainedGlassPane) {
                    $itemBlock->setColor(DyeColor::YELLOW());
                }
                $color = '§e';

                $string[] = '§r§7Progress: §e'.number_format(100 / $this->skill->getXpForLevel($level + 1) * $xp).'%';
                $string[] = '§r§e'.number_format($xp).'§6/§e'.number_format($this->skill->getXpForLevel($level + 1));
            } else {
                if ($itemBlock instanceof StainedGlassPane) {
                    $itemBlock->setColor(DyeColor::RED());
                }
                $string = [];
                $color = '§c';
            }

            if ($itemBlock instanceof Block) {
                $item = $itemBlock->asItem();
            } else {
                $item = $itemBlock;
            }

            $item->setCount($lvl);

            $item->setCustomName("§r{$color}".ucwords($this->skill::id()).' Level '.Utils::roman($lvl));
            $item->setLore(array_merge($this->skill->getMenuLore($this->player, $lvl), $string));

            $inv->setItem($slot, $item);
        }

        $item = $this->skill->getBaseItem($this->player);
        $inv->setItem(0, $item->setLore(array_merge($item->getLore(), [
            '§r',
            '§r§8Increase your '.$this->skill::id().' level to',
            '§r§8unlock perks, statistic bonuses,',
            '§r§8and more!',
        ])));

        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo back')->setLore(['§r§7To your skills']));
        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem());
        if (0 === $this->add) {
            $inv->setItem(50, VanillaItems::ARROW()->setCustomName('§r§aLevels 26 - 50')->setLore(['§r§eClick to view!']));
        } else {
            $inv->setItem(50, VanillaItems::ARROW()->setCustomName('§r§aLevels 1 - 25')->setLore(['§r§eClick to view!']));
        }

        foreach ($inv->getContents(true) as $slot => $content) {
            if ($content->isNull()) {
                $i = VanillaBlocks::STAINED_GLASS_PANE()->setColor(DyeColor::GRAY())->asItem()->setCustomName('§r ');
                $i->getNamedTag()->setString('unique', uniqid());
                $inv->setItem($slot, $i);
            }
        }
    }

    public function transactionListener(FrostPlayer $frostPlayer, Item $itemIn, Item $itemOut, $action, InvMenuTransaction $transaction): InvMenuTransactionResult
    {
        $player = $transaction->getPlayer();
        $item = $transaction->getItemClicked();
        $slot = $transaction->getAction()->getSlot();

        if (BlockTypeIds::BARRIER === $item->getBlock()->getTypeId()) {
            $player->removeCurrentWindow();
        }

        if (48 === $slot) {
            new SkillsBrowseMenu($player, $this);
        }

        if (50 === $slot) {
            if (0 === $this->add) {
                $this->add = 25;
            } else {
                $this->add = 0;
            }
            $this->Inventory($this->getInventory(), $this->frostPlayer);
        }

        return $transaction->discard();
    }
}
