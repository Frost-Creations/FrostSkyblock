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
use FrostNetwork\SkyblockCore\api\objective\ObjectiveAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\sessions\Session;
use FrostNetwork\SkyblockCore\utils\Utils;
use SOFe\AwaitGenerator\Await;

abstract class NpcQuest extends BaseAPI implements INpcQuest
{
    public function finished(Session $session): bool
    {
        return $session->getNpcStarterQuestProgress() > $this->getOrder();
    }

    public function startConversation(FrostPlayer $player): void
    {
        Await::f2c(function () use ($player) {
            $player->setCooldown($player, 30);

            foreach ($this->getConversationMessages($player) as $message) {
                if ('' !== $message) {
                    $message = str_replace('{username}', $player->getName(), $message);
                    $player->sendMessage($message);
                }

                $player->nonChat = false;
                Utils::playSound($player, 1 === mt_rand(1, 2) ? 'mob.villager.yes' : 'mob.villager.no', 3);

                yield from $this->getStd()->sleep(60);
            }

            if (!$player->isOnline()) {
                return;
            }

            $all = NpcQuestAPI::getQuests();
            $currentIndex = array_search($this, $all);

            $this->onComplete($player);

            $handler = $player->getSession();
            $handler->setNpcStarterQuestProgress($this->getOrder() + 1);

            $id = $all[$currentIndex]->getIdentifier();
            $name = $all[$currentIndex]->getName();
            $player->removeCooldown($player);
      
            ObjectiveAPI::addCompletedObjective($player, $id, $name);

            if (!isset($all[$this->getOrder() + 1])) {
                $handler->setNpcStarterQuestProgress(-1);

                yield from $this->getStd()->sleep(20);

                $player->sendMessage(implode("\n", [
                    '§a§l Congratulations, you have completed all walkthrough quests!',
                    '§r§7§lYou are now free in the FrostNetwork universe—be sure to check out your island profile!',
                ]));

                return;
            }

            Utils::playSound($player, 'random.levelup');
            $unlockMessages = $all[$currentIndex + 1]->getUnlockMessage($player);
            $player->nonChat = true;
            $player->sendMessage($unlockMessages);
        });
    }
}
