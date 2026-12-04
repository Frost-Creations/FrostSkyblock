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

namespace FrostNetwork\SkyblockCore\caches\block;

use FrostNetwork\SkyblockCore\blocks\ITickableBlock;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Block;
use pocketmine\scheduler\TaskHandler;

class TickableBlockSchedulerCache
{
    /** @var array<string, TaskHandler> */
    private static array $cache = [];

    public static function schedule(Block $block, int $delay): void
    {
        self::$cache[self::getBlockIdentifier($block)] = Utils::executeLater(function () use ($block): void {
            $w = $block->getPosition()->world;
            if (null === $w) {
                return;
            }
            if (!$w->isLoaded()) {
                return;
            }

            if ($block instanceof ITickableBlock) {
                if ($block->getPosition()->getWorld()->getBlock($block->getPosition()) instanceof ITickableBlock) {
                    $block->onUpdate();
                }
            }
        }, $delay);
    }

    public static function cancel(Block $block): void
    {
        $id = self::getBlockIdentifier($block);

        if (isset(self::$cache[$id])) {
            self::$cache[$id]->cancel();
            unset(self::$cache[$id]);
        }
    }

    public static function contains(Block $block): bool
    {
        return isset(self::$cache[self::getBlockIdentifier($block)]);
    }

    public static function getBlockIdentifier(Block $block): string
    {
        return $block->getPosition()->getWorld()->getDisplayName().$block->getPosition()->getFloorX().$block->getPosition()->getFloorY().$block->getPosition()->getFloorZ();
    }
}
