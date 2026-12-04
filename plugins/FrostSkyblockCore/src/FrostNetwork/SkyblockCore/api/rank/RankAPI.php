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

namespace FrostNetwork\SkyblockCore\api\rank;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;

class RankAPI extends BaseAPI
{
    private static array $ranks = [];

    public static function registerRanks(): void
    {
        // Owner Rank
        self::$ranks[] = new Rank('owner', ' &c&l{player}', ' &c&l{player} &f&l> &r', ['recipe.cmd', 'rank.cmd']);

        // Staff Ranks
        self::$ranks[] = new Rank('admin', ' &e{player}', ' &7{player} &7> &r', ['recipe.cmd', 'rank.cmd']);
        self::$ranks[] = new Rank('mod', ' &e{player}', ' &7{player} &7> &r', ['recipe.cmd']);
        self::$ranks[] = new Rank('helper', ' &e{player}', ' &7{player} &7> &r', ['recipe.cmd']);
        self::$ranks[] = new Rank('trial', ' &e{player}', ' &7{player} &7> &r', ['recipe.cmd']);

        // Buyable Ranks
        self::$ranks[] = new Rank('ultimate', ' &e{player}', ' &f{player}&f> &r', []);
        self::$ranks[] = new Rank('pro', ' &e{player}', ' &f{player}&f> &r', []);
        self::$ranks[] = new Rank('elite', ' &e{player}', ' &f{player}&f> &r', []);
        self::$ranks[] = new Rank('platinum', ' &f{player}', ' &f{player}&f> &r', []);
        self::$ranks[] = new Rank('ruby', ' &f{player}', ' &f{player}&f> &r', []);

        // Default Rank
        self::$ranks[] = new Rank('default', ' &f{player}', ' &7{player}&7> &r', []);
    }

    /**
     * @return Rank[]
     */
    public static function getRanks(): array
    {
        return self::$ranks;
    }

    public static function getRankByName(string $rankName): ?Rank
    {
        $outputRank = null;

        foreach (self::$ranks as $rank) {
            if (strtolower($rank->getName()) === strtolower($rankName)) {
                $outputRank = $rank;

                break;
            }
        }

        return $outputRank;
    }

    public static function handleTemporaryRank(FrostPlayer $player): void
    {
        $session = $player->getSession();
        $tempTime = $session->getTemporaryTime();

        if (null === $tempTime) {
            return;
        }

        if ($tempTime <= time()) {
            self::resetRank($player);
        }
    }

    public static function resetRank(FrostPlayer $player): void
    {
        $session = $player->getSession();
        $player->sendMessage(LanguageAPI::translate($player, 'rank-expired', ['{rank}' => $player->getSession()->getRank()->getName()]));
        $session->setRank(self::getRankByName('default'));
        Utils::playSound($player, 'note.bass', 1.5, 3);
        $session->setTemporaryTime(null);
    }
}
