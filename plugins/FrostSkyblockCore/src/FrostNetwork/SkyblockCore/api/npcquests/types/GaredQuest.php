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

namespace FrostNetwork\SkyblockCore\api\npcquests\types;

use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\npcquests\NpcQuest;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class GaredQuest extends NpcQuest
{
    public function getName(): string
    {
        return 'Talk to Gared';
    }

    public function getIdentifier()
    {
        return 'gared';
    }

    public function onComplete(Player $player): void
    {
        $items = [
            VanillaItems::DIAMOND()->setCount(5),
        ];

        foreach ($items as $item) {
            $player->getInventory()->addItem($item);
        }
    }

    public function getConversationMessages(FrostPlayer $player): array
    {
        return LanguageAPI::translate($player, 'gared-talk');
    }

    public function getUnlockMessage(FrostPlayer $player): string
    {
        return implode("\n", LanguageAPI::translate($player, 'gared-unlock'));
    }

    public function getNotUnlockedMessage(): string
    {
        return implode("\n", [
            "§r§7(1/1) §r§l§3Gared: §r§7Sorry, can't help you, you have to finish §3[QUEST: Talk to Yekrut]",
        ]);
    }

    public function getOrder(): int
    {
        return 1;
    }

    public function getNpcPosition(): Vector3
    {
        return new Vector3(10, 69, -89);
    }
}
