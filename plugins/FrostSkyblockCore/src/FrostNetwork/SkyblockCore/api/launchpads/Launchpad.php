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

namespace FrostNetwork\SkyblockCore\api\launchpads;

use FrostNetwork\SkyblockCore\caches\Zone;
use pocketmine\math\Vector3;

class Launchpad implements \JsonSerializable
{
    public Vector3 $min;
    public Vector3 $max;
    public Vector3 $center;

    public function __construct(public string $name, public Vector3 $from, public Vector3 $to, public Vector3 $target)
    {
        $this->min = new Vector3(min($from->x, $to->x), min($from->y, $to->y), min($from->z, $to->z));
        $this->max = new Vector3(max($from->x, $to->x), max($from->y, $to->y), max($from->z, $to->z));
        $this->center = $this->min->addVector($this->max)->divide(2);
    }

    public static function fromJson(array $data): self
    {
        return new self(
            $data['name'],
            new Vector3($data['from']['x'], $data['from']['y'], $data['from']['z']),
            new Vector3($data['to']['x'], $data['to']['y'], $data['to']['z']),
            new Vector3($data['target']['x'], $data['target']['y'], $data['target']['z'])
        );
    }

    public function jsonSerialize(): mixed
    {
        return [
            'name' => $this->name,
            'from' => Zone::jsonSerializeVector($this->from),
            'to' => Zone::jsonSerializeVector($this->to),
            'target' => Zone::jsonSerializeVector($this->target),
        ];
    }

    public function isInArea(Vector3 $pos): bool
    {
        return $pos->x >= $this->min->x && $pos->x <= $this->max->x
               && $pos->y >= $this->min->y && $pos->y <= $this->max->y
               && $pos->z >= $this->min->z && $pos->z <= $this->max->z;
    }
}
