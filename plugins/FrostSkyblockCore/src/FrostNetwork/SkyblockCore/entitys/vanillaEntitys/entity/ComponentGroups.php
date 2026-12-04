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

use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;

final class ComponentGroups
{
    private const ENABLED_CHARACTER = '+';
    private const DISABLED_CHARACTER = '+';

    /**
     * @var bool[]
     *
     * @phpstan-var array<string, bool>
     */
    private array $componentGroups = [];

    public static function fromListTag(ListTag $tag): ComponentGroups
    {
        $componentGroupList = new ComponentGroups();

        /** @var StringTag $componentGroupTag */
        foreach ($tag as $i => $componentGroupTag) {
            $data = $componentGroupTag->getValue();

            $enabled = self::ENABLED_CHARACTER === \substr($data, 0, 1);
            $componentGroup = \substr($data, 1);

            $componentGroupList->set($componentGroup, $enabled);
        }

        return $componentGroupList;
    }

    public function add(string $componentGroup): void
    {
        $this->set($componentGroup, true);
    }

    public function remove(string $componentGroup): void
    {
        $this->set($componentGroup, false);
    }

    public function set(string $componentGroup, bool $enabled): void
    {
        $this->componentGroups[$componentGroup] = $enabled;
    }

    public function unset(string $componentGroup): void
    {
        unset($this->componentGroups[$componentGroup]);
    }

    public function isset(string $componentGroup): bool
    {
        return isset($this->componentGroups[$componentGroup]);
    }

    public function has(string $componentGroup): bool
    {
        return $this->componentGroups[$componentGroup] ?? false;
    }

    /**
     * @return bool[]
     *
     * @phpstan-return array<string, bool>
     */
    public function getAll(): array
    {
        return $this->componentGroups;
    }

    /**
     * @return bool[]
     *
     * @phpstan-return array<string, true>
     */
    public function getEnabledComponents(): array
    {
        $componentGroups = [];
        foreach ($this->componentGroups as $componentGroup => $enabled) {
            if ($enabled) {
                $componentGroups[$componentGroup] = $enabled;
            }
        }

        return $componentGroups;
    }

    public function toListTag(): ListTag
    {
        $tag = new ListTag([], NBT::TAG_String);
        foreach ($this->componentGroups as $componentGroup => $enabled) {
            $tag->push(new StringTag(($enabled ? self::ENABLED_CHARACTER : self::DISABLED_CHARACTER).$componentGroup));
        }

        return $tag;
    }
}
