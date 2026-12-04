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

namespace FrostNetwork\SkyblockCore\entitys\projectile;

use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\world\particle\FlameParticle;
use pocketmine\world\sound\BlockPlaceSound;

class StonePlatformProjectile extends Throwable
{
    private Vector3 $initialPosition;

    public function __construct(Location $location, ?Entity $shootingEntity, ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $shootingEntity, $nbt);
        $this->initialPosition = $location->asVector3();
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::EGG;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(0.25, 0.25);
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        $currentPos = $this->getPosition();
        $distance = $this->initialPosition->distance($currentPos);

        if ($distance >= 10.0) {
            $this->createPlatform($currentPos);
            $this->flagForDespawn();
            $hasUpdate = true;
        }

        return $hasUpdate;
    }

    private function createPlatform(Vector3 $position): void
    {
        $world = $this->getWorld();
        $x = (int) $position->getX();
        $y = (int) $position->getY() - 1;
        $z = (int) $position->getZ();

        $stone = VanillaBlocks::STONE_BRICKS();

        for ($dx = -4; $dx <= 4; ++$dx) {
            for ($dz = -4; $dz <= 4; ++$dz) {
                $world->setBlock(new Vector3($x + $dx, $y, $z + $dz), $stone, false);
                $world->addParticle(new Vector3($x + $dx, $y, $z + $dz), new FlameParticle());
                $world->addSound(new Vector3($x + $dx, $y, $z + $dz), new BlockPlaceSound($stone));
            }
        }
    }
}
