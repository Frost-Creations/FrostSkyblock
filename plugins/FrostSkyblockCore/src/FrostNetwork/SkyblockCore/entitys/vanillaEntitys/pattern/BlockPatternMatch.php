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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\pattern;

use pocketmine\block\Block;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\world\World;

class BlockPatternMatch
{
    /** @var Vector3 The front top left position of the match. */
    private Vector3 $frontTopLeft;

    /** @var int The forwards direction of the match. */
    private int $forwards;

    /** @var int The up direction of the match. */
    private int $up;

    /** @var int The width of the match. */
    private int $width;

    /** @var int The height of the match. */
    private int $height;

    /** @var int The depth of the match. */
    private int $depth;

    /**
     * BlockPatternMatch constructor.
     *
     * @param Vector3 $frontTopLeft the front top left position of the match
     * @param int     $forwards     the forwards direction of the match
     * @param int     $up           the up direction of the match
     * @param int     $width        the width of the match
     * @param int     $height       the height of the match
     * @param int     $depth        the depth of the match
     */
    public function __construct(Vector3 $frontTopLeft, int $forwards, int $up, int $width, int $height, int $depth)
    {
        $this->frontTopLeft = $frontTopLeft;
        $this->forwards = $forwards;
        $this->up = $up;
        $this->width = $width;
        $this->height = $height;
        $this->depth = $depth;
    }

    /**
     * Returns a string representation of the block pattern match.
     *
     * @return string a string representation of the block pattern match
     */
    public function __toString(): string
    {
        return 'BlockPatternMatch(up='.Facing::toString($this->up).',forwards='.Facing::toString($this->forwards).',frontTopLeft='.$this->frontTopLeft.')';
    }

    /**
     * Gets the front top left position of the match.
     *
     * @return Vector3 the front top left position of the match
     */
    public function getFrontTopLeft(): Vector3
    {
        return $this->frontTopLeft;
    }

    /**
     * Gets the forwards direction of the match.
     *
     * @return int the forwards direction of the match
     */
    public function getForwards(): int
    {
        return $this->forwards;
    }

    /**
     * Gets the up direction of the match.
     *
     * @return int the up direction of the match
     */
    public function getUp(): int
    {
        return $this->up;
    }

    /**
     * Gets the width of the match.
     *
     * @return int the width of the match
     */
    public function getWidth(): int
    {
        return $this->width;
    }

    /**
     * Gets the height of the match.
     *
     * @return int the height of the match
     */
    public function getHeight(): int
    {
        return $this->height;
    }

    /**
     * Gets the depth of the match.
     *
     * @return int the depth of the match
     */
    public function getDepth(): int
    {
        return $this->depth;
    }

    /**
     * Gets the block at the specified position within the match.
     *
     * @param int $x the x-coordinate offset within the match
     * @param int $y the y-coordinate offset within the match
     * @param int $z the z-coordinate offset within the match
     *
     * @return Block the block at the specified position within the match
     */
    public function getBlock(int $x, int $y, int $z, World $world): Block
    {
        return $world->getBlock(BlockPattern::translateAndRotate($this->frontTopLeft, $this->getForwards(), $this->getUp(), $x, $y, $z));
    }
}
