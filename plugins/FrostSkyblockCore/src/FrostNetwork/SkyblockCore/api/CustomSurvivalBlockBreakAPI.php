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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\block\Block;
use pocketmine\entity\animation\ArmSwingAnimation;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelEvent;
use pocketmine\world\particle\BlockPunchParticle;
use pocketmine\world\sound\BlockPunchSound;

final class CustomSurvivalBlockBreakAPI
{
    public const DEFAULT_FX_INTERVAL_TICKS = 5;

    private int $fxTicker = 0;
    private float $breakSpeed;
    private float $breakProgress = 0;

    public function __construct(
        private FrostPlayer $player,
        private Vector3 $blockPos,
        private Block $block,
        private int $targetedFace,
        private int $maxPlayerDistance,
        private int $fxTickInterval = self::DEFAULT_FX_INTERVAL_TICKS
    ) {
        $this->breakSpeed = $this->calculateBreakProgressPerTick();
        if ($this->breakSpeed > 0) {
            $this->player->getWorld()->broadcastPacketToViewers(
                $this->blockPos,
                LevelEventPacket::create(LevelEvent::BLOCK_START_BREAK, (int) (65535 * $this->breakSpeed), $this->blockPos)
            );
        }
    }

    public function __destruct()
    {
        if ($this->player->getWorld()->isInLoadedTerrain($this->blockPos)) {
            $this->player->getWorld()->broadcastPacketToViewers(
                $this->blockPos,
                LevelEventPacket::create(LevelEvent::BLOCK_STOP_BREAK, 0, $this->blockPos)
            );
        }
    }

    public function update(): bool
    {
        if ($this->player->getPosition()->distanceSquared($this->blockPos->add(0.5, 0.5, 0.5)) > $this->maxPlayerDistance ** 2) {
            return false;
        }

        $newBreakSpeed = $this->calculateBreakProgressPerTick();
        if (\abs($newBreakSpeed - $this->breakSpeed) > 0.0001) {
            $this->breakSpeed = $newBreakSpeed;
            $this->player->getWorld()->broadcastPacketToViewers(
                $this->blockPos,
                LevelEventPacket::create(LevelEvent::BLOCK_BREAK_SPEED, (int) (65535 * $this->breakSpeed), $this->blockPos)
            );
        }

        $this->breakProgress += $this->breakSpeed;

        if (($this->fxTicker++ % $this->fxTickInterval) === 0 && $this->breakProgress < 1) {
            $this->player->getWorld()->addParticle($this->blockPos, new BlockPunchParticle($this->block, $this->targetedFace));
            $this->player->getWorld()->addSound($this->blockPos, new BlockPunchSound($this->block));
            $this->player->broadcastAnimation(new ArmSwingAnimation($this->player), $this->player->getViewers());
        }

        return $this->breakProgress < 1;
    }

    public function getBlockPos(): Vector3
    {
        return $this->blockPos;
    }

    public function getTargetedFace(): int
    {
        return $this->targetedFace;
    }

    public function setTargetedFace(int $face): void
    {
        Facing::validate($face);
        $this->targetedFace = $face;
    }

    public function getBreakSpeed(): float
    {
        return $this->breakSpeed;
    }

    public function getBreakProgress(): float
    {
        return $this->breakProgress;
    }

    /**
     * Returns the calculated break speed as percentage progress per game tick.
     */
    private function calculateBreakProgressPerTick(): float
    {
        if (!$this->block->getBreakInfo()->isBreakable()) {
            return 0.0;
        }
        $breakTimePerTick = $this->block->getBreakInfo()->getBreakTime($this->player->getInventory()->getItemInHand()) * 20;
        if (!$this->player->isOnGround() && !$this->player->isFlying()) {
            $breakTimePerTick *= 5;
        }
        if ($this->player->isUnderwater() && !$this->player->getArmorInventory()->getHelmet()->hasEnchantment(VanillaEnchantments::AQUA_AFFINITY())) {
            $breakTimePerTick *= 5;
        }
        if ($breakTimePerTick > 0) {
            $progressPerTick = 1 / $breakTimePerTick;

            $haste = $this->player->getEffects()->get(VanillaEffects::HASTE());
            if (null !== $haste) {
                $hasteLevel = $haste->getEffectLevel();
                $progressPerTick *= (1 + 0.2 * $hasteLevel) * (1.2 ** $hasteLevel);
            }

            $miningFatigue = $this->player->getEffects()->get(VanillaEffects::MINING_FATIGUE());
            if (null !== $miningFatigue) {
                $miningFatigueLevel = $miningFatigue->getEffectLevel();
                $progressPerTick *= 0.21 ** $miningFatigueLevel;
            }

            $calc = 1 - ($this->player->getSession()->getMiningSpeed() / 550);
            $progressPerTick *= $calc; // per 20 mining speed, it goes up by 10%. So efficiency 5 gives 50% faster mining

            return $progressPerTick;
        }

        return 1;
    }
}
