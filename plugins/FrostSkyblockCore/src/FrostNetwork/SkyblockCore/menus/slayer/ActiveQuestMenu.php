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

class ActiveQuestMenu extends GUI
{
    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'Chest', 'Active Quest Details');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $session = $player->getSession();
        $quest = $session->getActiveSlayerQuest();

        if (null === $quest) {
            $inv->setItem(13, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cNo Active Quest'));

            return;
        }

        $slayer = SlayerAPI::getSlayer($quest->getSlayerTypeId());
        $tier = $slayer?->getTier($quest->getTier());

        // Overview (Slot 11)
        $overview = VanillaItems::PAPER()->setCustomName('§r§aActive Quest Progress');
        $overview->setLore([
            "§r§7Slayer: §e{$slayer?->getName()}",
            "§r§7Tier: §cTier {$quest->getTier()} ({$tier?->getBossName()})",
            '§r',
            "§r§7Progress: §a" . number_format($quest->getCurrentProgressXP()) . "§f/§a" . number_format($quest->getTargetXP()) . " XP",
            "§r§7Percentage: §e" . number_format($quest->getProgressPercentage(), 1) . "%",
            "§r§7Boss Status: " . ($quest->isBossSpawned() ? '§a§lSPAWNED!' : '§eHunting Mobs...'),
        ]);
        $inv->setItem(11, $overview);

        // Cancel Button (Slot 15)
        $cancel = \FrostNetwork\SkyblockCore\api\API::getItem('redstone_block') ?? VanillaItems::REDSTONE();
        $cancel->setCustomName('§r§c§lCancel Quest');
        $cancel->setLore([
            '§r§7Click to cancel your active Slayer quest.',
            '§r§cWarning: Coins spent will not be refunded!',
        ]);
        $inv->setItem(15, $cancel);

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

        if (15 === $slot) {
            if (SlayerAPI::cancelQuest($frostPlayer)) {
                $frostPlayer->removeCurrentWindow();
            }
        } elseif (22 === $slot || BlockTypeIds::BARRIER === $transaction->getItemClicked()->getBlock()->getTypeId()) {
            $frostPlayer->removeCurrentWindow();
        }

        return $transaction->discard();
    }
}
