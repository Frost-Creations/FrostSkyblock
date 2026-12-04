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

namespace FrostNetwork\SkyblockCore\menus\states;

use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;

class statesMenu
{
    public static function menu(FrostPlayer $player): void
    {
        $form = new FrostSimpleForm(function (FrostPlayer $player, ?int $data) {
            if (null === $data) {
                return;
            }
        });

        $stats = $player->getSession();

        $content = implode("\n", [
            '§r§6§l» §r§6Max Health§6: §7'.$stats->getMaxHealth(),
            '§r§6§l» §r§6Defense§6: §7'.$stats->getDefense(),
            '§r§6§l» §r§6Strength§6: §7'.$stats->getStrength(),
            '§r§6§l» §r§6Speed§6: §7'.$stats->getSpeed(),
            '§r§6§l» §r§6Crit Chance§6: §7'.$stats->getCritChance().'',
            '§r§6§l» §r§6Crit Damage§6: §7'.$stats->getCritDamage().'',
            '§r§6§l» §r§6Intelligence§6: §7'.$stats->getIntelligence(),
            '§r§6§l» §r§6Mining Fortune§6: §7'.$stats->getMiningFortune().'',
            '§r§6§l» §r§6Farming Fortune§6: §7'.$stats->getFarmingFortune().'',
            '§r§6§l» §r§6Foraging Fortune§6: §7'.$stats->getForagingFortune().'',
            '§r§6§l» §r§6Magic Damage§6: §7'.$stats->getMagicDamage(),
            '§r§6§l» §r§6Mining Speed§6: §7'.$stats->getMiningSpeed(),
            '§r§6§l» §r§6Fishing Speed§6: §7'.$stats->getFishingSpeed(),
        ]);

        $form->setTitle('§l§eStats Menu');
        $form->setContent($content);
        $player->sendForm($form);
    }
}
