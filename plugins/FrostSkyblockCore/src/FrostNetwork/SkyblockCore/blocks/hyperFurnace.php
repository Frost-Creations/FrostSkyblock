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

namespace FrostNetwork\SkyblockCore\blocks;

use FrostNetwork\SkyblockCore\blocks\tile\HyperFurnaceTile;
use FrostNetwork\SkyblockCore\Main;
use muqsit\invmenu\InvMenu;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\crafting\FurnaceType;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class hyperFurnace extends frostFurnace
{
    public function __construct(BlockIdentifier $idInfo, string $name, BlockTypeInfo $blockTypeInfo, private int $light)
    {
        parent::__construct($idInfo, $name, $blockTypeInfo);
    }

    public function onInteract(Item $item, int $face, Vector3 $clickVector, ?Player $player = null, array &$returnedItems = []): bool
    {
        if ($player instanceof Player) {
            $furnace = $this->position->getWorld()->getTile($this->position);
            if ($furnace instanceof HyperFurnaceTile && $furnace->canOpenWith($item->getCustomName())) {
                $menu = InvMenu::create(Main::INV_MENU_TYPE_FURNACE);
                $menu->setInventory($furnace->getInventory());
                $menu->setName($furnace->getDefaultName());
                $menu->send($player);
            }
        }

        return true;
    }

    public function onScheduledUpdate(): void
    {
        $world = $this->position->getWorld();
        $furnace = $world->getTile($this->position);
        if (($furnace instanceof HyperFurnaceTile) && $furnace->onUpdate()) {
            if (1 === mt_rand(1, 60)) {
                $world->addSound($this->position, FurnaceType::FURNACE()->getCookSound());
            }
            $world->scheduleDelayedBlockUpdate($this->position, 1); // TODO: check this
        }
    }

    public function getLightLevel(): int
    {
        return $this->light;
    }
}
