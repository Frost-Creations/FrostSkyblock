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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\slime;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\control\MoveControl;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Slime;

class SlimeMoveControl extends MoveControl
{
    protected float $yaw;

    protected int $jumpDelay = 0;

    protected bool $isAggresive = false;

    public function __construct(protected Slime $slime)
    {
        $this->yaw = 180 * $slime->getLocation()->getYaw() / \M_PI;

        parent::__construct($slime);
    }

    public function setDirection(float $yaw, bool $aggresive): void
    {
        $this->yaw = $yaw;
        $this->isAggresive = $aggresive;
    }

    public function setWantedMovement(float $speedModifier): void
    {
        $this->speedModifier = $speedModifier;
        $this->operation = MoveControl::OPERATION_MOVE_TO;
    }

    public function tick(): void
    {
        $location = $this->mob->getLocation();

        $this->mob->setRotation($this->rotateLerp($location->yaw, $this->yaw, 90), $location->pitch);

        if (MoveControl::OPERATION_MOVE_TO === $this->operation) {
            $this->operation = MoveControl::OPERATION_WAIT;
            if ($this->mob->isOnGround()) {
                if (--$this->jumpDelay <= 0) {
                    $this->jumpDelay = $this->slime->getJumpDelay();
                    if ($this->isAggresive) {
                        $this->jumpDelay = (int) ($this->jumpDelay / 3);
                    }

                    $this->mob->setForwardSpeed($this->speedModifier * $this->mob->getDefaultMovementSpeed());
                    $this->slime->getJumpControl()->jump();
                }
            } elseif (!$this->slime->isJumping()) {
                $this->mob->setForwardSpeed(0);
                $this->mob->setSidewaysSpeed(0);
            }
        } elseif (!$this->slime->isJumping()) {
            $this->mob->setForwardSpeed(0);
        }
    }
}
