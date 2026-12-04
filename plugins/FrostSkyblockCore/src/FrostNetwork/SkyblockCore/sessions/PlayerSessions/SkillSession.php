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

namespace FrostNetwork\SkyblockCore\sessions\PlayerSessions;

use FrostNetwork\SkyblockCore\api\skills\Skill;
use FrostNetwork\SkyblockCore\api\skills\SkillAPI;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\world\sound\XpLevelUpSound;

trait SkillSession
{
    private array $skills = [];

    public function loadSkills(): void
    {
        $this->skills = json_decode($this->getDatabase()->get("skills.{$this->profileID}.{$this->frostPlayer}") ?? '[]', true);
    }

    public function saveSkills(): void
    {
        $this->getDatabase()->set("skills.{$this->profileID}.{$this->frostPlayer}", json_encode($this->skills));

        if (!isset($this->skills)) {
            return;
        }
        unset($this->skills);
    }

    public function getSkillDamage(): float
    {
        return $this->skills['damage'] ?? 0.0;
    }

    public function increaseSkillDamage(float $damage): void
    {
        $this->skills['damage'] = $this->getSkillDamage() + $damage;
    }

    public function getSkillLevel(string $skill): int
    {
        return $this->skills[strtolower($skill)][0] ?? 0;
    }

    public function getSkillXp(string $skill): float
    {
        return $this->skills[strtolower($skill)][1] ?? 0;
    }

    public function setSkillLevel(string $skill, int $level): void
    {
        $this->skills[strtolower($skill)][0] = $level;
    }

    public function setSkillXp(string $skill, float $xp): void
    {
        $this->skills[strtolower($skill)][1] = $xp;
    }

    public function getNextLevelPercentage(string $skill): float
    {
        $level = $this->getSkillLevel($skill);

        if ($level >= 50) {
            return 100;
        }

        return 100 / SkillAPI::getSkill($skill)->getXpForLevel($level + 1) * $this->getSkillXp($skill);
    }

    public function increaseSkillXp(string $skill, float $xp): void
    {
        $skillClass = SkillAPI::getSkill($skill);
        if ($skillClass instanceof Skill && $this->getSkillLevel($skill) >= $skillClass->getMaxLevel()) {
            return;
        }

        if ($this->hasBoosterCookie()) {
            $xp *= 1.25;
        }

        if (!isset($this->skills[strtolower($skill)][1])) {
            $this->skills[strtolower($skill)][1] = 0;
        }

        $player = $this->player;
        $level = $this->getSkillLevel($skill);
        $this->skills[strtolower($skill)][1] += $xp;

        $percent = (int) (($this->getSkillXp($skill) / $skillClass->getXpForLevel($level + 1)) * 100);
        if (null !== $player) {
            $player->sendPopup("§b+{$xp} §7{$skill} §f(".$percent.')');
            Utils::playSound($player, 'Orb', 2, 2);
        }

        if ($skillClass instanceof Skill) {
            if ($this->getSkillXp($skill) >= $skillClass->getXpForLevel($level + 1)) {
                if (null === $player) {
                    return;
                }

                $this->setSkillLevel($skill, $level + 1);
                $this->setSkillXp($skill, 0);

                $skillClass->onLevelUp($player, $level + 1);
                $player->getWorld()->addSound($player->getPosition(), new XpLevelUpSound(30), [$player]);
            }
        }
    }
}
