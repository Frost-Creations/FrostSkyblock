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

namespace FrostNetwork\SkyblockCore\caches;

use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;

class Zone implements \JsonSerializable
{
    public AxisAlignedBB $bb;

    public function __construct(
        public string $name,
        public string $world,
        public Vector3 $pos1,
        public Vector3 $pos2
    ) {
        $minY = min($this->pos1->getY(), $this->pos2->getY()) - 30;
        $maxY = max($this->pos1->getY(), $this->pos2->getY()) + 50;

        $this->bb = new AxisAlignedBB(
            min($this->pos1->getX(), $this->pos2->getX()),
            $minY,
            min($this->pos1->getZ(), $this->pos2->getZ()),
            max($this->pos1->getX(), $this->pos2->getX()),
            $maxY,
            max($this->pos1->getZ(), $this->pos2->getZ()),
        );
    }

    public static function fromJson(array $data): Zone
    {
        return new Zone(
            $data['name'],
            $data['world'],
            new Vector3($data['pos1']['x'], $data['pos1']['y'], $data['pos1']['z']),
            new Vector3($data['pos2']['x'], $data['pos2']['y'], $data['pos2']['z']),
        );
    }

    public function jsonSerialize(): mixed
    {
        return [
            'name' => $this->name,
            'world' => $this->world,
            'pos1' => self::jsonSerializeVector($this->pos1),
            'pos2' => self::jsonSerializeVector($this->pos2),
        ];
    }

    public static function jsonSerializeVector(Vector3 $vector3): array
    {
        return ['x' => $vector3->getFloorX(), 'y' => $vector3->getFloorY(), 'z' => $vector3->getFloorZ()];
    }
}
