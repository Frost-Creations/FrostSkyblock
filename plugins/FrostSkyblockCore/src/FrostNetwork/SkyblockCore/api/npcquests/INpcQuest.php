<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
 *  Copyright (c) 2025-2026 FrostNetwork
 *  Created by Biswajit.
 *
 *  This file is part of FrostSkyblockCore and is protected by copyright law.
 *  Unauthorized reproduction, distribution, or modification of this file
 *  or any part of FrostNetwork software is strictly prohibited and may result
 *  in severe civil and criminal penalties.
 *
 *  FrostNetwork is a proprietary software product. All rights reserved.
 *  This software is licensed under the FrostNetwork End User License Agreement (EULA).
 *  For license details, please visit: https://frostnetwork.fun/license
 *
 *  By using this software, you agree to the terms and conditions outlined in the EULA.
 *  If you do not agree to these terms, you must not use this software.
 */

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\api\npcquests;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

interface INpcQuest
{
    public function getName(): string;

    public function getIdentifier();

    public function getConversationMessages(FrostPlayer $player): array; // string array

    public function getUnlockMessage(FrostPlayer $player): string; // string array, this is the message sent after the conversation message is done

    public function getNotUnlockedMessage(): string; // message sent when the player has not unlocked the quest and is trying to hit the npc

    public function onComplete(Player $player): void;

    public function getOrder(): int; // the order of which npc quest comes first, starts at 0 and then 1, 2, 3 etc

    public function getNpcPosition(): Vector3; // position of the npc, used to spawn a beacon beam.
}
