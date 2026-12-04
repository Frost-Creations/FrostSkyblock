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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\navigation;

use IvanCraft623\Pathfinder\Path;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\promise\Promise;

class WallClimberNavigation extends GroundPathNavigation
{
    private ?Vector3 $pathToPosition = null;

    /**
     * @phpstan-return Promise<Path>
     */
    public function createPathToPosition(Vector3 $position, int $reach, ?float $maxDistanceFromStart = null): Promise
    {
        $this->pathToPosition = $position->floor();
        $this->speedModifier = 1;

        return parent::createPathToPosition($position, $reach, $maxDistanceFromStart);
    }

    public function moveToEntity(Entity $target, float $speedModifier): void
    {
        $this->createPathToEntity($target, 0)->onCompletion(function (Path $path) use ($speedModifier): void {
            $this->moveToPath($path, $speedModifier);
        }, function () {});

        $this->pathToPosition = $target->getPosition()->floor();
        $this->speedModifier = $speedModifier;
    }

    public function tick(): void
    {
        if (!$this->isDone()) {
            parent::tick();

            return;
        }

        if (null === $this->pathToPosition) {
            return;
        }

        $mobPosition = $this->mob->getLocation();
        $mobWidthSqr = $this->mob->getSize()->getWidth() ** 2;
        $targetPosition = $this->pathToPosition->add(0.5, 0.5, 0.5);
        if (!($targetPosition->distanceSquared($mobPosition) < $mobWidthSqr) && (
            !($mobPosition->y > $this->pathToPosition->y)
                || !($targetPosition->withComponents(null, $mobPosition->y, null)->distanceSquared($mobPosition) < $mobWidthSqr)
        )
        ) {
            $this->mob->getMoveControl()->setWantedPosition($this->pathToPosition, $this->speedModifier);
        } else {
            $this->pathToPosition = null;
        }
    }
}
