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

namespace FrostNetwork\SkyblockCore\listeners;

use FrostNetwork\SkyblockCore\api\AccessoryAPI;
use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\BlockRegenAPI;
use FrostNetwork\SkyblockCore\api\DatabaseAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\api\TaskAPI;
use FrostNetwork\SkyblockCore\events\entity\EntityAttackPlayer;
use FrostNetwork\SkyblockCore\events\player\playerAttackEntity;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\menus\anvil\Anvil;
use FrostNetwork\SkyblockCore\menus\crafting\BrewingStandMenu;
use FrostNetwork\SkyblockCore\menus\crafting\CraftingTable;
use FrostNetwork\SkyblockCore\menus\player\PlayerMenu;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\Crops;
use pocketmine\entity\animation\HurtAnimation;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityItemPickupEvent;
use pocketmine\event\entity\EntityRegainHealthEvent;
use pocketmine\event\inventory\CraftItemEvent;
use FrostNetwork\SkyblockCore\items\ability\GolemGiftAbility;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemHat;
use FrostNetwork\SkyblockCore\items\skyblockItems\armors\golem\GolemHelmet;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerToggleSneakEvent;
use pocketmine\inventory\PlayerInventory;
use pocketmine\inventory\transaction\action\DropItemAction;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\item\Fertilizer;
use pocketmine\item\VanillaItems;
use pocketmine\player\chat\LegacyRawChatFormatter;
use pocketmine\scheduler\ClosureTask;
use SOFe\AwaitGenerator\Await;

class EventListener implements Listener
{
    public function onJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        Main::getInstance()->getDatabase()->set($player->getUniqueId()->toString() . ".online", true);

        ProfileAPI::loadDecodeInventory($player, $player->getCurrentProfileID());
        $player->getSession()->loadAll();

        $player->getInventory()->setItem(8, API::getItem(CustomItemIds::SKYBLOCK_MENU));

        $event->setJoinMessage('');
        $player->sendMessage(LanguageAPI::translate($player, 'join.message', ['{profile}' => ProfileAPI::getProfileName($player), '{id}' => $player->getCurrentProfileID()]));

        TaskAPI::registerPlayerTask($player);

        $format = $player->getSession()->getRank()->getNameFormat();
        $finalFormat = str_replace(['&', '{player}'], ['§', $player->getName()], $format);
        $player->setNameTag($finalFormat);

        $player->setMovementSpeed($player->getSession()->getSpeed() / 1000);
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        Main::getInstance()->getDatabase()->set($player->getUniqueId()->toString() . ".online", false);

        $player->updateLogoutTime();

        $event->setQuitMessage('');
        $player->saveProfiles();
        AccessoryAPI::remove($player, $player->getName());
        TaskAPI::removePlayerTask($player);
    }

    public function onInventoryTransaction(InventoryTransactionEvent $event): void
    {
        $trans = $event->getTransaction();
        $p = $trans->getSource();

        foreach ($trans->getInventories() as $inventory) {
            if (!$inventory instanceof PlayerInventory) {
                continue;
            }

            foreach ($trans->getActions() as $action) {
                if ($action instanceof SlotChangeAction) {
                    if (8 === $action->getSlot()) {
                        $event->cancel();

                        return;
                    }
                }

                if ($action instanceof DropItemAction) {
                    if ($p->getInventory()->getHotbarSlotItem(8)->equals($action->getTargetItem())) {
                        $event->cancel();

                        return;
                    }
                }
            }
        }
    }

    public function onCraft(CraftItemEvent $event): void
    {
        $player = $event->getPlayer();
        $outputs = $event->getOutputs();

        Main::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(
            function () use ($outputs, $player): void {
                $inv = $player->getInventory();
                $cursorInv = $player->getCursorInventory();
                $cursorItem = $cursorInv->getItem(0);

                foreach ($outputs as $output) {
                    if ($output->isNull()) {
                        continue;
                    }

                    if ($cursorItem->equals($output)) {
                        $cursorInv->setItem(0, $cursorItem);

                        continue;
                    }

                    if (Utils::hasItem($output, $inv, true)) {
                        $inv->removeItem($output);
                        $inv->addItem($output);
                    }
                }
            }
        ), 5);
    }

    public function onPlace(BlockPlaceEvent $event): void
    {
        $item = $event->getItem();
        if (null !== $item->getNamedTag()->getTag('enchanteditem')) {
            $event->cancel();
        }
    }

    public function onPlayerDropItem(PlayerDropItemEvent $event): void
    {
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $item = $event->getItem();
        $item->setNamedTag($item->getNamedTag()->setString('dropper', $player->getCurrentProfileID()));

        if ($player->getSession()->getSettings('drop-notification')) {
            $player->sendMessage(LanguageAPI::translate($player, 'item-drop-warning'));
        }
    }

    public function onMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $player->lastMove = time();
    }

    public function onSneak(PlayerToggleSneakEvent $event): void
    {
        if (!$event->isSneaking()) {
            return;
        }

        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $helmet = $player->getArmorInventory()->getHelmet();

        if ($helmet instanceof GolemHat) {
            (new GolemGiftAbility())->start($player, $helmet);
        }
    }

    public function onEntityItemPickup(EntityItemPickupEvent $event): void
    {
        $item = $event->getItem();
        $itemEntity = $event->getOrigin();
        $picker = $event->getEntity();
        $namedTag = $item->getNamedTag();
        $world = $picker->getWorld();

        if (!$picker instanceof FrostPlayer) {
            return;
        }
        $event->cancel();

        if (API::isIslandServer()) {
            if ($picker->getCurrentProfileID() !== $world->getFolderName()) {
                return;
            }
        }

        if (!is_null($item->getNamedTag()->getTag('value'))) {
            API::onCoinPickup($picker, $item);
            $itemEntity->flagForDespawn();

            return;
        }

        if (!is_null($namedTag->getTag('dropper'))) {
            $dropper = $namedTag->getString('dropper');
            if ($picker->getCurrentProfileID() === $dropper) {
                $namedTag = $item->getNamedTag();
                $namedTag->removeTag('dropper');
                $event->setItem($item);
                API::giveItemsToPlayer($picker, $event->getItem(), false);
                $itemEntity->flagForDespawn();
                Utils::playSound($picker, 'random.pop');

                return;
            }

            return;
        }

        if (!is_null($item->getNamedTag()->getTag('collection_drop'))) {
            $item->getNamedTag()->removeTag('collection_drop');
            $event->setItem($item);
            API::giveItemsToPlayer($picker, $event->getItem(), false, true);
            $itemEntity->flagForDespawn();
            Utils::playSound($picker, 'random.pop');

            return;
        }

        API::giveItemsToPlayer($picker, $event->getItem(), false);
        $itemEntity->flagForDespawn();
        Utils::playSound($picker, 'random.pop');
    }

    /**
     * @throws \ReflectionException
     */
    public function onInteract(PlayerInteractEvent $event): void
    {
        $interacted_block = $event->getBlock();
        $player = $event->getPlayer();
        $item = $player->getInventory()->getItemInHand();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        if ($item instanceof Fertilizer && null !== $item->getNamedTag()->getTag('enchanteditem') && $interacted_block instanceof Crops) {
            if ($interacted_block->getAge() < $interacted_block::MAX_AGE) {
                $interacted_block->setAge($interacted_block::MAX_AGE);

                Await::f2c(function () use ($interacted_block) {
                    yield from BaseAPI::getStd()->sleep(10);
                    $interacted_block->getPosition()->getWorld()->setBlock($interacted_block->getPosition(), $interacted_block);
                });

                $item->pop();
            }
        }

        if (PlayerInteractEvent::RIGHT_CLICK_BLOCK === $event->getAction()) {
            switch ($interacted_block->getTypeId()) {
                case BlockTypeIds::CRAFTING_TABLE:
                    $event->cancel();
                    new CraftingTable($player);

                    break;

                case BlockTypeIds::ANVIL:
                    $event->cancel();
                    new Anvil($player);

                    break;

                case BlockTypeIds::BREWING_STAND:
                    $event->cancel();
                    new BrewingStandMenu($player);

                    break;
            }
        }
    }

    public function onEntityDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();
        if ($entity instanceof FrostPlayer && $entity->getSession()->isGodMode()) {
            $event->cancel();
            return;
        }

        if ($event instanceof EntityDamageByEntityEvent) {
            $damager = $event->getDamager();
            $entity = $event->getEntity();

            if ($damager instanceof FrostPlayer && $entity instanceof FrostPlayer) {
                PlayerMenu::menu($damager, $entity);
                $event->cancel();
            }

            if (!$entity instanceof FrostPlayer) {
                return;
            }
        }

        if (EntityDamageEvent::CAUSE_STARVATION === $event->getCause()) {
            $event->cancel();
        }
    }

    public function onChat(PlayerChatEvent $event): void
    {
        $msg = $event->getMessage();
        $player = $event->getPlayer();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $event->setFormatter(new LegacyRawChatFormatter($msg));
    }

    public function onPlayerExhaust(PlayerExhaustEvent $event): void
    {
        $event->cancel();
    }

    public function onEntityRegainHealth(EntityRegainHealthEvent $event): void
    {
        if (EntityRegainHealthEvent::CAUSE_SATURATION === $event->getRegainReason()) {
            $event->cancel();
        }
    }

    public function playerCreation(PlayerCreationEvent $event): void
    {
        $event->setPlayerClass(FrostPlayer::class);
    }

    public function onBlockBreak(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        $block = $event->getBlock();

        if (!$player instanceof FrostPlayer) {
            return;
        }

        $drops = $event->getDrops();
        $modifiedDrops = [];

        $fortune = 0;
        $fortuneMap = [
            'mineBlocks' => 'getMiningFortune',
            'forest' => 'getForagingFortune',
            'farming' => 'getFarmingFortune',
        ];

        foreach ($fortuneMap as $category => $fortuneMethod) {
            if (in_array($block->getTypeId(), BlockRegenAPI::${$category})) {
                $fortune = $player->getSession()->{$fortuneMethod}();

                break;
            }
        }

        if ($fortune > 0) {
            $drops = API::applyFortuneToDrops($drops, $fortune);
        }

        $shovel = API::getItem(CustomItemIds::FLINT_SHOVEL);
        if ($player->getInventory()->getItemInHand()->equals($shovel) && BlockTypeIds::GRAVEL === $block->getTypeId()) {
            $drop = VanillaItems::FLINT();
            $drop->getNamedTag()->setString('collection_drop', '');
            $modifiedDrops = [$drop];
        } else {
            foreach ($drops as $drop) {
                $drop->getNamedTag()->setString('collection_drop', '');
                $modifiedDrops[] = $drop;
            }
        }

        $event->setDrops($modifiedDrops);

        if ($player->getSession()->getAutoInv()) {
            foreach ($modifiedDrops as $drop) {
                $drop->getNamedTag()->removeTag('collection_drop');
                API::giveItemsToPlayer($player, $drop, true, true);
            }

            $event->setDrops([]);
        }
    }

    /**
     * @priority  NORMAL
     */
    public function onEntityAttackPlayer(EntityAttackPlayer $event): void
    {
        $player = $event->getPlayer();
        $entity = $event->getEntity();
        $damage = $event->getFinalDamage();

        if (!$player->isOnline()) {
            return;
        }

        if ($entity->isClosed()) {
            return;
        }

        $defense = $player->getSession()->getDefense();

        $reduceDamage = $defense / ($defense + 100);
        $newDamage = max(0, $damage * (1 - $reduceDamage));

        $finalDamage = AccessoryAPI::getFinalDamage($player, (int) $newDamage, $entity);
        $player->damagePlayer($finalDamage);

        $deltaX = $player->getPosition()->x - $entity->getPosition()->x;
        $deltaZ = $player->getPosition()->z - $entity->getPosition()->z;
        $player->knockBack($deltaX, $deltaZ, $event->getKnockback());
    }

    /**
     * @priority MONITOR
     */
    public function onPlayerAttackPvE(playerAttackEntity $event): void
    {
        $player = $event->getPlayer();
        $entity = $event->getEntity();

        if ($entity->isClosed()) {
            return;
        }

        $finalDamage = (int) $event->getFinalDamage();

        $string = number_format($finalDamage, 0);

        if ($event->isCritical()) {
            $sending = Utils::critGradient($string);
        } else {
            $sending = "§7{$string}";
        }

        EntityUtils::spawnHealthEntity($entity->getLocation(), $sending, 1, [$player]);

        $health = ($entity->getHealth() - $finalDamage);

        if ($health <= 0) {
            GolemHelmet::checkKillAbsorption($player);
        }

        $entity->setHealth($health);
        $entity->setLastDamagePlayer($player);

        $entity->broadcastAnimation(new HurtAnimation($entity));
        $deltaX = $entity->getLocation()->x - $player->getLocation()->x;
        $deltaZ = $entity->getLocation()->z - $player->getLocation()->z;
        $entity->knockBack($deltaX, $deltaZ, $event->getKnockback());
    }
}
