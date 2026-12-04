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

namespace FrostNetwork\SkyblockCore\entitys\npc;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\nbt\tag\CompoundTag;
use SOFe\AwaitGenerator\Await;

abstract class NpcLiving extends Living
{
    public function __construct(Location $location, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $nbt);
        $this->setNameTagAlwaysVisible(true);
    }

    public function getName(): string
    {
        return 'npc';
    }

    public function canBeMovedByCurrents(): bool
    {
        return false; // disable movement
    }

    public function attack(EntityDamageEvent $source): void
    {
        if ($source instanceof EntityDamageByEntityEvent) {
            $damager = $source->getDamager();

            if (!$damager instanceof FrostPlayer) {
                return;
            }

            $source->cancel();

            $this->NPCFunction($damager);
        }
    }

    abstract public function NPCFunction(FrostPlayer $player): void;

    protected function move(float $dx, float $dy, float $dz): void
    {
        // disable movement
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
                Utils::playSound($player, 1 === mt_rand(1, 2) ? 'mob.villager.yes' : 'mob.villager.no');

                yield from BaseAPI::getStd()->sleep(40);
            }

            if (!$player->isOnline()) {
                return;
            }

            $player->nonChat = true;
        });
    }
}
