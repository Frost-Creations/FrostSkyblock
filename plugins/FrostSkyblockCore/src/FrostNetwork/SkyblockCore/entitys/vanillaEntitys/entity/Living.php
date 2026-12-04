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

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\Brain;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\inventory\MobInventory;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\VanillaEntity;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaTools;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\block\Block;
use pocketmine\block\Liquid;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\entity\Entity;
use pocketmine\entity\Living as PMLiving;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\inventory\CallbackInventoryListener;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\math\Vector3;
use pocketmine\math\VoxelRayTrace;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\network\mcpe\protocol\MobEquipmentPacket;
use pocketmine\network\mcpe\protocol\types\inventory\ContainerIds;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStackWrapper;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\Random;
use pocketmine\world\Position;

abstract class Living extends PMLiving
{
    // TODO!

    private const TAG_COMPONENT_GROUPS = 'definitions'; // TAG_List

    protected Random $random;

    protected ComponentGroups $componentGroups;

    protected float $stepHeight = 0.6;

    protected float $jumpVelocity = 0.475;

    protected int $noActionTime = 0; // TODO: logic

    protected int $playerCooldown = 0;

    protected MobInventory $inventory;

    protected Brain $brain;

    protected ?EntityDamageByEntityEvent $lastDamageByEntity = null;

    protected int $lastDamageByEntityTick = -1; // server tick

    protected bool $hasBeenDamagedByPlayer = false;

    protected ?FrostPlayer $lastDamager = null;

    /**
     * Called when this entity has just been created and is completely clean.
     */
    public function onCreate(): void
    {
        $this->generateEquipment();
    }

    public function generateEquipment(): void {}

    public function getRandom(): Random
    {
        return $this->random;
    }

    public function getDefaultMovementSpeed(): float
    {
        return 1.0;
    }

    public function getMaxUpStep(): float
    {
        return $this->stepHeight;
    }

    public function getInventory(): MobInventory
    {
        return $this->inventory;
    }

    public function getBrain(): Brain
    {
        return $this->brain;
    }

    public function getServer(): Server
    {
        return $this->location->getWorld()->getServer();
    }

    public function canAttack(PMLiving $target): bool
    {
        return true;
    }

    public function isSensitiveToWater(): bool
    {
        return false;
    }

    public function canSee(Entity $entity): bool
    {
        $start = $this->getEyePos();
        $end = $entity->getEyePos();
        $directionVector = $end->subtractVector($start)->normalize();
        if ($directionVector->lengthSquared() > 0) {
            foreach (VoxelRayTrace::betweenPoints($start, $end) as $vector3) {
                $block = $this->getWorld()->getBlockAt((int) $vector3->x, (int) $vector3->y, (int) $vector3->z);

                $blockHitResult = $block->calculateIntercept($start, $end);
                if (!$block->isTransparent() && null !== $blockHitResult) {
                    return false;
                }
            }
        }

        return true;
    }

    public function jump(): void
    {
        if ($this->getWorld()->getBlock($this->location) instanceof Liquid) {
            // Hardcode liquid function because PM doesn't implement it yet :(
            $this->motion = $this->motion->withComponents(null, $this->getJumpVelocity() * 0.55, null);
        } elseif ($this->onGround) {
            $this->motion = $this->motion->withComponents(null, $this->getJumpVelocity(), null);
        }
    }

    public function getJumpVelocity(): float
    {
        if (!$this->onGround) {
            return $this->jumpVelocity;
        }

        return $this->jumpVelocity + ((($jumpBoost = $this->effectManager->get(VanillaEffects::JUMP_BOOST())) !== null ? $jumpBoost->getEffectLevel() : 0) / 10);
    }

    public function isInWater(): bool
    {
        return $this->getImmersionPercentage(VanillaBlocks::WATER()) > 0;
    }

    public function isInLava(): bool
    {
        return $this->getImmersionPercentage(VanillaBlocks::LAVA()) > 0;
    }

    /**
     * Returns the immersion percentage in the specified liquid.
     *
     * @return float 0-1
     */
    public function getImmersionPercentage(Liquid $liquid): float
    {
        $entityHeight = $this->getSize()->getHeight();
        $floorX = (int) \floor($this->location->x);
        $floorY = (int) \floor($this->location->y);
        $floorZ = (int) \floor($this->location->z);
        for ($y = (int) \floor($this->location->y + $entityHeight); $y >= $floorY; --$y) {
            $block = $this->getWorld()->getBlockAt($floorX, $y, $floorZ);
            if ($block instanceof $liquid) {
                $liquidHeigh = ($y + 1) - ($block->getFluidHeightPercent() - 0.1111111);

                return \min(1, ($liquidHeigh - $this->location->y) / $entityHeight);
            }
        }

        return 0;
    }

    public function getFluidJumpThreshold(): float
    {
        return $this->getEyeHeight() < 0.4 ? 0 : 0.4;
    }

    public function canStandOnFluid(Liquid $liquid): bool
    {
        return false;
    }

    public function getMaxFallDistance(): int
    {
        return 3;
    }

    public function getNoActionTime(): int
    {
        return $this->noActionTime;
    }

    public function setNoActionTime(int $time): void
    {
        $this->noActionTime = $time;
    }

    public function getKnockbackResistance(): float
    {
        return $this->knockbackResistanceAttr->getValue();
    }

    public function setKnockbackResistance(float $value): void
    {
        $this->knockbackResistanceAttr->setValue($value);
    }

    public function getStepHeight(): float
    {
        return $this->stepHeight;
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setTag(self::TAG_COMPONENT_GROUPS, $this->componentGroups->toListTag());

        $inventoryTag = new ListTag([], NBT::TAG_Compound);
        $nbt->setTag('Inventory', $inventoryTag);
        if (null !== $this->inventory) {
            // Normal inventory
            for ($slot = 0; $slot < $this->inventory->getSize(); ++$slot) {
                $item = $this->inventory->getItem($slot);
                if (!$item->isNull()) {
                    $inventoryTag->push($item->nbtSerialize($slot));
                }
            }

            // Armor
            for ($slot = 100; $slot < 104; ++$slot) {
                $item = $this->armorInventory->getItem($slot - 100);
                if (!$item->isNull()) {
                    $inventoryTag->push($item->nbtSerialize($slot));
                }
            }
        }

        return $nbt;
    }

    public function attack(EntityDamageEvent $source): void
    {
        $this->noActionTime = 0;
        if (EntityDamageEvent::CAUSE_FIRE === $source->getCause()) {
            $this->setHealth($source->getFinalDamage() + 20);
            $this->doHitAnimation();
        }

        if ($source instanceof EntityDamageByEntityEvent) {
            $damager = $source->getDamager();

            if (!$damager instanceof FrostPlayer) {
                return;
            }

            $source->cancel();

            if (--$this->playerCooldown <= 0) {
                if (!API::isHubServer()) {
                    if ($damager->getCurrentProfileID() !== $damager->getWorld()->getFolderName()) {
                        return;
                    }
                }

                $item = $damager->getInventory()->getItemInHand();

                $damage = 0;

                if ($item instanceof FrostItem || $item instanceof FrostArmor) {
                    $damage += $item->getItemAttributeValue(ItemAttributes::DAMAGE);
                    $damage += $item->getExtraDamage($this);
                }

                if ($item instanceof VanillaTools) {
                    $damage += $item->getDamage();
                }

                $base = 0 === $damage ? $item->getAttackPoints() : $damage;

                $strength = $damager->getSession()->getStrength();
                $formula = ($base + 5) * (1 + ($strength / 100));
                $crit = false;

                if (random_int(1, 100) <= $damager->getSession()->getCritChance()) {
                    $crit = true;

                    $formula *= (1 + max(1, $damager->getSession()->getCritDamage()) / 100);
                }

                $event = new playerAttackEntity($damager, $this, $formula, $crit);

                if ($item instanceof FrostItem || $item instanceof FrostArmor) {
                    $item->onAttack($damager, $event);
                }

                $event->call();
                $this->playerCooldown = 2;
                $this->setLastDamageCause($source);
            }

            return;
        }
    }

    public function setLastDamagePlayer(?FrostPlayer $player): void
    {
        $this->lastDamager = $player;
    }

    public function setLastDamageCause(EntityDamageEvent $type): void
    {
        if ($type instanceof EntityDamageByEntityEvent) {
            $this->setLastDamageByEntity($type);

            if ($type->getDamager() instanceof Player) {
                $this->hasBeenDamagedByPlayer = true;
            }
        }
    }

    public function getLastDamageByEntity(): ?EntityDamageByEntityEvent
    {
        return $this->lastDamageByEntity;
    }

    public function setLastDamageByEntity(?EntityDamageByEntityEvent $type): void
    {
        $this->lastDamageByEntity = $type;
        if (null === $type) {
            $this->lastDamageByEntityTick = -1;
        } else {
            $this->lastDamageByEntityTick = $this->getWorld()->getServer()->getTick();
        }
    }

    public function getExpirableLastDamageByEntity(): ?EntityDamageByEntityEvent
    {
        if ($this->getWorld()->getServer()->getTick() - $this->lastDamageByEntityTick > 100) {
            return null;
        }

        return $this->lastDamageByEntity;
    }

    public function getLastDamageByEntityTick(): int
    {
        return $this->lastDamageByEntityTick;
    }

    public function hasBeenDamagedByPlayer(): bool
    {
        return !is_null($this->lastDamager);
    }

    public function onInsideBlock(Block $block): bool
    {
        return false;
    }

    public function getLightLevelDependentMagicValue(): float
    {
        return EntityUtils::getLightLevelDependentMagicValue(Position::fromObject($this->getEyePos(), $this->location->world));
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->random = VanillaEntity::getRandom();
        $this->inventory = new MobInventory($this);

        if (($componentGroupsTag = $nbt->getTag(self::TAG_COMPONENT_GROUPS)) instanceof ListTag) {
            $this->componentGroups = ComponentGroups::fromListTag($componentGroupsTag);
        } else {
            $this->componentGroups = new ComponentGroups();
        }
        $syncHeldItem = function (): void {
            foreach ($this->getViewers() as $viewer) {
                $this->sendHeldItemsPacket($viewer);
            }
        };
        $this->inventory->getListeners()->add(CallbackInventoryListener::onAnyChange(fn () => $syncHeldItem()));
        $inventoryTag = $nbt->getListTag('Inventory');
        if (null !== $inventoryTag) {
            $inventoryItems = [];
            $armorInventoryItems = [];

            /** @var CompoundTag $item */
            foreach ($inventoryTag as $i => $item) {
                $slot = $item->getByte('Slot');
                if ($slot >= 0 && $slot < $this->inventory->getSize()) {
                    $inventoryItems[$slot] = Item::nbtDeserialize($item);
                } elseif ($slot >= 100 && $slot < 104) {
                    $armorInventoryItems[$slot - 100] = Item::nbtDeserialize($item);
                }
            }

            self::populateInventoryFromListTag($this->inventory, $inventoryItems);
            self::populateInventoryFromListTag($this->armorInventory, $armorInventoryItems);
        }

        if (0 === $nbt->count()) { // Entity just created!
            $this->onCreate();
        }

        $this->brain = $this->makeBrain();
    }

    protected function sendSpawnPacket(Player $player): void
    {
        parent::sendSpawnPacket($player);
        $this->sendHeldItemsPacket($player);
    }

    protected function sendHeldItemsPacket(Player $player): void
    {
        $networksession = $player->getNetworkSession();
        $networksession->sendDataPacket(MobEquipmentPacket::create(
            $this->getId(),
            ItemStackWrapper::legacy($networksession->getTypeConverter()->coreItemStackToNet($this->inventory->getMainHand())),
            $this->inventory->getHeldItemIndex(),
            $this->inventory->getHeldItemIndex(),
            ContainerIds::INVENTORY
        ));
        $networksession->sendDataPacket(MobEquipmentPacket::create(
            $this->getId(),
            ItemStackWrapper::legacy($networksession->getTypeConverter()->coreItemStackToNet($this->inventory->getOffHand())),
            0,
            0,
            ContainerIds::OFFHAND
        ));
    }

    protected function makeBrain(): Brain
    {
        return new Brain([], [], []);
    }

    protected function shouldDropCookedItems(): bool
    {
        $deathCause = $this->getLastDamageCause()?->getCause() ?? null;

        return $this->isOnFire() || (!$this->isAlive() && (
            EntityDamageEvent::CAUSE_FIRE === $deathCause
            || EntityDamageEvent::CAUSE_FIRE_TICK === $deathCause
            || EntityDamageEvent::CAUSE_LAVA === $deathCause
        ));
    }

    protected function checkBlockIntersections(): void
    {
        $vectors = [];

        foreach ($this->getBlocksAroundWithEntityInsideActions() as $block) {
            if (!$block->onEntityInside($this) || $this->onInsideBlock($block)) {
                $this->blocksAround = null;
            }
            if (($v = $block->addVelocityToEntity($this)) !== null) {
                $vectors[] = $v;
            }
        }

        if (\count($vectors) > 0) {
            $vector = Vector3::sum(...$vectors);
            if ($vector->lengthSquared() > 0) {
                $d = 0.014;
                $this->motion = $this->motion->addVector($vector->normalize()->multiply($d));
            }
        }
    }

    protected function destroyCycles(): void
    {
        $this->lastDamageByEntity = null;

        unset(
            $this->inventory,
        );
        parent::destroyCycles();
    }

    /**
     * @param Item[] $items
     *
     * @phpstan-param array<int, Item> $items
     */
    private static function populateInventoryFromListTag(Inventory $inventory, array $items): void
    {
        $listeners = $inventory->getListeners()->toArray();
        $inventory->getListeners()->clear();

        $inventory->setContents($items);

        $inventory->getListeners()->add(...$listeners);
    }
}
