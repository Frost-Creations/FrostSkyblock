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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\control;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use IvanCraft623\Pathfinder\BlockPathType;
use IvanCraft623\Pathfinder\world\SyncBlockGetter;
use pocketmine\math\Vector3;

class MoveControl implements Control
{
    public const OPERATION_WAIT = 0;
    public const OPERATION_MOVE_TO = 1;
    public const OPERATION_STRAFE = 2;
    public const OPERATION_JUMPING = 3;

    protected Mob $mob;

    protected Vector3 $wantedPosition;

    protected float $speedModifier;

    protected float $forwardMovement;

    protected float $sidewaysMovement;

    protected int $operation = self::OPERATION_WAIT;

    public function __construct(Mob $mob)
    {
        $this->mob = $mob;
    }

    public function hasWanted(): bool
    {
        return self::OPERATION_MOVE_TO === $this->operation;
    }

    public function getSpeedModifier(): float
    {
        return $this->speedModifier;
    }

    public function setWantedPosition(Vector3 $position, float $speedModifier): void
    {
        $this->wantedPosition = $position;
        $this->speedModifier = $speedModifier;
        if (self::OPERATION_JUMPING !== $this->operation) {
            $this->operation = self::OPERATION_MOVE_TO;
        }
    }

    public function strafe(float $forwardMovement, float $sidewaysMovement): void
    {
        $this->operation = self::OPERATION_STRAFE;
        $this->forwardMovement = $forwardMovement;
        $this->sidewaysMovement = $sidewaysMovement;
        $this->speedModifier = 1 / 4;
    }

    public function tick(): void
    {
        $location = $this->mob->getLocation();
        if (self::OPERATION_STRAFE === $this->operation) {
            $speed = $this->speedModifier * $this->mob->getDefaultMovementSpeed();
            $forwardMovement = $this->forwardMovement;
            $sidewaysMovement = $this->sidewaysMovement;
            $strafe = \sqrt(($forwardMovement ** 2) + ($sidewaysMovement ** 2));
            if ($strafe < 1) {
                $strafe = 1;
            }
            $strafe = $speed / $strafe;
            $forwardMovement *= $strafe;
            $sidewaysMovement *= $strafe;

            $sin = \sin($location->yaw * (\M_PI / 180));
            $cos = \cos($location->yaw * (\M_PI / 180));

            $x = $forwardMovement * $cos - $sidewaysMovement * $sin;
            $z = $sidewaysMovement * $cos + $forwardMovement * $sin;
            if (!$this->isWalkable($x, $z)) {
                $this->forwardMovement = 1;
                $this->sidewaysMovement = 0;
            }

            $this->mob->setMovementSpeed($speed);
            $this->mob->setForwardSpeed($this->forwardMovement);
            $this->mob->setSidewaysSpeed($this->sidewaysMovement);

            $this->operation = self::OPERATION_WAIT;
        } elseif (self::OPERATION_MOVE_TO === $this->operation) {
            $this->operation = self::OPERATION_WAIT;

            $dx = $this->wantedPosition->x - $location->x;
            $dy = $this->wantedPosition->y - $location->y;
            $dz = $this->wantedPosition->z - $location->z;
            $distanceSquared = ($dx ** 2) + ($dy ** 2) + ($dz ** 2);

            if ($distanceSquared < 2.5E-7) { // 0.0005 ** 2
                $this->mob->setForwardSpeed(0);

                return;
            }

            $yaw = $this->rotateLerp($location->yaw, (\atan2($dz, $dx) * 180 / \M_PI) - 90, 90);
            $this->mob->setRotation($yaw, $location->pitch);
            $this->mob->setForwardSpeed($this->speedModifier * $this->mob->getDefaultMovementSpeed());

            if ($dy > $this->mob->getMaxUpStep() && ($dx ** 2) + ($dz ** 2) < \max(1.0, $this->mob->getSize()->getWidth())) {
                $this->mob->getJumpControl()->jump();
                $this->operation = self::OPERATION_JUMPING;

                return;
            }
        } elseif (self::OPERATION_JUMPING === $this->operation) {
            $this->mob->setForwardSpeed($this->speedModifier * $this->mob->getDefaultMovementSpeed());
            if ($this->mob->onGround) {
                $this->operation = self::OPERATION_WAIT;
            }
        } else {
            $this->mob->setForwardSpeed(0);
        }
    }

    public function getWantedPosition(): Vector3
    {
        return $this->wantedPosition;
    }

    protected function rotateLerp(float $startDegrees, float $endDegrees, float $maxRotation): float
    {
        $delta = EntityUtils::clamp(EntityUtils::wrapDegrees($endDegrees - $startDegrees), -$maxRotation, $maxRotation);

        return EntityUtils::wrapDegrees($startDegrees + $delta);
    }

    private function isWalkable(float $x, float $z): bool
    {
        $navigation = $this->mob->getNavigation();
        if (null !== $navigation) {
            $nodeEvaluator = $navigation->getNodeEvaluator();
            $location = $this->mob->getLocation();
            if (null !== $nodeEvaluator
                && !$nodeEvaluator->getBlockPathType(new SyncBlockGetter($this->mob->getWorld()), (int) \floor($location->x + $x), (int) \floor($location->y), (int) \floor($location->z + $z))->equals(BlockPathType::WALKABLE)) {
                return false;
            }
        }

        return true;
    }
}
