<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\api\slayer;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\skills\CombatSkill;
use FrostNetwork\SkyblockCore\api\slayer\types\ZombieSlayer;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class SlayerAPI extends BaseAPI
{
    /** @var array<string, SlayerType> */
    private static array $slayers = [];

    public static function init(): void
    {
        self::registerSlayer(new ZombieSlayer());
    }

    public static function registerSlayer(SlayerType $slayer): void
    {
        self::$slayers[$slayer->getId()] = $slayer;
    }

    public static function getSlayer(string $id): ?SlayerType
    {
        return self::$slayers[strtolower($id)] ?? null;
    }

    /**
     * @return array<string, SlayerType>
     */
    public static function getSlayers(): array
    {
        return self::$slayers;
    }

    public static function startQuest(FrostPlayer $player, string $slayerId, int $tierNumber): bool
    {
        $slayer = self::getSlayer($slayerId);
        if (null === $slayer) {
            $player->sendMessage('§cInvalid Slayer type!');

            return false;
        }

        $session = $player->getSession();
        if ($session->hasActiveSlayerQuest()) {
            $player->sendMessage('§cYou already have an active Slayer quest! Cancel or complete it first.');

            return false;
        }

        $tier = $slayer->getTier($tierNumber);
        if (null === $tier) {
            $player->sendMessage('§cInvalid Slayer tier!');

            return false;
        }

        $playerLevel = $slayer->getLevelForXP($session->getSlayerXp($slayerId));
        if ($playerLevel < $tier->getRequiredSlayerLevel()) {
            $player->sendMessage("§cYou need {$slayer->getName()} Level {$tier->getRequiredSlayerLevel()} to start this tier!");

            return false;
        }

        $combatLevel = $session->getSkillLevel(CombatSkill::id());
        if ($combatLevel < $tier->getRequiredCombatLevel()) {
            $player->sendMessage("§cYou need §bCombat Level {$tier->getRequiredCombatLevel()} §cto start this tier!");

            return false;
        }

        if (EconomyAPI::getMoney($player) < $tier->getCostCoins()) {
            $player->sendMessage('§cYou do not have enough coins to start this quest! Cost: §6' . number_format($tier->getCostCoins()) . ' coins');

            return false;
        }

        EconomyAPI::removeMoney($player, (float) $tier->getCostCoins(), 'Slayer Quest Start');

        $quest = new SlayerQuest(
            slayerTypeId: $slayer->getId(),
            tier: $tier->getTier(),
            targetXP: $tier->getRequiredCombatXP()
        );

        $session->setActiveSlayerQuest($quest);
        $session->saveSlayer();

        $player->sendMessage("§a§lSLAYER QUEST STARTED! §r§eKill §c{$slayer->getName()} §emobs to spawn the boss!");
        Utils::playSound($player, 'random.levelup', 1.0, 1.2);

        return true;
    }

    public static function cancelQuest(FrostPlayer $player): bool
    {
        $session = $player->getSession();
        if (!$session->hasActiveSlayerQuest()) {
            $player->sendMessage('§cYou do not have an active Slayer quest to cancel.');

            return false;
        }

        $session->cancelActiveSlayerQuest();
        $session->saveSlayer();

        $player->sendMessage('§c§lSLAYER QUEST CANCELLED!');

        return true;
    }
}
