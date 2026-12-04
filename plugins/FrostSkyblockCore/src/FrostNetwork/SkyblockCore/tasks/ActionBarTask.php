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

namespace FrostNetwork\SkyblockCore\tasks;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\network\mcpe\protocol\types\DeviceOS;
use pocketmine\scheduler\Task;

class ActionBarTask extends Task
{
    private const HEALTH_SYMBOLS = [
        '', '', '', '', '', '', '', '', '', '',
        '', '', '', '', '', '', '', '', '', '',
        '', '', '', '', '', '', '', '', '', '',
        '', '', '', '', '', '', '', '', '', '',
        '',
    ];

    private const INTELLIGENCE_SYMBOLS = [
        '', '', '', '', '', '', '', '', '', '',
        '', '', '', '', '', '', '', '', '', '',
        '', '', '', '', '', '', '', '', '', '',
        '', '', '', '', '', '', '', '', '', '',
        '',
    ];

    private FrostPlayer $player;

    public function __construct(FrostPlayer $player)
    {
        $this->player = $player;
    }

    public function onRun(): void
    {
        $this->updateTip($this->player);
    }

    private function updateTip(FrostPlayer $player): void
    {
        $data = $player->getSession();

        if (null === $data) {
            return;
        }

        if ($player->isCreative()) {
            return;
        }

        $playerData = $player->getPlayerInfo()->getExtraData();

        $maxHealth = $data->getMaxHealth();
        $maxIntelligence = $data->getMaxIntelligence();

        if ($maxHealth <= 0 || $maxIntelligence <= 0) {
            return;
        }

        $healthPercent = min(100, max(0, ($data->getHealth() / $maxHealth) * 100));
        $healthIndex = (int) floor(($healthPercent / 100) * (count(self::HEALTH_SYMBOLS) - 1));
        $healthIcon = self::HEALTH_SYMBOLS[$healthIndex];

        $intelligencePercent = min(100, max(0, ($data->getIntelligence() / $maxIntelligence) * 100));
        $intelligenceIndex = (int) floor(($intelligencePercent / 100) * (count(self::INTELLIGENCE_SYMBOLS) - 1));
        $intelligenceIcon = self::INTELLIGENCE_SYMBOLS[$intelligenceIndex];

        $health = (int) $data->getHealth().'/'.$maxHealth;
        $mana = (int) $data->getIntelligence().'/'.$maxIntelligence;

        $spacing = (DeviceOS::ANDROID === $playerData['DeviceOS'] || DeviceOS::IOS === $playerData['DeviceOS']) ? '             ' : '        ';
        $iconSpacing = (DeviceOS::ANDROID === $playerData['DeviceOS'] || DeviceOS::IOS === $playerData['DeviceOS']) ? '         ' : '    ';

        $tip = "§c{$health} §r§7Health{$spacing}Mana §b{$mana}\n{$healthIcon}{$iconSpacing}{$intelligenceIcon}";
        $player->sendActionBarMessage($tip);
    }
}
