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

use pocketmine\data\runtime\RuntimeDataDescriber;

class Seagrass extends Flowable {
	public const TYPE_DEFAULT = "default";
	public const TYPE_DOUBLE_BOT = "double_bot";
	public const TYPE_DOUBLE_TOP = "double_top";

	protected string $type = self::TYPE_DEFAULT;

	protected function describeBlockOnlyState(RuntimeDataDescriber $w) : void {
		// no runtime state bits needed
	}

	public function getType() : string { return $this->type; }

	public function setType(string $type) : self {
		$this->type = $type;
		return $this;
	}
}
