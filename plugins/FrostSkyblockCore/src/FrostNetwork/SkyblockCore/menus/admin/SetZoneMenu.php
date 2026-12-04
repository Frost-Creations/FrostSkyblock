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

namespace FrostNetwork\SkyblockCore\menus\admin;

use FrostNetwork\SkyblockCore\api\ZoneAPI;
use FrostNetwork\SkyblockCore\caches\Zone;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\GUI;
use FrostNetwork\SkyblockCore\utils\Utils;
use muqsit\invmenu\transaction\InvMenuTransaction;
use muqsit\invmenu\transaction\InvMenuTransactionResult;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

class SetZoneMenu extends GUI
{
    private const REQUIRED_ZONES = [
        11 => 'Graveyard',
        12 => 'Crypts',
        13 => 'Deep Caverns',
        14 => 'Jungle',
        15 => 'Mythological Ritual',
    ];

    public function __construct(FrostPlayer $player)
    {
        parent::__construct($player, 'Chest', 'Slayer Zone Setup');
    }

    public function Inventory(Inventory $inv, FrostPlayer $player): void
    {
        $pos1 = ZoneAPI::getPos1($player);
        $pos2 = ZoneAPI::getPos2($player);

        // Header Wand Info (Slot 4)
        $wandInfo = VanillaItems::WOODEN_AXE()->setCustomName('§r§a§lGet Selection Wand');
        $wandInfo->setLore([
            '§r§7Click to receive the selection wand.',
            '§r',
            '§r§7Current Pos1: ' . (null !== $pos1 ? "§a{$pos1->getFloorX()}, {$pos1->getFloorY()}, {$pos1->getFloorZ()}" : '§cNot Set'),
            '§r§7Current Pos2: ' . (null !== $pos2 ? "§a{$pos2->getFloorX()}, {$pos2->getFloorY()}, {$pos2->getFloorZ()}" : '§cNot Set'),
        ]);
        $inv->setItem(4, $wandInfo);

        // Zones Items
        foreach (self::REQUIRED_ZONES as $slot => $zoneName) {
            $existingZone = ZoneAPI::getZone($zoneName);
            $isSet = null !== $existingZone;

            $item = $isSet ? VanillaBlocks::EMERALD_BLOCK()->asItem() : VanillaBlocks::REDSTONE_BLOCK()->asItem();
            $titleColor = $isSet ? '§a' : '§c';
            $item->setCustomName("{$titleColor}{$zoneName}");

            $lore = [
                '§r§7Status: ' . ($isSet ? '§aCONFIGURED' : '§cNOT CONFIGURED'),
            ];

            if ($isSet) {
                $lore[] = "§r§7World: §e{$existingZone->world}";
                $lore[] = "§r§7Pos1: §e{$existingZone->pos1->getFloorX()}, {$existingZone->pos1->getFloorY()}, {$existingZone->pos1->getFloorZ()}";
                $lore[] = "§r§7Pos2: §e{$existingZone->pos2->getFloorX()}, {$existingZone->pos2->getFloorY()}, {$existingZone->pos2->getFloorZ()}";
            }

            $lore[] = '§r';
            if (null !== $pos1 && null !== $pos2) {
                $lore[] = '§r§eClick to save current selection as this zone!';
            } else {
                $lore[] = '§r§cSelect Pos1 and Pos2 first to set this zone!';
            }

            $item->setLore($lore);
            $inv->setItem($slot, $item);
        }

        // Close Barrier (Slot 22)
        $inv->setItem(22, VanillaBlocks::BARRIER()->asItem()->setCustomName('§r§cClose'));

        // Fillers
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

        if (4 === $slot) {
            ZoneAPI::giveSelectionWand($frostPlayer);
            $frostPlayer->sendMessage('§a§lWAND GIVEN! §r§eLeft-click block for Pos1, Right-click block for Pos2!');
            Utils::playSound($frostPlayer, 'random.pop');
            $frostPlayer->removeCurrentWindow();
        } elseif (22 === $slot || BlockTypeIds::BARRIER === $transaction->getItemClicked()->getBlock()->getTypeId()) {
            $frostPlayer->removeCurrentWindow();
        } elseif (isset(self::REQUIRED_ZONES[$slot])) {
            $zoneName = self::REQUIRED_ZONES[$slot];
            $pos1 = ZoneAPI::getPos1($frostPlayer);
            $pos2 = ZoneAPI::getPos2($frostPlayer);

            if (null === $pos1 || null === $pos2) {
                $frostPlayer->sendMessage("§cPlease select Pos1 and Pos2 using the Wand first!");
                Utils::playSound($frostPlayer, 'mob.villager.no');

                return $transaction->discard();
            }

            $zone = new Zone($zoneName, $frostPlayer->getWorld()->getFolderName(), $pos1, $pos2);
            ZoneAPI::setZone($zone);

            $frostPlayer->sendMessage("§a§lZONE SAVED! §r§eZone '{$zoneName}' boundaries saved to zones.json!");
            Utils::playSound($frostPlayer, 'random.levelup');

            $this->Inventory($this->getInventory(), $frostPlayer);
        }

        return $transaction->discard();
    }
}
