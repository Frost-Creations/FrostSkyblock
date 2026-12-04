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

use FrostNetwork\SkyblockCore\api\API;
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

class SlayerMainMenu extends GUI
{
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'Chest', 'Slayer Quests');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $session = $player->getSession();

        // Active Quest Slot (Slot 11)
        if ($session->hasActiveSlayerQuest()) {
            $quest = $session->getActiveSlayerQuest();
            $slayer = SlayerAPI::getSlayer($quest->getSlayerTypeId());
            $tier = $slayer?->getTier($quest->getTier());

            $activeItem = \FrostNetwork\SkyblockCore\api\API::getItem('map') ?? VanillaItems::PAPER();
            $activeItem->setCustomName('§r§aActive Slayer Quest');
            $activeItem->setLore([
                "§r§7Slayer: §e{$slayer?->getName()}",
                "§r§7Tier: §cTier {$quest->getTier()} ({$tier?->getBossName()})",
                "§r§7Progress: §a" . number_format($quest->getCurrentProgressXP()) . "§f/§a" . number_format($quest->getTargetXP()) . " XP (§e" . number_format($quest->getProgressPercentage(), 1) . "%§e)",
                '§r',
                '§r§eClick to view details or cancel!',
            ]);
            $inv->setItem(11, $activeItem);
        } else {
            $noQuest = VanillaItems::PAPER()->setCustomName('§r§cNo Active Quest');
            $noQuest->setLore([
                '§r§7You currently do not have an active',
                '§r§7Slayer quest.',
                '§r',
                '§r§eSelect a Slayer category below to start!',
            ]);
            $inv->setItem(11, $noQuest);
        }

        // Zombie Slayer Category Slot (Slot 13)
        $zombieXp = $session->getSlayerXp('zombie');
        $zombieSlayer = SlayerAPI::getSlayer('zombie');
        $zombieLevel = $zombieSlayer?->getLevelForXP($zombieXp) ?? 0;

        $zombieItem = VanillaItems::ROTTEN_FLESH()->setCustomName('§r§aZombie Slayer');
        $zombieItem->setLore([
            '§r§7Revenant Horror & Atoned Horror',
            "§r§7Level: §e{$zombieLevel}§f/§e9",
            '§r§7Total XP: §a' . number_format($zombieXp) . ' XP',
            '§r',
            '§r§eClick to view quests!',
        ]);
        $inv->setItem(13, $zombieItem);

        // Close Barrier (Slot 22)
        $inv->setItem(22, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));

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

        if (11 === $slot) {
            if ($frostPlayer->getSession()->hasActiveSlayerQuest()) {
                new ActiveQuestMenu($frostPlayer);
            }
        } elseif (13 === $slot) {
            new ZombieSlayerMenu($frostPlayer);
        } elseif (22 === $slot || BlockTypeIds::BARRIER === $transaction->getItemClicked()->getBlock()->getTypeId()) {
            $frostPlayer->removeCurrentWindow();
        }

        return $transaction->discard();
    }
}
