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

namespace FrostNetwork\SkyblockCore\items;

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;

trait ItemAttribute
{
    public function getItemAttributeValue(string $attribute): float
    {
        $namedTag = $this->getNamedTag();
        $tagAttributes = $namedTag->getCompoundTag('tag_attributes');

        if (!$tagAttributes instanceof CompoundTag) {
            return 0.0;
        }

        $tag = $tagAttributes->getTag($attribute);
        if (!$tag instanceof FloatTag) {
            return 0.0;
        }

        return $tag->getValue();
    }

    public function setItemAttribute($instance, $value): self
    {
        $tag = $this->getNamedTag()->getCompoundTag('tag_attributes') ?? new CompoundTag();
        $tag->setFloat($instance, $value);

        $this->getNamedTag()->setTag('tag_attributes', $tag);

        return $this;
    }

    public function getAllItemAttributes(): array
    {
        $tag = $this->getNamedTag()->getCompoundTag('tag_attributes');
        if (null === $tag) {
            return [];
        }

        $attributes = [];
        foreach ($tag->getValue() as $key => $nbtTag) {
            if ($nbtTag instanceof FloatTag) {
                $attributes[$key] = $nbtTag->getValue();
            }
        }

        return $attributes;
    }
}
