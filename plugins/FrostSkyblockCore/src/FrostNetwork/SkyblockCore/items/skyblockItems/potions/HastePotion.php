<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\items\skyblockItems\potions;

use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\data\bedrock\EnchantmentIdMap;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\entity\Living;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\ConsumableItem;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\Potion;
use pocketmine\item\VanillaItems;
use pocketmine\world\sound\BottleEmptySound;

class HastePotion extends Potion implements ItemComponents, ConsumableItem
{
    use ItemComponentsTrait;

    public function __construct(ItemIdentifier $identifier, string $name = 'Haste Potion', string $icon = 'haste_potion')
    {
        parent::__construct($identifier, $name);
        $this->initComponent($icon);
        $this->getNamedTag()->setInt('haste_tier', 1);
        $this->getNamedTag()->setInt('haste_duration', 180);
        $this->addEnchantment(new EnchantmentInstance(EnchantmentIdMap::getInstance()->fromId(Main::FAKE_ENCH_ID)));
        $this->updateDescription();
    }

    public function setTier(int $tier): self
    {
        $this->getNamedTag()->setInt('haste_tier', max(1, $tier));
        $this->updateDescription();

        return $this;
    }

    public function getTier(): int
    {
        return max(1, $this->getNamedTag()->getInt('haste_tier', 1));
    }

    public function setDuration(int $seconds): self
    {
        $this->getNamedTag()->setInt('haste_duration', max(1, $seconds));
        $this->updateDescription();

        return $this;
    }

    public function getDuration(): int
    {
        return max(1, $this->getNamedTag()->getInt('haste_duration', 180));
    }

    public function updateDescription(): void
    {
        $tier = $this->getTier();
        $durationSeconds = $this->getDuration();
        $romanTier = Utils::roman($tier);
        $formattedDuration = Utils::formatTime($durationSeconds);

        $this->setCustomName('§r' . ($tier >= 4 ? '§a' : '§f') . "Haste {$romanTier} Potion");

        $miningSpeedBonus = 50 * $tier;
        $rarityLabel = $tier >= 4 ? '§r' : '§r';

        $lore = [
            '§r§7Temporarily grants a Mining Speed bonus.',
            '',
            '§r§7Effect:',
            "§r§9Haste {$romanTier} §7({$formattedDuration})",
            "§r§7Grants §a+{$miningSpeedBonus} Mining Speed§7.",
            '',
            $rarityLabel,
        ];

        $this->setLore($lore);
    }

    public function onConsume(Living $consumer): void
    {
        $consumer->broadcastSound(new BottleEmptySound());

        $tier = $this->getTier();
        $durationTicks = $this->getDuration() * 20;

        $consumer->getEffects()->add(new EffectInstance(
            VanillaEffects::HASTE(),
            $durationTicks,
            $tier - 1,
            true,
            true
        ));

        if ($consumer instanceof FrostPlayer) {
            $romanTier = Utils::roman($tier);
            $miningSpeed = 50 * $tier;
            $consumer->sendMessage("§a§lPOTION! §r§7You received §eHaste {$romanTier} §7(+{$miningSpeed} Mining Speed) for " . Utils::formatTime($this->getDuration()) . ".");
        }
    }

    public function getResidue(): Item
    {
        return VanillaItems::AIR();
    }

    public static function create(int $tier = 1, int $durationSeconds = 180): self
    {
        /** @var self $item */
        $item = API::getItem('frost:haste_potion');
        if ($item instanceof self) {
            $item->setTier($tier);
            $item->setDuration($durationSeconds);
            return $item;
        }

        $potion = new self(new ItemIdentifier(373, 0));
        $potion->setTier($tier);
        $potion->setDuration($durationSeconds);
        return $potion;
    }
}
