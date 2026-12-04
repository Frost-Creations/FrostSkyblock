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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\AgeableMob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\BreedGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FollowParentGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\LookAtEntityGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\PanicGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\TemptGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\WaterAvoidingRandomStrollGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\CowMilkSound;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\utils\ItemSet;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\item\Bucket;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\player\Player;

class Cow extends Animal
{
    public static function getNetworkTypeId(): string
    {
        return EntityIds::COW;
    }

    public function getName(): string
    {
        return 'Cow';
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.25;
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        $item = $player->getInventory()->getItemInHand();
        if (!$this->isBaby() && $item instanceof Bucket) {
            EntityUtils::transformItemInHand($player, VanillaItems::MILK_BUCKET());
            $this->broadcastSound(new CowMilkSound());

            return true;
        }

        return parent::onInteract($player, $clickPos);
    }

    public function getBreedOffspring(AgeableMob $partner): Cow
    {
        return new Cow($this->getLocation());
    }

    public function getDrops(): array
    {
        $drops = [];
        if (!$this->isBaby()) {
            $drops = [
                VanillaItems::LEATHER()->setCount(\mt_rand(0, 2)),
                ($this->shouldDropCookedItems() ? VanillaItems::STEAK() : VanillaItems::RAW_BEEF())->setCount(\mt_rand(1, 3)),
            ];
        }

        return $drops;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.3, 0.9, 1.3);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(0, new FloatGoal($this));
        $this->goalSelector->addGoal(1, new PanicGoal($this, 1.25));
        $this->goalSelector->addGoal(2, new BreedGoal($this, 1));
        $this->goalSelector->addGoal(3, new TemptGoal($this, 1.25, (new ItemSet())->add(VanillaItems::WHEAT()), false));
        $this->goalSelector->addGoal(4, new FollowParentGoal($this, 1.1));
        $this->goalSelector->addGoal(5, new WaterAvoidingRandomStrollGoal($this, 0.8));
        $this->goalSelector->addGoal(6, new LookAtEntityGoal($this, Player::class, 6));
        $this->goalSelector->addGoal(7, new RandomLookAroundGoal($this));
    }

    protected function initProperties(): void
    {
        parent::initProperties();
    }
}
