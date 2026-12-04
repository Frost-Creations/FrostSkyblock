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

namespace FrostNetwork\SkyblockCore\entitys\minion;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\collection\MinionCollection;
use FrostNetwork\SkyblockCore\api\CraftingAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\blocks\tile\minionChestTile;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\items\enchanted\EnchantedItem;
use FrostNetwork\SkyblockCore\items\minionItems\AutoSmelter;
use FrostNetwork\SkyblockCore\items\minionItems\Compactor;
use FrostNetwork\SkyblockCore\items\minionItems\ItemMinions;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\minion\minionMenu;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\Human;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\inventory\SimpleInventory;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\player\Player;
use pocketmine\world\Position;

abstract class BaseMinion extends Human
{
    use MinionTrait;

    public function __construct(Location $location, Skin $skin, private ?CompoundTag $nbt = null)
    {
        parent::__construct($location, $skin, $nbt);
        if (!is_null($nbt)) {
            $this->Info = $nbt->getTag('Information');
            $this->lastTime = $nbt->getInt('lastSave');
            $this->Level = $this->Info->getInt('Level');
            $this->skinID = $this->Info->getString('skin');
            $this->customskin = $this->Info->getString('customskin');
            $this->Inv = new SimpleInventory($this->getStorageSizeByLevel($this->getLevel()));
            foreach (($nbt->getListTag('minionInventory')?->getValue() ?? []) as $tag) {
                $this->Inv->addItem(Item::nbtDeserialize($tag));
            }
            $this->fuel = null !== $this->Info->getTag('Fuel') ? $this->Info->getString('Fuel') : 'Null';
            $this->Upgrades = null !== $this->Info->getTag('Upgrades')
              ? explode(', ', $this->Info->getString('Upgrades'))
              : ['Null', 'Null', 'Null'];
        }
        $this->onInitialize();
        $this->setupAppearance();
        $this->doOfflineCalculations();
        $this->setNameTag('');
        $this->setNameTagAlwaysVisible(true);
        $this->setScale(0.5);
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $Upgrades = implode(', ', $this->getUpgrades());
        $informationTag = CompoundTag::create()
            ->setString('Upgrades', $Upgrades)
            ->setInt('Level', $this->getLevel())
            ->setString('Type', $this->getType())
            ->setString('skin', $this->skinID)
            ->setString('customskin', $this->customskin)
            ->setString('Fuel', $this->fuel)
            ->setString('TargetId', $this->getTargetId())
        ;

        if (isset($this->Inv)) {
            $inventoryTag = new ListTag([], NBT::TAG_Compound);
            foreach ($this->Inv->getContents() as $content) {
                $inventoryTag->push($content->nbtSerialize());
            }
            $nbt->setTag('minionInventory', $inventoryTag);
        }
        $nbt->setTag('Information', $informationTag);
        $nbt->setInt('lastSave', time());

        $this->nbt = $nbt;

        return $nbt;
    }

    public function getNBT(): CompoundTag
    {
        return $this->nbt;
    }

    public function attack(EntityDamageEvent $source): void
    {
        $source->cancel();
        parent::attack($source);

        if ($source instanceof EntityDamageByEntityEvent) {
            $damager = $source->getDamager();

            if ($damager instanceof FrostPlayer) {
                if ($damager->getCurrentProfileID() === $this->getWorld()->getFolderName()) {
                    if (ProfileAPI::hasProfilePermissions($damager, 'minion')) {
                        new minionMenu($damager, $this);
                    }
                }
            }
        }
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        if ($player instanceof FrostPlayer) {
            if ($player->getCurrentProfileID() === $this->getWorld()->getFolderName()) {
                if (ProfileAPI::hasProfilePermissions($player, 'minion')) {
                    new minionMenu($player, $this);
                }
            }
        }

        return false;
    }

    public function onUpdate(int $currentTick): bool
    {
        $update = parent::onUpdate($currentTick);

        if (++$this->currentTick >= $this->getSpeedInTicks()) {
            $this->currentTick = 0;
            $this->onTick();

            if (!$this->isTalking && 10 === mt_rand(1, 50)) {
                $nearbyMinion = $this->getNearbyMinion();
                if (null !== $nearbyMinion) {
                    $this->startConversation($nearbyMinion);
                }
            }
        }

        return $update;
    }

    /**
     * Try to add one or more items to the minion's internal inventory or its adjacent chest.
     *
     * @param Item|Item[] $items       single Item or array of Items to add
     * @param bool        $checkForCan if true, require that the chosen inventory can accept ALL items before adding
     *
     * @return bool true if all items were added, false otherwise
     */
    public function addItem(array|Item $items, bool $checkForCan = true): bool
    {
        if (!is_array($items)) {
            $items = [$items];
        }

        $world = $this->getWorld();
        $basePos = $this->getPosition()->floor();
        $centerX = $basePos->getX() + 0.5;
        $centerY = $basePos->getY();
        $centerZ = $basePos->getZ() + 0.5;

        $foundChestInv = null;
        $neighbourOffsets = [
            [-1, 0],
            [1, 0],
            [0, -1],
            [0, 1],
        ];

        foreach ($neighbourOffsets as [$dx, $dz]) {
            $pos = new Position($centerX + $dx, $centerY, $centerZ + $dz, $world);
            $tile = $world->getTile($pos);
            if ($tile instanceof minionChestTile) {
                $foundChestInv = $tile->getInv();

                break;
            }
        }

        if (is_null($foundChestInv) && !is_null($this->ChestInv)) {
            $this->ChestInv = null;
        } elseif (!is_null($foundChestInv)) {
            $this->ChestInv = $foundChestInv;
        }

        $canAcceptAll = function ($inv, array $items): bool {
            foreach ($items as $it) {
                if (!$inv->canAddItem($it)) {
                    return false;
                }
            }

            return true;
        };

        $internalInv = $this->Inv;
        $chestInv = $this->ChestInv;

        if ($checkForCan) {
            if ($canAcceptAll($internalInv, $items)) {
                $targetInv = $internalInv;
            } elseif (!is_null($chestInv) && $canAcceptAll($chestInv, $items)) {
                $targetInv = $chestInv;
            } else {
                return false;
            }

            foreach ($items as $item) {
                $targetInv->addItem($item);
            }

            $this->onUpgradeTick($targetInv);

            return true;
        }

        $someChanged = false;
        foreach ($items as $item) {
            if ($internalInv->canAddItem($item)) {
                $internalInv->addItem($item);
                $someChanged = true;

                continue;
            }

            if (!is_null($chestInv) && $chestInv->canAddItem($item)) {
                $chestInv->addItem($item);
                $someChanged = true;

                continue;
            }

            return false;
        }

        $this->onUpgradeTick($internalInv);

        return $someChanged;
    }

    public function onUpgradeTick(SimpleInventory $inventory): void
    {
        if ($this->hasUpgrade(API::getItem(CustomItemIds::DIAMONDSPREADING))) {
            if (8 === random_int(1, 10)) {
                $item = VanillaItems::DIAMOND();
                $inventory->addItem($item);
            }
        }

        if ($this->hasUpgrade(API::getItem(CustomItemIds::COMPACTOR))) {
            foreach ($inventory->getContents() as $item) {
                $data = Compactor::getBlockItemByItem($item);

                if (null === $data) {
                    continue;
                }

                $count = $data[0];
                $stringItem = (string) $data[1];
                $crafting = StringToItemParser::getInstance()->parse($stringItem);

                $total = Utils::getTotalItemCount($item, $inventory);
                $craftingCount = (int) floor($total / $count);
                $removing = clone $item;

                $removing->setCount($craftingCount * $count);
                $inventory->removeItem($removing);

                $crafting->setCount($craftingCount);
                $inventory->addItem($crafting);

                break;
            }
        }

        if ($this->hasUpgrade(API::getItem(CustomItemIds::SUPER_COMPACTOR))) {
            foreach ($inventory->getContents() as $item) {
                $enchantedItem = EnchantedItem::get($item);
                $crafting = CraftingAPI::getRecipesByOutput($enchantedItem);

                if (is_null($crafting)) {
                    continue;
                }

                $count = 0;
                foreach ($crafting as $craft) {
                    $count += $craft->getCount();
                }

                $total = Utils::getTotalItemCount($item, $inventory);
                $craftingCount = intdiv($total, $count);

                if ($craftingCount <= 0) {
                    continue;
                }

                $removing = clone $item;
                $removing->setCount($craftingCount * $count);
                $inventory->removeItem($removing);

                $result = clone $enchantedItem;
                $result->setCount($craftingCount);

                $inventory->addItem($result);

                break;
            }
        }

        if ($this->hasUpgrade(API::getItem(CustomItemIds::FLINT_SHOVEL))) {
            foreach ($inventory->getContents() as $content) {
                $total = Utils::getTotalItemCount(VanillaBlocks::GRAVEL()->asItem(), $inventory);
                if ($total > 0) {
                    $item = VanillaItems::FLINT()->setCount($total);
                    $inventory->removeItem(VanillaBlocks::GRAVEL()->asItem()->setCount($total));
                    $inventory->addItem($item);
                }

                break;
            }
        }

        if ($this->hasUpgrade(API::getItem(CustomItemIds::AUTOSMELTER))) {
            foreach ($inventory->getContents() as $content) {
                $data = AutoSmelter::getSmalted($content);

                if (null === $data) {
                    continue;
                }

                $total = Utils::getTotalItemCount($content, $inventory);
                if ($total > 0) {
                    $inventory->removeItem($content->setCount($total));
                    $inventory->addItem($item);
                }

                break;
            }
        }
    }

    final public function removeMinion(FrostPlayer $player): void
    {
        $this->flagForDespawn();
        $pos = $this->getPosition();

        foreach (array_reverse($this->Inv->getContents(), true) as $slot => $items) {
            $this->getWorld()->dropItem($pos, $items);
            $this->Inv->removeItem($items);
        }

        $this->getWorld()->setBlock($pos, VanillaBlocks::AIR());
        API::giveItemsToPlayer($player, $this->getEggItem());

        $Upgrades = $this->getUpgrades();
        if ('Null' !== $Upgrades[0]) {
            $Item_1 = Utils::decodeSingleItemFromB64($Upgrades[0]);
            API::giveItemsToPlayer($player, $Item_1);
        }
        if ('Null' !== $Upgrades[1]) {
            $Item_2 = Utils::decodeSingleItemFromB64($Upgrades[1]);
            API::giveItemsToPlayer($player, $Item_2);
        }
        if ('Null' !== $this->customskin) {
            $Item_3 = Utils::decodeSingleItemFromB64($this->getCustomskin());
            API::giveItemsToPlayer($player, $Item_3);
        }
    }

    /**
     * @throws \JsonException
     */
    final public function levelUP(FrostPlayer $player, ItemMinions $minionItem): void
    {
        $newLevel = $this->getLevel() + 1;

        if (11 >= $newLevel) {
            $count = 0;
            $needItem = $this->getHandler()::getItems($this->getTargetId(), $newLevel);
            $needItemCount = $needItem->getCount() * 8;
            foreach ($player->getInventory()->getContents() as $slot => $item) {
                if (($item->getStateId() === $needItem->getStateId()) && $item->getName() === $needItem->getName()) {
                    $count += $item->getCount();
                }
            }

            if ($count >= $needItemCount) {
                $player->getInventory()->removeItem($needItem->setCount($needItemCount));
                $player->sendMessage(str_replace(['{level}'], [$newLevel], LanguageAPI::Translate($player, 'minion-update')));
                Utils::playSound($player, 'random.levelup', 1.5);
                $this->setLevel($newLevel);
                $contents = $this->Inv->getContents();
                unset($this->Inv);
                $size = self::getStorageSizeByLevel($newLevel);
                $this->Inv = new SimpleInventory($size);
                $this->Inv->setContents($contents);
                if (!$this->hasCustomskin()) {
                    $skinID = $this->skinID;
                    $skin = $skinID.$newLevel;
                    $skinFile = rtrim($this->skinID, '_');
                    $skinPath = Main::getInstance()->getDataFolder()."minion/{$skinFile}/{$skin}.png";
                    $geometryPath = Main::getInstance()->getDataFolder().'minion/minion.geo.json';
                    $bytes = Utils::calculateSkinBytes($skinPath);
                    $minionSkin = new Skin('Minion', $bytes, '', 'geometry.minion', file_get_contents($geometryPath));

                    // TODO: FIx sendSkin
                    // $class = get_class($this);
                    // $this->saveNBT();
                    // $new = new $class($this->getLocation(), $minionSkin, $this->getNBT());
                    // $this->flagForDespawn();
                    // $new->spawnToAll();
                    $this->setSkin($minionSkin);
                    $this->sendSkin();
                    
                    MinionCollection::addMinionCollection($player, $minionItem);
                }
            } else {
                Utils::playSound($player, 'mob.villager.no', 1.5);
                $player->sendMessage(str_replace(['{item}'], [$needItem->getName()], LanguageAPI::Translate($player, 'minion-no-update')));
            }
        }
    }

    final public function addUpdate(int $slot, Item|string $item): void
    {
        $num = 21 === $slot ? 1 : (19 === $slot ? 2 : null);
        if (null === $num) {
            return;
        }
        if ('Null' === $item || (is_object($item) && $item->isNull())) {
            $this->setUpgrade('Null', $num);

            return;
        }
        if ($item instanceof Item) {
            $id = Utils::encodeSingleItemToB64($item);
            if (!$this->hasUpgrade($item)) {
                $this->setUpgrade($id, $num);
            }
        }
    }

    abstract public function setupAppearance(): void;

    abstract public function getEggItem(?int $levelNeed = null): Item;

    abstract public function onInitialize(): void;

    abstract public function onTick(): void;

    abstract public function doOfflineCalculations(): void;

    private function getNearbyMinion(): ?BaseMinion
    {
        $nearbyEntities = $this->getWorld()->getNearbyEntities($this->getBoundingBox()->expandedCopy(10, 10, 10));
        $possibleMinions = [];
        foreach ($nearbyEntities as $entity) {
            if ($entity instanceof self && $entity !== $this && !$entity->isTalking) {
                $possibleMinions[] = $entity;
            }
        }
        if (empty($possibleMinions)) {
            return null;
        }

        return $possibleMinions[array_rand($possibleMinions)];
    }

    private function startConversation(BaseMinion $other): void
    {
        if (
            !$this->isInventoryFull()
            && !$other->isInventoryFull()
            && $this->isLocationPerfect()
            && $other->isLocationPerfect()
        ) {
            $this->isTalking = true;
            $other->isTalking = true;
            $conversation = self::CONVERSATIONS[array_rand(self::CONVERSATIONS)];
            $this->scheduleNextMessage($other, $conversation, 0);
        }
    }

    private function scheduleNextMessage(BaseMinion $other, array $conversation, int $index): void
    {
        if ($index >= count($conversation)) {
            $this->isTalking = false;
            $other->isTalking = false;

            return;
        }

        $speaker = (0 === $index % 2) ? $this : $other;
        $speaker->displayDialogue($conversation[$index]);

        if ($index + 1 >= count($conversation)) {
            Utils::executeLater(function () use ($other) {
                if (!$this->isClosed()) {
                    $this->setNameTag('');
                    $this->setNameTagAlwaysVisible(false);
                }
                if (!$other->isClosed()) {
                    $other->setNameTag('');
                    $other->setNameTagAlwaysVisible(false);
                }
            }, 120);
        }

        Utils::executeLater(function () use ($other, $conversation, $index) {
            if (!$this->isClosed() && !$other->isClosed()) {
                $this->scheduleNextMessage($other, $conversation, $index + 1);
            } else {
                $this->isTalking = false;
                $other->isTalking = false;
            }
        }, 60);
    }

    private function displayDialogue(string $message): void
    {
        $this->setNameTag($message);
        $this->setNameTagAlwaysVisible(true);
    }
}
