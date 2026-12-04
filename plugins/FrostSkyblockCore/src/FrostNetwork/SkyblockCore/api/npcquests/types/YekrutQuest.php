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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\npcquests\NpcQuest;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class YekrutQuest extends NpcQuest
{
    public function getName(): string
    {
        return 'Talk to Yekrut';
    }

    public function getIdentifier()
    {
        return 'yekrut';
    }

    public function onComplete(Player $player): void
    {
        $items = [
            API::getItem(CustomItemIds::ROGUE_SWORD),
        ];

        foreach ($items as $item) {
            $player->getInventory()->addItem($item);
        }
    }

    public function getConversationMessages(FrostPlayer $player): array
    {
        return LanguageAPI::translate($player, 'yekrut-talk');
    }

    public function getUnlockMessage(FrostPlayer $player): string
    {
        return implode("\n", LanguageAPI::translate($player, 'yekrut-unlock'));
    }

    public function getNotUnlockedMessage(): string
    {
        return implode("\n", [
            "§r§7[1/1] §r§2Yekrut: §r§aDid you talk to Gared yet? He's located somewhere near me.",
        ]);
    }

    public function getOrder(): int
    {
        return 0;
    }

    public function getNpcPosition(): Vector3
    {
        return new Vector3(-7, 69, -79);
    }
}
