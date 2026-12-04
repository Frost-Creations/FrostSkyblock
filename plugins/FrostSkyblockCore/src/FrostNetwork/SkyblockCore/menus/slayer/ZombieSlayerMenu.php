<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\menus\slayer;

use FrostNetwork\SkyblockCore\api\slayer\SlayerAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class ZombieSlayerMenu extends GUI
{
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'DoubleChest', 'Zombie Slayer');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $session = $player->getSession();
        $slayer = SlayerAPI::getSlayer('zombie');
        if (null === $slayer) {
            return;
        }

        $totalXp = $session->getSlayerXp('zombie');
        $level = $slayer->getLevelForXP($totalXp);
        $reqNextXp = $slayer->getRequiredXPForLevel($level + 1);

        // Header overview item (Slot 4)
        $header = VanillaItems::ROTTEN_FLESH()->setCustomName('§r§aZombie Slayer Level ' . $level);
        $headerLore = [
            '§r§7Slay Zombies and defeat the Revenant',
            '§r§7Horror to unlock powerful rewards!',
            '§r',
            "§r§7Progress: §a" . number_format($totalXp) . "§f/§a" . number_format($reqNextXp) . ' XP',
            "§r§7Permanent Health: §a+" . $slayer->getPermanentHealthBonus($level) . ' HP',
        ];
        if ($slayer->getPermanentRegenBonus($level) > 0) {
            $headerLore[] = "§r§7Health Regen: §a+" . $slayer->getPermanentRegenBonus($level) . ' HP/s';
        }
        $header->setLore($headerLore);
        $inv->setItem(4, $header);

        // Tier slots: Tier I (Slot 20), Tier II (Slot 21), Tier III (Slot 22), Tier IV (Slot 23), Tier V (Slot 24)
        $tierSlots = [1 => 20, 2 => 21, 3 => 22, 4 => 23, 5 => 24];

        foreach ($tierSlots as $tierNum => $slot) {
            $tier = $slayer->getTier($tierNum);
            if (null === $tier) {
                continue;
            }

            $locked = $level < $tier->getRequiredSlayerLevel();
            $tierItem = $locked ? VanillaBlocks::STAINED_GLASS_PANE()->asItem() : VanillaItems::ROTTEN_FLESH();

            $titleColor = $locked ? '§c' : '§a';
            $tierItem->setCustomName("{$titleColor}Tier {$tierNum}: {$tier->getBossName()}");

            $lore = [
                "§r§7Boss Level: §c" . $tier->getBossLevel(),
                "§r§7Cost: §6" . number_format($tier->getCostCoins()) . " Coins",
                "§r§7Combat XP Needed: §e" . number_format($tier->getRequiredCombatXP()) . " XP",
                "§r§7Slayer XP Reward: §a+" . number_format($tier->getRewardSlayerXP()) . " XP",
                "§r§7Boss HP: §a" . number_format($tier->getHealth()),
                "§r§7Boss DPS: §c" . number_format($tier->getDamage()) . "/s",
                '§r',
                '§r§7Abilities: §e' . implode(', ', $tier->getAbilities()),
                '§r',
            ];

            if ($locked) {
                $lore[] = "§r§cRequires Zombie Slayer Level {$tier->getRequiredSlayerLevel()}!";
            } else {
                $lore[] = '§r§eClick to start this quest!';
            }

            $tierItem->setLore($lore);
            $inv->setItem($slot, $tierItem);
        }

        // Navigation
        $inv->setItem(48, VanillaItems::ARROW()->setCustomName('§r§aGo Back')->setLore(['§r§7To Slayer Main Menu']));
        $inv->setItem(49, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));

        // Gray Glass Fillers
        foreach ($inv->getContents(true) as $slot => $content) {
            if ($content->isNull()) {
                $inv->setItem($slot, VanillaBlocks::STAINED_GLASS_PANE()->asItem()->setCustomName('§r '));
            }
        }
    }

    public function transactionListener(
        FrostPlayer $frostPlayer,
        Item $itemIn,
        Item $itemOut,
        $action,
        InvMenuTransaction $transaction
    ): InvMenuTransactionResult {
        $slot = $transaction->getAction()->getSlot();

        if (48 === $slot) {
            new SlayerMainMenu($frostPlayer);
        } elseif (49 === $slot || BlockTypeIds::BARRIER === $transaction->getItemClicked()->getBlock()->getTypeId()) {
            $frostPlayer->removeCurrentWindow();
        } elseif ($slot >= 20 && $slot <= 24) {
            $tierMap = [20 => 1, 21 => 2, 22 => 3, 23 => 4, 24 => 5];
            $tierNum = $tierMap[$slot] ?? 1;

            if (SlayerAPI::startQuest($frostPlayer, 'zombie', $tierNum)) {
                $frostPlayer->removeCurrentWindow();
            }
        }

        return $transaction->discard();
    }
}
