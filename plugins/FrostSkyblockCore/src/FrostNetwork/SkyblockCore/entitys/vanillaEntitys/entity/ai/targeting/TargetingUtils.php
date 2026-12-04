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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\targeting;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Zombie;
use pocketmine\block\MobHead;
use pocketmine\block\utils\MobHeadType;
use pocketmine\entity\Entity;
use pocketmine\entity\Living;

class TargetingUtils
{
    public static function getVisibilityPercent(Living $entity, ?Entity $target = null): float
    {
        $visibilityPercent = 1.0;
        if ($entity->isSneaking()) {
            $visibilityPercent *= 0.8;
        }
        if ($entity->isInvisible()) {
            $percent = self::getArmorCoverPercentage($entity);
            if ($percent < 0.1) {
                $percent = 0.1;
            }
            $visibilityPercent *= 0.7 * $percent;
        }
        if (null !== $target) {
            $head = $entity->getArmorInventory()->getHelmet();
            $headBlock = $head->getBlock();
            if ($headBlock instanceof MobHead) {
                $headType = $headBlock->getMobHeadType();
                if (
                    // ($target instanceof Skeleton && $headType->equals(MobHeadType::SKELETON())) ||
                    $target instanceof Zombie && $headType->equals(MobHeadType::ZOMBIE())
                ) {
                    $visibilityPercent *= 0.5;
                }
            }
        }

        return $visibilityPercent;
    }

    public static function getArmorCoverPercentage(Living $entity): float
    {
        $inventory = $entity->getArmorInventory();
        $size = $inventory->getSize();

        return ($size > 0) ? (\count($inventory->getContents()) / $size) : 0.0;
    }
}
