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

namespace FrostNetwork\SkyblockCore\entitys\npc\npcs;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\entitys\npc\NpcLiving;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\npc\CommunityShop;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\nbt\tag\CompoundTag;
use SOFe\AwaitGenerator\Await;

class ElizabethNPC extends NpcLiving
{
    public static function getNetworkTypeId(): string
    {
        return 'frost:npc_elizabeth';
    }

    public function NPCFunction(FrostPlayer $player): void
    {
        $talked = (bool) BaseAPI::getDatabase()->get("talk:elizabeth:{$player->getUniqueId()->toString()}") ?? false;

        if (!$talked) {
            BaseAPI::getDatabase()->set("talk:elizabeth:{$player->getUniqueId()->toString()}", true);
            $this->startConversation($player, 'elizabeth');

            return;
        }

        CommunityShop::shopMenu($player);
    }

    public function startConversation(FrostPlayer $player, string $npcId): void
    {
        Await::f2c(function () use ($player, $npcId): \Generator {
            $player->setCooldownByName($npcId, $player, 30);

            foreach (LanguageAPI::translate($player, 'talk-to-' . $npcId) as $message) {
                if ('' !== $message) {
                    $message = str_replace('{username}', $player->getName(), $message);
                    $player->sendMessage($message);
                }

                $player->nonChat = false;
                Utils::playSound($player, 1 === mt_rand(1, 2) ? 'mob.villager.yes' : 'mob.villager.no', 3);

                yield from BaseAPI::getStd()->sleep(40);
            }

            if (!$player->isOnline()) {
                return;
            }

            $player->nonChat = true;
        });
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);
        $this->setScale(1.2);
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(2.0, 1.0);
    }
}
