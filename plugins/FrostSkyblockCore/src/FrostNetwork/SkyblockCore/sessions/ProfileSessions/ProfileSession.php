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

namespace FrostNetwork\SkyblockCore\sessions\ProfileSessions;

use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\Main;

trait ProfileSession
{
    public function getCurrentProfileID(): ?string
    {
        return Main::getInstance()->getDatabase()->get("profile.{$this->getUniqueId()->toString()}.id") ?? null;
    }

    public function setCurrentProfileID(string $id): void
    {
        Main::getInstance()->getDatabase()->set("profile.{$this->getUniqueId()->toString()}.id", $id);
    }

    public function getPlayTime(?string $id = null): int
    {
        if (null === $id) {
            $this->updatePlayTime();
        }

        $profileID = null === $id ? $this->getCurrentProfileID() : $id;

        return (int) Main::getInstance()->getDatabase()->get("profile.{$this->getUniqueId()->toString()}.{$profileID}.playTime") ?? 0;
    }

    public function setPlayTime(int $value, ?string $id = null): void
    {
        $profileID = null === $id ? $this->getCurrentProfileID() : $id;
        Main::getInstance()->getDatabase()->set("profile.{$this->getUniqueId()->toString()}.{$profileID}.playTime", $value);
    }

    public function getProfiles(): array
    {
        $profile = Main::getInstance()->getDatabase()->get("profile.{$this->getUniqueId()->toString()}.profiles") ?? '[]';

        return json_decode($profile, true);
    }

    public function setProfiles(array $profiles): void
    {
        Main::getInstance()->getDatabase()->set("profile.{$this->getUniqueId()->toString()}.profiles", json_encode($profiles));
    }

    public function getProfileData(string $id): array
    {
        $data = Main::getInstance()->getDatabase()->get("{$id}.data") ?? json_encode([]);

        return json_decode($data, true);
    }

    public function setProfileData(string $id, array $data): void
    {
        Main::getInstance()->getDatabase()->set("{$id}.data", json_encode($data));
    }

    public function getPermissions(string $id, string $member): array
    {
        $data = Main::getInstance()->getDatabase()->get("{$id}.permissions.{$member}") ?? '[]';

        return json_decode($data, true);
    }

    public function setPermissions(string $id, string $member, array $data): void
    {
        Main::getInstance()->getDatabase()->set("{$id}.permissions.{$member}", json_encode($data));
    }

    /**
     * @throws \JsonException
     */
    public function saveProfiles(): void
    {
        $id = $this->getCurrentProfileID();

        Main::getInstance()->getDatabase()->set("{$id}.{$this->getUniqueId()->toString()}.inv", json_encode(ProfileAPI::getEncodeInventory($this)));

        $this->getSession()->saveStates();
        $this->getSession()->saveEconomy();
        $this->getSession()->saveVault();
        $this->getSession()->savePotionBag();
        $this->getSession()->saveSettings();
        $this->getSession()->saveSkills();
        $this->getSession()->saveWand();
        $this->getSession()->saveRank();
        $this->getSession()->saveExploration();
        $this->getSession()->saveAccessories();
        $this->getSession()->saveEffects();
        $this->getSession()->saveBoosterCookie();
    }
}
