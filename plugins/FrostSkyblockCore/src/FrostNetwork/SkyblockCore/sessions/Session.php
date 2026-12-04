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

namespace FrostNetwork\SkyblockCore\sessions;

use FrostNetwork\SkyblockCore\api\DatabaseAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\Accessorysession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\BoosterCookieSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\EconomySession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\EffectSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\ExplorationSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\PetSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\PotionSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\SettingsSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\SkillSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\SlayerSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\StatsSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\VaultSession;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\WandSession;
use FrostNetwork\SkyblockCore\sessions\ProfileSessions\CollectionSession;
use FrostNetwork\SkyblockCore\sessions\ProfileSessions\ObjectiveSession;
use FrostNetwork\SkyblockCore\sessions\ProfileSessions\SessionIslandData;

class Session
{
    use SessionIslandData;
    use StatsSession;
    use EconomySession;
    use VaultSession;
    use PotionSession;
    use RankSession;
    use ObjectiveSession;
    use SettingsSession;
    use SkillSession;
    use WandSession;
    use ExplorationSession;
    use CollectionSession;
    use Accessorysession;
    use EffectSession;
    use SlayerSession;
    use PetSession;
    use BoosterCookieSession;

    // @var string
    private string $profileID;

    private ?string $frostPlayer;

    private ?FrostPlayer $player;

    public function __construct(string $id, ?FrostPlayer $player = null)
    {
        $this->profileID = $id;
        $this->frostPlayer = $player?->getUniqueId()->toString();
        $this->player = $player;
    }

    public function getDatabase(): DatabaseAPI
    {
        return Main::getInstance()->getDatabase();
    }

    public function getPlayer(): ?FrostPlayer
    {
        return $this->player;
    }

    /**
     * @throws \JsonException
     */
    public function loadAll(): void
    {
        $this->loadStates();
        $this->loadEconomy();
        $this->loadVault();
        $this->loadPotionBag();
        $this->loadRank();
        $this->loadSettings();
        $this->loadSkills();
        $this->loadSlayer();
        $this->loadWand();
        $this->loadExploration();
        $this->loadAccessories();
        $this->loadPets();
        $this->loadBoosterCookie();
    }
}
