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

use FrostNetwork\SkyblockCore\api\rank\Rank;
use FrostNetwork\SkyblockCore\api\rank\RankAPI;
use FrostNetwork\SkyblockCore\Main;

trait RankSession
{
    private Rank $rank;
    private array $temprank = [];
    private array $permissions = [];

    public function loadRank(): void
    {
        $rankName = Main::getInstance()->getDatabase()->get("rank.{$this->getPlayer()->getUniqueId()->toString()}") ?? 'default';
        $time = Main::getInstance()->getDatabase()->get("rank.{$this->getPlayer()->getUniqueId()->toString()}.time") ?? null;

        $this->temprank['time'] = $time;

        $rank = RankAPI::getRankByName($rankName) ?? RankAPI::getRankByName('default');
        if ($rank !== null) {
            $this->setRank($rank);
        }
    }

    public function saveRank(): void
    {
        if (isset($this->rank)) {
            $value = $this->rank->getName();
            Main::getInstance()->getDatabase()->set("rank.{$this->getPlayer()->getUniqueId()->toString()}", $value);
            Main::getInstance()->getDatabase()->set("rank.{$this->getPlayer()->getUniqueId()->toString()}.time", $this->temprank['time'] ?? null);
        }
    }

    public function getTemporaryTime(): ?int
    {
        $time = $this->temprank['time'];

        return '' !== $time && null !== $time ? (int) $time : null;
    }

    public function setTemporaryTime(?int $durationInSeconds): void
    {
        $value = null !== $durationInSeconds ? time() + $durationInSeconds : null;
        $this->temprank['time'] = $value;
    }

    public function setRank(Rank $rank): void
    {
        $this->rank = $rank;
        $this->updatePermissions();
    }

    public function getRank(): Rank
    {
        return $this->rank;
    }

    public function updatePermissions(): void
    {
        $permissions = $this->rank->getPerms();
        $this->removePermissions();

        $perms = [];
        foreach ($permissions as $permission) {
            $perms[$permission] = true;
            $this->permissions['permission'] = $this->getPlayer()->addAttachment(Main::getInstance());
            $this->permissions['permission']->clearPermissions();
            $this->permissions['permission']->setPermissions($perms);
        }
    }

    public function removePermissions(): void
    {
        if (isset($this->permissions['permission'])) {
            $this->getPlayer()->removeAttachment($this->permissions['permission']);
            unset($this->permissions['permission']);
        }
    }
}
