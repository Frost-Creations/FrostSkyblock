<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\menus\settings;

use FrostNetwork\SkyblockCore\api\skills\CombatSkill;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;

class settingsMenu
{
    public static function settings(FrostPlayer $player): void
    {
        $settings = $player->getSession();
        $combatLevel = $settings->getSkillLevel(CombatSkill::id());
        $hasAutoInvUnlocked = $combatLevel >= 6;

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($settings, $hasAutoInvUnlocked) {
            if (null === $data) {
                return;
            }

            $settings->setSettings('drop-notification', $data[2]);
            $settings->setSettings('sounds', $data[4]);
            if ($hasAutoInvUnlocked && isset($data[6])) {
                $settings->setAutoInv((bool) $data[6]);
            }
        });

        $form->setTitle('§c§u§s§t§o§m§rSettings Menu');
        $form->addHeader('Player Settings');
        $form->addDivider();
        $form->addToggle('Item Drop Notification', $settings->getSettings('drop-notification'));
        $form->addDivider();
        $form->addToggle('Sound Effects', $settings->getSettings('sounds'));

        if ($hasAutoInvUnlocked) {
            $form->addDivider();
            $form->addToggle('Auto-Inventory', $settings->getAutoInv());
        }

        $player->sendForm($form);
    }
}
