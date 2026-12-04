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

namespace FrostNetwork\SkyblockCore\items\tools\fishingRod;

use customiesdevs\customies\item\component\HandEquippedComponent;
use FrostNetwork\SkyblockCore\api\FishingAPI;
use FrostNetwork\SkyblockCore\entitys\projectile\FishingHook;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\items\tools\Tools;
use pocketmine\block\Air;
use pocketmine\block\Water;
use pocketmine\entity\animation\ArmSwingAnimation;
use pocketmine\entity\Location;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\sound\ThrowSound;

class FishingRod extends Tools
{
    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::FISHING_ROD]);
        $this->addComponent(new HandEquippedComponent(true));
        $this->setCustomName('§rFishing Rod');
        $this->setItemAttribute(ItemAttributes::DAMAGE, 15);
        $this->setItemAttribute(ItemAttributes::STRENGTH, 15);
        $this->setItemAttribute(ItemAttributes::FISHINGSPEED, 5);
        $this->updateDescription();
    }

    public function getDescription(): array
    {
        return [
            '  ',
        ];
    }

    public function getItemName(): string
    {
        return $this->getVanillaName();
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems): ItemUseResult
    {
        if ($player->hasItemCooldown($this)) {
            return ItemUseResult::NONE();
        }

        $player->resetItemCooldown($this, 8);

        $location = $player->getLocation();
        $world = $player->getWorld();
        $targetPos = FishingAPI::getTargetPosition($player, rand(6, 10));

        $block = $world->getBlockAt($targetPos->getFloorX(), $targetPos->getFloorY(), $targetPos->getFloorZ());

        if (!FishingAPI::isFishing($player)) {
            if ($block instanceof Water || $block instanceof Air) {
                $hook = new FishingHook(Location::fromObject($targetPos, $world, $location->yaw, $location->pitch), $player);
                $hook->spawnToAll();
                $world->addSound($location, new ThrowSound());
            }
        } else {
            $hook = FishingAPI::getFishingHook($player);

            if (!$hook->isFlaggedForDespawn()) {
                $hook->flagForDespawn();
                FishingAPI::handleFishingDrop($player, $block);
            }
        }

        $player->broadcastAnimation(new ArmSwingAnimation($player));

        return ItemUseResult::SUCCESS();
    }
}
