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

namespace FrostNetwork\SkyblockCore\blocks\portal;

use customiesdevs\customies\block\component\BlockComponents;
use customiesdevs\customies\block\component\BlockComponentsTrait;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\objective\ObjectiveAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\NetherPortal;
use pocketmine\entity\Entity;

class IslandPortal extends NetherPortal implements BlockComponents
{
    use BlockComponentsTrait;

    public function hasEntityCollision(): bool
    {
        return true;
    }

    public function onEntityInside(Entity $player): bool
    {
        if ($player instanceof FrostPlayer) {
            if (!ObjectiveAPI::hasCompletedObjective($player, 'talk-to-jerry')) {
                if (!$player->isOnCooldown($player)) {
                    $direction = $player->getDirectionVector()->normalize();
                    $player->knockBack(-$direction->x, -$direction->z, 0.5);
                    Utils::playSound($player, 'note.hat', 2);
                    $player->setCooldown($player, 2);
                    $player->sendMessage(LanguageAPI::translate($player, 'incomplete-quest'));
                }

                return false;
            }

            if (!$player->isOnCooldown($player)) {
                Utils::transferToHub($player);
                $player->setCooldown($player, 10);

                if (!ObjectiveAPI::hasCompletedObjective($player, 'go-to-portal') && 'go-to-portal' === ObjectiveAPI::getCurrentObjective($player)->getId()) {
                    ObjectiveAPI::addCompletedObjective($player, 'go-to-portal', 'Go To Portal');
                }
            }
        }

        return true;
    }
}
