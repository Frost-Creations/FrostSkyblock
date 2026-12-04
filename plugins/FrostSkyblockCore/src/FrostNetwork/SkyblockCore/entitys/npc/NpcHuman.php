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

namespace FrostNetwork\SkyblockCore\entitys\npc;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\entity\Human;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\nbt\tag\CompoundTag;

abstract class NpcHuman extends Human
{
    protected string $npcId;
    protected string $displayName;

    public function __construct(string $npcId, string $displayName, Location $location, Skin $skin, ?CompoundTag $nbt = null)
    {
        $this->npcId = $npcId;
        $this->displayName = $displayName;
        $this->skin = $skin;

        $this->setNameTagAlwaysVisible(true);
        $this->canSaveWithChunk();

        $this->setNameTag($this->getDisplayName());

        parent::__construct($location, $skin, $nbt);
    }

    public function getNPCId(): string
    {
        return $this->npcId;
    }

    public function setNPCId(string $value): void
    {
        $this->npcId = $value;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function setDisplayName(string $value): void
    {
        $this->displayName = $value;
    }

    public function canBeMovedByCurrents(): bool
    {
        return false; // disable movement
    }

    public function attack(EntityDamageEvent $source): void
    {
        if ($source instanceof EntityDamageByEntityEvent) {
            $damager = $source->getDamager();

            if (!$damager instanceof FrostPlayer) {
                return;
            }

            $source->cancel();

            $this->NPCFunction($damager);
        }
    }

    abstract public function NPCFunction(FrostPlayer $player): void;

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        return parent::entityBaseTick($tickDiff);
    }

    protected function move(float $dx, float $dy, float $dz): void
    {
        // disable movement
    }
}
