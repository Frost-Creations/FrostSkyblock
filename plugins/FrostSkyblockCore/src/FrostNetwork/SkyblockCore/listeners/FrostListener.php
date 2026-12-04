<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\listeners;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\SpongeAPI;
use pocketmine\block\Fire;
use pocketmine\block\Lava;
use pocketmine\block\Sponge;
use pocketmine\block\Water;
use pocketmine\event\block\BlockBurnEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\block\BlockSpreadEvent;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\InventoryContentPacket;
use pocketmine\network\mcpe\protocol\InventorySlotPacket;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\world\sound\FireExtinguishSound;

class FrostListener implements Listener
{
    public function onDataPacketSend(DataPacketSendEvent $event): void
    {
        foreach ($event->getPackets() as $packet) {
            if ($packet instanceof InventorySlotPacket) {
                $packet->item = new ItemStackWrapper(
                    $packet->item->getStackId(),
                    API::displayReirty($packet->item->getItemStack())
                );
            }

            if ($packet instanceof InventoryContentPacket) {
                foreach ($packet->items as $i => $item) {
                    $packet->items[$i] = new ItemStackWrapper(
                        $item->getStackId(),
                        API::displayReirty($item->getItemStack())
                    );
                }
            }
        }
    }

    public function onBlockSpread(BlockSpreadEvent $event): void
    {
        $newState = $event->getNewState();

        if ($event->getSource() instanceof Water) {
            SpongeAPI::findAndAbsorbWaterNearby($event->getSource());
        }

        if ($newState instanceof Fire || $newState instanceof Lava) {
            foreach (SpongeAPI::getNearBlocks($newState, 6) as $near) {
                if ($near instanceof Sponge) {
                    SpongeAPI::drySponge($near);
                    $event->cancel();

                    return;
                }
            }
        }
    }

    public function onBlockPlace(BlockPlaceEvent $event): void
    {
        foreach ($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]) {
            $world = $block->getPosition()->getWorld();

            if ($block instanceof Fire || $block instanceof Lava) {
                foreach (SpongeAPI::getNearBlocks($block, 6) as $near) {
                    if ($near instanceof Sponge) {
                        SpongeAPI::drySponge($near);
                        $event->cancel();
                        $world->addSound($block->getPosition(), new FireExtinguishSound());

                        return;
                    }
                }
            }

            $item = $event->getItem();
            $player = $event->getPlayer();
            $sponge = null;

            foreach ($event->getTransaction()->getBlocks() as [, , , $b]) {
                if ($b instanceof Sponge) {
                    $sponge = $b;

                    break;
                }
            }

            if (null === $sponge || $item->getTypeId() !== $sponge->asItem()->getTypeId()) {
                return;
            }

            if (!$sponge->isWet()) {
                SpongeAPI::absorbWater($sponge, $x, $y, $z);
                SpongeAPI::absorbFire($sponge);
            }

            $item->pop();
            if ($player->hasFiniteResources()) {
                $player->getInventory()->setItemInHand($item);
            }
        }
    }

    public function onBlockBurn(BlockBurnEvent $event): void
    {
        foreach (SpongeAPI::getNearBlocks($event->getBlock(), 6) as $near) {
            if ($near instanceof Sponge) {
                SpongeAPI::drySponge($near);

                return;
            }
        }
    }
}
