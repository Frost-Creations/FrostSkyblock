<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 *
 *
 */

declare(strict_types=1);

namespace pocketmine\block;

use pocketmine\block\utils\SupportType;
use pocketmine\data\runtime\RuntimeDataDescriber;
use pocketmine\item\Item;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\world\BlockTransaction;
use pocketmine\world\World;
use function array_search;

class PointedDripstone extends Transparent {
	public const THICKNESS_TIP = "tip";
	public const THICKNESS_FRUSTUM = "frustum";
	public const THICKNESS_MIDDLE = "middle";
	public const THICKNESS_BASE = "base";
	public const THICKNESS_MERGE = "merge";

	protected bool $hanging = false;
	protected string $thickness = self::THICKNESS_TIP;

	protected function describeBlockOnlyState(RuntimeDataDescriber $w) : void {
		$w->bool($this->hanging);
		$thicknessMap = [
			self::THICKNESS_TIP => 0,
			self::THICKNESS_FRUSTUM => 1,
			self::THICKNESS_MIDDLE => 2,
			self::THICKNESS_BASE => 3,
			self::THICKNESS_MERGE => 4,
		];
		$id = $thicknessMap[$this->thickness] ?? 0;
		$w->boundedIntAuto(0, 4, $id);
		$this->thickness = array_search($id, $thicknessMap, true) ?: self::THICKNESS_TIP;
	}

	public function isHanging() : bool { return $this->hanging; }

	public function setHanging(bool $hanging) : self {
		$this->hanging = $hanging;
		return $this;
	}

	public function getThickness() : string { return $this->thickness; }

	public function setThickness(string $thickness) : self {
		$this->thickness = $thickness;
		return $this;
	}

	public function place(BlockTransaction $tx, Item $item, Block $blockReplace, Block $blockClicked, int $face, Vector3 $clickVector, ?Player $player = null) : bool {
		if($face !== Facing::UP && $face !== Facing::DOWN){
			return false;
		}
		$this->hanging = ($face === Facing::DOWN);
		if(!$this->canSurviveAt($this->position->getWorld(), $this->position, $this->hanging)){
			return false;
		}
		$this->thickness = $this->calculateThickness($this->position->getWorld(), $this->position, $this->hanging);
		return parent::place($tx, $item, $blockReplace, $blockClicked, $face, $clickVector, $player);
	}

	public function onNearbyBlockChange() : void {
		$world = $this->position->getWorld();
		if(!$this->canSurviveAt($world, $this->position, $this->hanging)){
			$world->useBreakOn($this->position);
			return;
		}
		$newThickness = $this->calculateThickness($world, $this->position, $this->hanging);
		if($newThickness !== $this->thickness){
			$this->thickness = $newThickness;
			$world->setBlock($this->position, $this);
		}
	}

	private function canSurviveAt(World $world, Vector3 $pos, bool $hanging) : bool {
		$supportSide = $hanging ? Facing::UP : Facing::DOWN;
		$supportBlock = $world->getBlock($pos->getSide($supportSide));
		if($supportBlock instanceof PointedDripstone && $supportBlock->isHanging() === $hanging){
			return true;
		}
		return $supportBlock->getSupportType($hanging ? Facing::DOWN : Facing::UP)->hasCenterSupport();
	}

	private function calculateThickness(World $world, Vector3 $pos, bool $hanging) : string {
		$tipDir = $hanging ? Facing::DOWN : Facing::UP;
		$baseDir = $hanging ? Facing::UP : Facing::DOWN;

		$next = $world->getBlock($pos->getSide($tipDir));
		if($next instanceof PointedDripstone && $next->isHanging() !== $hanging){
			return self::THICKNESS_MERGE;
		}
		if(!($next instanceof PointedDripstone) || $next->isHanging() !== $hanging){
			return self::THICKNESS_TIP;
		}

		$next2 = $world->getBlock($pos->getSide($tipDir, 2));
		if(!($next2 instanceof PointedDripstone) || $next2->isHanging() !== $hanging){
			return self::THICKNESS_FRUSTUM;
		}

		$prev = $world->getBlock($pos->getSide($baseDir));
		if(!($prev instanceof PointedDripstone) || $prev->isHanging() !== $hanging){
			return self::THICKNESS_BASE;
		}

		return self::THICKNESS_MIDDLE;
	}

	public function getSupportType(int $facing) : SupportType {
		return SupportType::NONE;
	}

	protected function recalculateCollisionBoxes() : array {
		$inset = match($this->thickness){
			self::THICKNESS_TIP, self::THICKNESS_MERGE => 0.375,
			self::THICKNESS_FRUSTUM => 0.3125,
			self::THICKNESS_MIDDLE => 0.25,
			default => 0.1875,
		};
		return [AxisAlignedBB::one()->contract($inset, 0, $inset)];
	}
}
