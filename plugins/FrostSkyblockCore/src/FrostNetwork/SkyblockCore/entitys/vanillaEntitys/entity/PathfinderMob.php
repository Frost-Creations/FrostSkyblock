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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity;

use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\player\ChunkSelector;
use pocketmine\world\ChunkListener;
use pocketmine\world\format\Chunk;
use pocketmine\world\World;

abstract class PathfinderMob extends Mob implements ChunkListener
{
    protected ChunkSelector $chunkSelector;

    /**
     * @var bool[] chunkHash => isUsed
     *
     * @phpstan-var array<int, true>
     */
    protected array $usedChunks = [];

    protected int $viewDistance;

    protected int $viewAreaCenterPoint = -1; // ChunkPosHash

    /**
     * Returns whether the mob is using the chunk with the given coordinates, irrespective of whether the chunk has
     * been sent yet.
     */
    public function isUsingChunk(int $chunkX, int $chunkZ): bool
    {
        return $this->usedChunks[World::chunkHash($chunkX, $chunkZ)] ?? false;
    }

    /**
     * @return bool[] chunkHash => isUsing
     *
     * @phpstan-return array<int, true>
     */
    public function getUsedChunks(): array
    {
        return $this->usedChunks;
    }

    public function getViewDistance(): int
    {
        return $this->viewDistance;
    }

    public function isPathFinding(): bool
    {
        return !$this->navigation->isDone();
    }

    public function onChunkChanged(int $chunkX, int $chunkZ, Chunk $chunk): void {}

    public function onChunkLoaded(int $chunkX, int $chunkZ, Chunk $chunk): void {}

    public function onChunkUnloaded(int $chunkX, int $chunkZ, Chunk $chunk): void {}

    public function onChunkPopulated(int $chunkX, int $chunkZ, Chunk $chunk): void {}

    public function onBlockChanged(Vector3 $position): void
    {
        // It would be great to be able to compare block collisions to save execution time but
        // with the current pocketmine implementation there is no an easy way to know which block was before
        if ($this->navigation->shouldRecomputePath($position)) {
            $this->navigation->recomputePath();
        }
    }

    public function getWalkTargetValue(Vector3 $position): float
    {
        return 0;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->chunkSelector = new ChunkSelector();
        $this->viewDistance = $this->getFollowRange() >> Chunk::COORD_BIT_SIZE;
    }

    protected function orderChunks(): void
    {
        if (!$this->isFlaggedForDespawn()) {
            return;
        }

        $chunkX = $this->location->getFloorX() >> Chunk::COORD_BIT_SIZE;
        $chunkZ = $this->location->getFloorZ() >> Chunk::COORD_BIT_SIZE;

        $unloadChunks = $this->usedChunks;

        foreach ($this->chunkSelector->selectChunks(
            $this->viewDistance,
            $chunkX,
            $chunkZ
        ) as $hash) {
            if (!isset($this->usedChunks[$hash])) {
                $X = $Z = 0;
                World::getXZ($hash, $X, $Z);
                $this->getWorld()->registerChunkListener($this, $X, $Z);
                $this->usedChunks[$hash] = true;
            }
            unset($unloadChunks[$hash]);
        }

        foreach ($unloadChunks as $index => $bool) {
            $X = $Z = 0;
            World::getXZ($index, $X, $Z);
            $this->getWorld()->unregisterChunkListener($this, $X, $Z);
        }

        $this->viewAreaCenterPoint = World::chunkHash($chunkX, $chunkZ);
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        $currentChunk = World::chunkHash($this->location->getFloorX() >> Chunk::COORD_BIT_SIZE, $this->location->getFloorZ() >> Chunk::COORD_BIT_SIZE);
        $currentViewDistance = $this->getFollowRange() >> Chunk::COORD_BIT_SIZE;

        if (-1 === $this->viewAreaCenterPoint
            || $currentChunk !== $this->viewAreaCenterPoint
            || $currentViewDistance !== $this->viewDistance
        ) {
            $this->orderChunks();
            $this->viewDistance = $currentViewDistance;

            $hasUpdate = true;
        }

        return $hasUpdate;
    }

    protected function onDispose(): void
    {
        if ($this->location->isValid()) {
            $world = $this->getWorld();
            foreach ($this->usedChunks as $index => $status) {
                World::getXZ($index, $X, $Z);
                $world->unregisterChunkListener($this, $X, $Z);
            }
        }

        parent::onDispose();
    }
}
