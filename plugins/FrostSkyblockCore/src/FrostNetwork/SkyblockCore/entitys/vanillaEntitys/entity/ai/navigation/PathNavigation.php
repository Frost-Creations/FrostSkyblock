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

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\Mob;
use IvanCraft623\Pathfinder\BlockPathType;
use IvanCraft623\Pathfinder\evaluator\EntityNodeEvaluator;
use IvanCraft623\Pathfinder\evaluator\WalkNodeEvaluator;
use IvanCraft623\Pathfinder\Node;
use IvanCraft623\Pathfinder\Path;
use IvanCraft623\Pathfinder\PathFinder;
use IvanCraft623\Pathfinder\world\SyncBlockGetter;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\FillableCauldron;
use pocketmine\block\Liquid;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;
use pocketmine\math\VoxelRayTrace;
use pocketmine\promise\Promise;
use pocketmine\promise\PromiseResolver;
use pocketmine\world\World;

abstract class PathNavigation
{
    public const MAX_TIME_RECOMPUTE = 20;
    public const STUCK_CHECK_INTERVAL = 100;
    public const STUCK_THRESHOLD_DISTANCE_FACTOR = 0.25;

    public const DEFAULT_MAX_VISITED_NODES_MULTIPLIER = 1.0;

    protected Mob $mob;

    protected ?Path $path = null;

    protected float $speedModifier;

    protected int $tick = 0;

    protected int $lastStuckCheck;

    protected Vector3 $lastStuckCheckPos;

    protected Vector3 $timeoutCachedNode;

    protected int $timeoutTimer;

    protected int $lastTimeoutCheck;

    protected float $timeoutLimit;

    protected float $maxDistanceToWaypoint = 0.5;

    protected bool $hasDelayedRecomputation = false;

    protected int $timeLastRecompute;

    protected EntityNodeEvaluator $nodeEvaluator;

    protected int $maxVisitedNodes;

    protected ?Vector3 $targetPosition = null;

    protected int $reachRange;

    protected float $maxVisitedNodesMultiplier = self::DEFAULT_MAX_VISITED_NODES_MULTIPLIER;

    protected PathFinder $pathfinder;

    protected bool $isStuck = false;

    protected int $pathFindingPos;

    public function __construct(Mob $mob)
    {
        $this->mob = $mob;
        $this->maxVisitedNodes = (int) \floor($this->mob->getFollowRange() * 16);
        $this->createPathFinder();
    }

    public function getWorld(): ?World
    {
        if ($this->mob->isClosed()) {
            return null;
        }
        try {
            return $this->mob->getWorld();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function resetMaxVisitedNodesMultiplier(): void
    {
        $this->maxVisitedNodesMultiplier = self::DEFAULT_MAX_VISITED_NODES_MULTIPLIER;
    }

    public function setMaxVisitedNodesMultiplier(float $value): void
    {
        $this->maxVisitedNodesMultiplier = $value;
    }

    public function getTargetPosition(): ?Vector3
    {
        return $this->targetPosition;
    }

    public function setSpeedModifier(float $speed): void
    {
        $this->speedModifier = $speed;
    }

    public function recomputePath(): void
    {
        if ($this->mob->isClosed()) {
            return;
        }

        $world = $this->getWorld();
        if ($world === null) {
            return;
        }

        if (($time = $world->getServer()->getTick()) - $this->timeLastRecompute > self::MAX_TIME_RECOMPUTE) {
            if (null !== $this->targetPosition) {
                $this->path = null;
                $this->timeLastRecompute = $time;
                $this->hasDelayedRecomputation = false;
                $this->createPathToPosition($this->targetPosition, $this->reachRange)->onCompletion(function (Path $path): void {
                    $this->path = $path;
                }, function () {});
            }
        } else {
            $this->hasDelayedRecomputation = true;
        }
    }

    /**
     * @phpstan-return Promise<Path>
     */
    public function createPathToXYZ(float $x, float $y, float $z, int $reach, ?float $maxDistanceFromStart = null): Promise
    {
        return $this->createPathToPosition(new Vector3($x, $y, $z), $reach, $maxDistanceFromStart);
    }

    /**
     * @phpstan-return Promise<Path>
     */
    public function createPathToEntity(Entity $target, int $reach, ?float $maxDistanceFromStart = null): Promise
    {
        return $this->createPathToPosition($target->getPosition(), $reach, $maxDistanceFromStart);
    }

    /**
     * @phpstan-return Promise<Path>
     */
    public function createPathToPosition(Vector3 $position, int $reach, ?float $maxDistanceFromStart = null): Promise
    {
        return $this->createPath($position, $reach, $maxDistanceFromStart);
    }

    /**
     * @phpstan-return Promise<Path>
     */
    public function createPath(Vector3 $position, int $reach, ?float $maxDistanceFromStart = null): Promise
    {
        $pathResolver = new PromiseResolver();
        $world = $this->getWorld();
        if ($world === null || $this->mob->isClosed()) {
            $pathResolver->reject();

            return $pathResolver->getPromise();
        }
        if ($this->mob->getPosition()->getY() < World::Y_MIN) {
            $pathResolver->reject();

            return $pathResolver->getPromise();
        }
        if (!$this->canUpdatePath()) {
            $pathResolver->reject();

            return $pathResolver->getPromise();
        }

        if (null !== $this->targetPosition
            && null !== $this->path
            && !$this->path->isDone()
            && $this->targetPosition->equals($position)
        ) {
            $pathResolver->resolve($this->path);

            return $pathResolver->getPromise();
        }

        $this->pathFindingPos = World::blockHash(
            (int) \floor($position->getX()),
            (int) \floor($position->getY()),
            (int) \floor($position->getZ())
        );

        $this->resetStuckTimeout();
        $this->updateNodeEvaluatorAttributes();
        PathFinder::findPathAsync(
            function (Path $path) use ($pathResolver, $reach): void {
                $target = $path->getTarget();
                if ($this->pathFindingPos === World::blockHash((int) $target->x, (int) $target->y, (int) $target->z)) {
                    $this->targetPosition = $target;
                    $this->reachRange = $reach;
                }

                // todo!
                $pathResolver->resolve($path);
            },
            $this->nodeEvaluator,
            $world,
            $this->mob->getPosition(),
            $position,
            (int) \floor($this->maxVisitedNodes * $this->maxVisitedNodesMultiplier),
            $maxDistanceFromStart ?? $this->mob->getFollowRange(),
            $reach
        );

        return $pathResolver->getPromise();
    }

    public function moveToXYZ(float $x, float $y, float $z, float $speedModifier): void
    {
        $this->createPathToXYZ($x, $y, $z, 1)->onCompletion(function (Path $path) use ($speedModifier) {
            if ($this->mob->isClosed()) {
                return;
            }
            try {
                $this->moveToPath($path, $speedModifier);
            } catch (\Throwable $e) {
                // Ignore if world was unloaded or mob closed
            }
        }, function () {});
    }

    public function moveToEntity(Entity $target, float $speedModifier): void
    {
        $this->createPathToEntity($target, 1)->onCompletion(function (Path $path) use ($speedModifier) {
            if ($this->mob->isClosed()) {
                return;
            }
            try {
                $this->moveToPath($path, $speedModifier);
            } catch (\Throwable $e) {
                // Ignore if world was unloaded or mob closed
            }
        }, function () {});
    }

    public function moveToPath(?Path $path, float $speedModifier): bool
    {
        if (null === $path) {
            $this->path = null;

            return false;
        }

        if (null === $this->path || !$path->equals($this->path)) {
            $this->path = $path;
        }

        if ($this->isDone()) {
            return false;
        }

        $this->trimPath();

        /**
         * @var Path $path
         */
        $path = $this->path;
        if ($path->getNodeCount() <= 0) {
            return false;
        }

        $this->speedModifier = $speedModifier;
        $this->lastStuckCheckPos = $this->getTempMobPosition();
        $this->lastStuckCheck = $this->tick;

        return true;
    }

    public function getPath(): ?Path
    {
        return $this->path;
    }

    public function tick(): void
    {
        ++$this->tick;

        if ($this->hasDelayedRecomputation) {
            $this->recomputePath();
        }

        if (!$this->isDone()) {
            if ($this->canUpdatePath()) {
                $this->followThePath();
            } elseif (null !== $this->path && !$this->path->isDone()) {
                $tempPos = $this->getTempMobPosition();
                $nextPos = $this->path->getNextEntityPosition($this->mob);
                if ($tempPos->y > $nextPos->y
                    && !$this->mob->isOnGround()
                    && \floor($tempPos->x) === \floor($nextPos->x)
                    && \floor($tempPos->z) === \floor($nextPos->z)
                ) {
                    $this->path->advance();
                }
            }

            if (null !== $this->path && !$this->isDone()) {
                $nextPos = $this->path->getNextEntityPosition($this->mob);
                $nextPos->y = $this->getGroundY($nextPos);
                $this->mob->getMoveControl()->setWantedPosition($nextPos, $this->speedModifier);
            }
        }
    }

    public function doStuckDetection(Vector3 $position): void
    {
        $mobSpeed = $this->mob->getMovementSpeed();
        if ($this->tick - $this->lastStuckCheck > self::STUCK_CHECK_INTERVAL) {
            $speed = $mobSpeed >= 1 ? $mobSpeed : $mobSpeed ** 2;
            if ($position->distanceSquared($this->lastStuckCheckPos) < (($speed * 100 * self::STUCK_THRESHOLD_DISTANCE_FACTOR) ** 2)) {
                $this->isStuck = true;
                $this->stop();
            } else {
                $this->isStuck = false;
            }

            $this->lastStuckCheck = $this->tick;
            $this->lastStuckCheckPos = $position;
        }

        if (null !== $this->path && !$this->path->isDone()) {
            $nextNodePos = $this->path->getNextNodePos();
            $time = $this->getWorld()->getTime();

            if ($nextNodePos->equals($this->timeoutCachedNode)) {
                $this->timeoutTimer += $time - $this->lastTimeoutCheck;
            } else {
                $this->timeoutCachedNode = $nextNodePos;
                $distanceToNextNode = $position->distance($this->timeoutCachedNode->add(0.5, 0, 0.5));
                $this->timeoutLimit = $mobSpeed > 0 ? $distanceToNextNode / $mobSpeed * 20 : 0;
            }

            if ($this->timeoutLimit > 0 && $this->timeoutTimer > $this->timeoutLimit * 3) {
                $this->timeoutPath();
            }

            $this->lastTimeoutCheck = $time;
        }
    }

    public function timeoutPath(): void
    {
        $this->resetStuckTimeout();
        $this->stop();
    }

    public function resetStuckTimeout(): void
    {
        $this->timeoutCachedNode = Vector3::zero();
        $this->timeoutTimer = 0;
        $this->timeoutLimit = 0;
        $this->isStuck = false;
    }

    public function isDone(): bool
    {
        return null === $this->path || $this->path->isDone();
    }

    public function isInProgress(): bool
    {
        return !$this->isDone();
    }

    public function stop(): void
    {
        $this->path = null;
    }

    public function isStableDestination(Vector3 $position): bool
    {
        return $this->getWorld()->getBlock($position->down())->isSolid();
    }

    public function getNodeEvaluator(): EntityNodeEvaluator
    {
        return $this->nodeEvaluator;
    }

    public function canFloat(): bool
    {
        return $this->nodeEvaluator->canFloat();
    }

    public function setCanFloat(bool $value = true): void
    {
        $this->nodeEvaluator->setCanFloat($value);
    }

    public function shouldRecomputePath(Vector3 $updatedBlock): bool
    {
        if ($this->hasDelayedRecomputation
            && null !== $this->path
            && !$this->path->isDone()
            && 0 !== $this->path->getNodeCount()
        ) {
            /** @var Node $endNode */
            $endNode = $this->path->getEndNode();
            $targetPos = $endNode->addVector($this->mob->getPosition())->divide(2);

            $updatedCenter = $updatedBlock->add(0.5, 0.5, 0.5);

            return $updatedCenter->distanceSquared($targetPos) < ($this->path->getNodeCount() - $this->path->getNextNodeIndex()) ** 2;
        }

        return false;
    }

    public function getMaxDistanceToWaypoint(): float
    {
        return $this->maxDistanceToWaypoint;
    }

    public function isStuck(): bool
    {
        return $this->isStuck;
    }

    abstract protected function createPathFinder(): void;

    protected function updateNodeEvaluatorAttributes(): void
    {
        $this->nodeEvaluator->setEntitySize($this->mob->getSize());
        $this->nodeEvaluator->setEntityBoundingBox(clone $this->mob->getBoundingBox());
        $this->nodeEvaluator->setEntityOnGround($this->mob->isOnGround());
        $this->nodeEvaluator->setMaxUpStep($this->mob->getStepHeight());
        $this->nodeEvaluator->setMaxFallDistance($this->mob->getMaxFallDistance());
    }

    protected function getGroundY(Vector3 $position): float
    {
        return BlockTypeIds::AIR === $this->getWorld()->getBlock($position->down())->getTypeId() ? $position->y : WalkNodeEvaluator::getFloorLevelAt(new SyncBlockGetter($this->getWorld()), $position);
    }

    protected function followThePath(): void
    {
        if (null === $this->path) {
            return;
        }

        $tempPos = $this->getTempMobPosition();
        $width = $this->mob->getSize()->getWidth();
        $this->maxDistanceToWaypoint = $width > 0.75 ? $width / 2 : 0.75 - $width / 2;
        $nodePos = $this->path->getNextNodePos();
        $mobPos = $this->mob->getPosition();

        $dx = \abs($mobPos->getX() - ($nodePos->getX() + 0.5));
        $dy = \abs($mobPos->getY() - $nodePos->getY());
        $dz = \abs($mobPos->getZ() - ($nodePos->getZ() + 0.5));

        if (($dx < $this->maxDistanceToWaypoint && $dz < $this->maxDistanceToWaypoint && $dy < 1)
            || ($this->canCutCorner($this->path->getNextNode()->type) && $this->shouldTargetNextNodeInDirection($tempPos))
        ) {
            $this->path->advance();
        }

        $this->doStuckDetection($tempPos);
    }

    abstract protected function getTempMobPosition(): Vector3;

    abstract protected function canUpdatePath(): bool;

    protected function isInLiquid(): bool
    {
        foreach ($this->getWorld()->getCollisionBlocks($this->mob->getBoundingBox()) as $block) {
            if ($block instanceof Liquid) {
                // TODO: waterlogging check and do not trigger with powder snow
                return true;
            }
        }

        return false;
    }

    protected function trimPath(): void
    {
        if (null !== $this->path) {
            $world = $this->getWorld();
            for ($i = 0; $i < $this->path->getNodeCount(); ++$i) {
                $node = $this->path->getNode($i);
                if ($world->getBlock($node->asVector3()) instanceof FillableCauldron) {
                    $this->path->replaceNode($i, $node->cloneAndMove($node->x(), $node->y() + 1, $node->z()));

                    $nextNode = $i + 1 < $this->path->getNodeCount() ? $this->path->getNode($i + 1) : null;
                    if (null !== $nextNode && $node->y >= $nextNode->y) {
                        $this->path->replaceNode($i + 1, $node->cloneAndMove($nextNode->x(), $node->y() + 1, $nextNode->z()));
                    }
                }
            }
        }
    }

    protected function canMoveDirectly(Vector3 $from, Vector3 $to): bool
    {
        return false;
    }

    protected function canCutCorner(BlockPathType $pathType): bool
    {
        return BlockPathType::DANGER_FIRE !== $pathType
            && BlockPathType::DANGER_OTHER !== $pathType
            && BlockPathType::WALKABLE_DOOR !== $pathType;
    }

    protected static function isClearForMovementBetween(Mob $mob, Vector3 $from, Vector3 $to, bool $detectLiquids): bool
    {
        $to = $to->add(0, $mob->getSize()->getHeight() / 2, 0);

        foreach (VoxelRayTrace::betweenPoints($from, $to) as $pos) {
            $block = $mob->getWorld()->getBlockAt((int) $pos->x, (int) $pos->y, (int) $pos->z);

            if ($block instanceof Liquid && !$detectLiquids) {
                continue;
            }

            if (null !== $block->calculateIntercept($from, $to)) {
                return false;
            }
        }

        return true;
    }

    private function shouldTargetNextNodeInDirection(Vector3 $direction): bool
    {
        if (null === $this->path) {
            return false;
        }

        if ($this->path->getNextNodeIndex() + 1 >= $this->path->getNodeCount()) {
            return false;
        }

        $nodePos = $this->path->getNextNodePos()->add(0.5, 0, 0.5);

        if ($direction->distanceSquared($nodePos) > 4) {
            return false;
        }
        if ($this->canMoveDirectly($direction, $this->path->getNextEntityPosition($this->mob))) {
            return true;
        }

        $nextNodePos = $this->path->getNodePos($this->path->getNextNodeIndex() + 1)->add(0.5, 0, 0.5);

        $currentNodeToDirection = $nodePos->subtractVector($direction);
        $nextNodeToDirection = $nextNodePos->subtractVector($direction);

        $currentNodeToDirectionLengthSqr = $currentNodeToDirection->lengthSquared();

        if ($nextNodeToDirection->lengthSquared() > $currentNodeToDirectionLengthSqr
            && $currentNodeToDirectionLengthSqr > 0.5
        ) {
            return false;
        }

        return $nextNodeToDirection->normalize()->dot($currentNodeToDirection->normalize()) < 0;
    }
}
