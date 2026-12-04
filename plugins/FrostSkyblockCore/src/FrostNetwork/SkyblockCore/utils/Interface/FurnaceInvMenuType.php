<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\utils\Interface;

use muqsit\invmenu\InvMenu;
use muqsit\invmenu\type\graphic\InvMenuGraphic;
use muqsit\invmenu\type\InvMenuType;
use muqsit\invmenu\type\util\InvMenuTypeBuilders;
use pocketmine\block\VanillaBlocks;
use pocketmine\inventory\Inventory;
use pocketmine\inventory\SimpleInventory;
use pocketmine\network\mcpe\protocol\types\inventory\WindowTypes;
use pocketmine\player\Player;

final class FurnaceInvMenuType implements InvMenuType
{
    private InvMenuType $inner;

    public function __construct()
    {
        $this->inner = InvMenuTypeBuilders::BLOCK_ACTOR_FIXED()
            ->setBlock(VanillaBlocks::FURNACE())
            ->setSize(2)
            ->setBlockActorId('Furnace')
            ->setNetworkWindowType(WindowTypes::FURNACE)
            ->build()
        ;
    }

    public function createGraphic(InvMenu $menu, Player $player): ?InvMenuGraphic
    {
        return $this->inner->createGraphic($menu, $player);
    }

    public function createInventory(): Inventory
    {
        return new SimpleInventory(3);
    }
}
