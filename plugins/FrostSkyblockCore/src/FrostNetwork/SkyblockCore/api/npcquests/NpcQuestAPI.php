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

namespace FrostNetwork\SkyblockCore\api\npcquests;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\npcquests\types\AdamQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\GaredQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\JadeQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\LukeQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\RennaQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\SelericQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\WalterQuest;
use FrostNetwork\SkyblockCore\api\npcquests\types\YekrutQuest;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\utils\TextFormat;

class NpcQuestAPI extends BaseAPI
{
    /** @var NpcQuest[] */
    private static array $quests = [];

    public static function init(): void
    {
        self::register(new YekrutQuest());
        self::register(new GaredQuest());
        self::register(new SelericQuest());
        self::register(new AdamQuest());
        self::register(new RennaQuest());
        self::register(new WalterQuest());
        self::register(new LukeQuest());
        self::register(new JadeQuest());
    }

    public static function register(NpcQuest $quest): void
    {
        self::$quests[$quest->getOrder()] = $quest;
        self::$quests[strtolower(TextFormat::clean($quest->getIdentifier()))] = $quest;
    }

    /**
     * @return NpcQuest[]
     */
    public static function getQuests(): array
    {
        return self::$quests;
    }

    public static function onHit(FrostPlayer $player, string $entity): void
    {
        $selectedQuest = null;
        $originalSelectedQuest = null;

        if ($player->isOnCooldown($player)) {
            return;
        }

        foreach (self::$quests as $quest) {
            if ($quest->getIdentifier() === $entity) {
                $selectedQuest = $quest;
                $originalSelectedQuest = $quest;

                break;
            }
        }

        if (null === $selectedQuest) {
            return;
        }
        $session = $player->getSession();

        if ($selectedQuest->finished($session)) {
            Utils::playSound($player, 'mob.villager.no');
            $player->sendMessage('you have already finished this quest, do next one');

            return;
        }

        $progress = $session->getNpcStarterQuestProgress();

        if (-1 === $progress) {
            $player->sendMessage('you have already finished all npc starter quests.');

            return;
        }

        $currentQuest = self::$quests[$progress] ?? null;

        if (null === $currentQuest) {
            $player->sendMessage('error?');

            return;
        }

        if ($currentQuest->getOrder() === $selectedQuest->getOrder()) {
            $selectedQuest->startConversation($player);

            return;
        }

        $player->sendMessage($originalSelectedQuest->getNotUnlockedMessage());
    }
}
