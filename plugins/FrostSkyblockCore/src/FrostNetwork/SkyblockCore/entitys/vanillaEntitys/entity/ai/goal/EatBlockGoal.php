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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animal\Animal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\animation\EatBlockAnimation;
use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\world\particle\BlockBreakParticle;

class EatBlockGoal extends Goal
{
    public const EAT_ANIMATION_TICKS = 40;

    /** @var array<int, Block> */
    private static array $eatableBlocks;

    /** @var array<int, Block> */
    private static array $eatableBlockReplacers;

    private int $eatAnimationTick = 0;

    public function __construct(
        protected Animal $entity
    ) {
        $this->setFlags(Goal::FLAG_MOVE, Goal::FLAG_LOOK, Goal::FLAG_JUMP);
    }

    public static function addEatableBlock(Block $block, Block $replacer): void
    {
        $id = $block->getStateId();
        self::$eatableBlocks[$id] = $block;
        self::$eatableBlockReplacers[$id] = $replacer;
    }

    public static function isEatable(Block $block): bool
    {
        self::initEatableBlocks();

        return isset(self::$eatableBlocks[$block->getStateId()]);
    }

    public static function getEatableReplacer(Block $block): Block
    {
        self::initEatableBlocks();

        if (!self::isEatable($block)) {
            throw new \InvalidArgumentException('Block provided is not eatable');
        }

        return clone self::$eatableBlockReplacers[$block->getStateId()];
    }

    public function canUse(): bool
    {
        if (0 !== $this->entity->getRandom()->nextBoundedInt($this->entity->isBaby() ? 50 : 1000)) {
            return false;
        }

        return null !== $this->findEatableBlock();
    }

    public function start(): void
    {
        $this->eatAnimationTick = $this->adjustedTickDelay(self::EAT_ANIMATION_TICKS);
        $this->entity->getNavigation()->stop();

        $this->entity->broadcastAnimation(new EatBlockAnimation($this->entity));
    }

    public function stop(): void
    {
        $this->eatAnimationTick = 0;
    }

    public function canContinueToUse(): bool
    {
        return $this->eatAnimationTick > 0;
    }

    public function getEatAnimationTick(): int
    {
        return $this->eatAnimationTick;
    }

    public function tick(): void
    {
        $this->eatAnimationTick = \max($this->eatAnimationTick - 1, 0);
        if ($this->eatAnimationTick === $this->adjustedTickDelay(4)) {
            $block = $this->findEatableBlock();
            if (null !== $block) {
                $world = $this->entity->getWorld();
                $world->addParticle($this->entity->getPosition()->floor()->add(0.5, 0.5, 0.5), new BlockBreakParticle($block));

                $world->setBlock($block->getPosition(), self::getEatableReplacer($block));

                $this->entity->onEat();
            }
        }
    }

    public function findEatableBlock(): ?Block
    {
        $world = $this->entity->getWorld();
        $pos = $this->entity->getPosition();
        foreach ([$pos, $pos->down()] as $position) {
            $block = $world->getBlock($position);
            if (self::isEatable($block)) {
                return $block;
            }
        }

        return null;
    }

    private static function initEatableBlocks(): void
    {
        if (!isset(self::$eatableBlocks)) {
            self::addEatableBlock(VanillaBlocks::GRASS(), VanillaBlocks::DIRT());
            self::addEatableBlock(VanillaBlocks::TALL_GRASS(), VanillaBlocks::AIR());
            self::addEatableBlock(VanillaBlocks::FERN(), VanillaBlocks::AIR());
        }
    }
}
