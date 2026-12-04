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
use FrostNetwork\SkyblockCore\api\objective\ObjectiveAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\menus\npc\jerryMenu;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Location;
use pocketmine\entity\Villager;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\nbt\tag\CompoundTag;
use SOFe\AwaitGenerator\Await;

class JerryNPC extends Villager
{
    public array $messages = [
        'not-in-island-world',
        'not-in-island-world1',
        'not-in-island-world2',
    ];

    public function __construct(Location $location, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $nbt);
        $this->setNameTagAlwaysVisible(true);
    }

    public function getName(): string
    {
        return 'jerry';
    }

    public function move(float $dx, float $dy, float $dz): void
    {
        // NOOP
    }

    public function attack(EntityDamageEvent $source): void
    {
        $source->cancel();
        parent::attack($source);

        if ($source instanceof EntityDamageByEntityEvent) {
            $source->cancel();
            $player = $source->getDamager();

            if (!$player instanceof FrostPlayer) {
                return;
            }

            Utils::playSound($player, 'mob.villager.idle');

            $randomMessage = $this->messages[random_int(0, count($this->messages) - 1)];

            if ($player->getCurrentProfileID() === $this->getWorld()->getFolderName()) {
                if (!ProfileAPI::hasProfilePermissions($player, 'jerry')) {
                    $player->sendMessage("§cYou don't have co-op permission to talk with Jerry.");

                    return;
                }

                if (!ObjectiveAPI::hasCompletedObjective($player, 'talk-to-jerry') && 'talk-to-jerry' !== ObjectiveAPI::getCurrentObjective($player)->getId()) {
                    $player->sendMessage(LanguageAPI::translate($player, 'incomplete-quest'));

                    return;
                }

                if ('talk-to-jerry' === ObjectiveAPI::getCurrentObjective($player)?->getId()) {
                    if (!$player->isOnCooldownByName('jerry', $player)) {
                        $this->startConversation($player);
                    }

                    return;
                }

                jerryMenu::jerryMenu($player);

                return;
            }

            $player->sendMessage(LanguageAPI::translate($player, $randomMessage));
        }
    }

    public function startConversation(FrostPlayer $player): void
    {
        Await::f2c(function () use ($player) {
            $player->setCooldownByName('jerry', $player, 30);

            foreach (LanguageAPI::translate($player, 'talk-to-jerry') as $message) {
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

            ObjectiveAPI::addCompletedObjective($player, 'talk-to-jerry', 'Talk to Jerry');
            $player->nonChat = true;
        });
    }
}
