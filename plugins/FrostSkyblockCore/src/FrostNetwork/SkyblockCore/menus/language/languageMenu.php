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

namespace FrostNetwork\SkyblockCore\menus\language;

use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class languageMenu
{
    public static function sendTo(FrostPlayer $player): void
    {
        $currentLang = $player->getPlayerLanguage();
        $defaultLangIndex = ('Hindi' === $currentLang) ? 1 : 0;

        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data): void {
            if (null === $data || !isset($data[0])) {
                return;
            }

            $languageOptions = [
                0 => 'English',
                1 => 'Hindi',
            ];

            $language = $languageOptions[$data[0]] ?? 'English';
            $player->setLanguage($language);

            Utils::playSound($player, $language);

            $message = match ($language) {
                'English' => '§a✓ §r§7Language updated to English',
                'Hindi' => '§a✓ §r§7Bhasha ab Hindi mein set kar di gayi hai.',
                default => '§c⚠ §r§7Unknown language selected'
            };

            $player->sendMessage($message);
        });

        $form->setTitle('§l§bLanguage Selection');
        $form->addDropdown('§eSelect your preferred language:', ['English', 'Hindi'], $defaultLangIndex);
        $player->sendForm($form);
    }
}
