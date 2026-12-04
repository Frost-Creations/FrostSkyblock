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

class SelericQuest extends NpcQuest
{
    public function getName(): string
    {
        return 'Talk to Seleric';
    }

    public function getIdentifier()
    {
        return 'seleric';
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
        return LanguageAPI::translate($player, 'seleric-talk');
    }

    public function getUnlockMessage(FrostPlayer $player): string
    {
        return implode("\n", LanguageAPI::translate($player, 'seleric-unlock'));
    }

    public function getNotUnlockedMessage(): string
    {
        return implode("\n", [
            "§r§7(1/1) §r§l§3Seleric: §r§7Back off chump, you're not following your quest playthrough, open your quest book and follow the instructions!",
        ]);
    }

    public function getOrder(): int
    {
        return 2;
    }

    public function getNpcPosition(): Vector3
    {
        return new Vector3(34, 69, -96);
    }
}
