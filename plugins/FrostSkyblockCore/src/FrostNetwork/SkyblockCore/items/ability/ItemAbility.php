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

namespace FrostNetwork\SkyblockCore\items\ability;

use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\item\Item;

abstract class ItemAbility
{
    protected int $manaCost;
    protected int $cooldown;
    protected string $abilityName;

    public function __construct(string $abilityName, int $manaCost, int $cooldown)
    {
        $this->manaCost = $manaCost;
        $this->cooldown = $cooldown;
        $this->abilityName = $abilityName;
    }

    public function start(FrostPlayer $player, Item $item): bool
    {
        if ($player::getCooldownByName($this->abilityName, $player) > 0) {
            $player->sendPopup('§cCooldown (§b'.number_format($player::getCooldownByName($this->abilityName, $player), 2).'s§r§c)');

            return false;
        }

        if ($player->getSession()->getIntelligence() < $this->manaCost) {
            $player->sendPopup('§cNot enough mana');

            return false;
        }

        $bool = $this->execute($player, $item);

        if ($bool) {
            $player::setCooldownByName($this->abilityName, $player, $this->cooldown);
            $player->getSession()->setIntelligence($player->getSession()->getIntelligence() - $this->manaCost);
            Utils::playSound($player, 'Orb', 2, 2);

            if ($this->manaCost > 0) {
                $player->sendPopup("§c-{$this->manaCost} Mana ({$this->abilityName}§r§c)");
            }
        }

        return $bool;
    }

    abstract protected function execute(FrostPlayer $player, Item $item): bool;
}
