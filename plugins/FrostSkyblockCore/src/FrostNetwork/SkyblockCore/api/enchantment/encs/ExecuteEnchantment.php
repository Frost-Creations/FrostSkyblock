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

namespace FrostNetwork\SkyblockCore\api\enchantment\encs;

use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostItem;
use pocketmine\event\Event;
use pocketmine\item\enchantment\ItemFlags;

class ExecuteEnchantment extends FrostEnchantment
{
    private const PERCENT_PER_MISSING_HEALTH = [
        1 => 0.2,
        2 => 0.4,
        3 => 0.6,
        4 => 0.8,
        5 => 1.0,
        6 => 1.25,
    ];

    public function __construct(string $name, int $rarity, int $primaryItemFlags, int $secondaryItemFlags, int $maxLevel, private int $id)
    {
        parent::__construct($name, $rarity, ItemFlags::ALL, ItemFlags::NONE, $maxLevel);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCostPerLevel(): int
    {
        return 10;
    }

    public function updateItem(FrostItem $item, int $level, int $oldLevel): FrostItem
    {
        return $item;
    }

    public function getDescription(int $level): array
    {
        $percent = self::PERCENT_PER_MISSING_HEALTH[$level] ?? ($level * 0.2);

        return [
            '§r§7Increases damage dealt by §a+' . $percent . '% §7for',
            '§r§7every §a1% §7of health the target is missing.',
        ];
    }

    public function Reaction(FrostPlayer $player, Event $event): void
    {
        if ($event instanceof playerAttackEntity) {
            $entity = $event->getEntity();
            $health = $entity->getHealth();
            $maxHealth = $entity->getMaxHealth();

            if ($maxHealth > 0 && $health < $maxHealth) {
                $missingHealthPercent = max(0.0, 100.0 - (($health / $maxHealth) * 100.0));

                $item = $player->getInventory()->getItemInHand();
                $enchantmentInstance = $item->getEnchantment($this);
                if ($enchantmentInstance !== null) {
                    $level = $enchantmentInstance->getLevel();
                    $rate = self::PERCENT_PER_MISSING_HEALTH[$level] ?? ($level * 0.2);
                    $multiplier = ($rate * $missingHealthPercent) / 100.0;

                    if ($multiplier > 0) {
                        $event->multiplyDamage($multiplier, 'execute');
                    }
                }
            }
        }
    }
}
