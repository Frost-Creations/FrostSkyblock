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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\api\collection\Collection;
use FrostNetwork\SkyblockCore\api\collection\CollectionAPI;
use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\entitys\minion\BaseMinion;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\skyblockItems\sack\MiningSack;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaBow;
use FrostNetwork\SkyblockCore\tasks\AsyncTasks\TranslateTask;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\Bookshelf;
use pocketmine\item\Armor;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\item\Tool;
use pocketmine\lang\Translatable;
use pocketmine\math\AxisAlignedBB;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\inventory\ItemStack;
use pocketmine\utils\TextFormat;
use pocketmine\world\World;
use Random\RandomException;

class API extends BaseAPI
{
    public static function getItem(string $name): ?Item
    {
        return StringToItemParser::getInstance()->parse($name);
    }

    public static function getFinalMagicDamage(float $baseMagicDamage, FrostPlayer $player): float
    {
        return ($baseMagicDamage + $player->getSession()->getMagicDamage()) * (1 + ($player->getSession()->getIntelligence() / 100));
    }

    public static function getServerName(): string
    {
        return self::getSource()->getConfig()->get('server-name');
    }

    public static function isHubServer(): bool
    {
        return 'hub' === self::getSource()->getConfig()->get('server-type');
    }

    public static function isIslandServer(): bool
    {
        return 'island' === self::getSource()->getConfig()->get('server-type');
    }

    public static function getPlayerWorld(FrostPlayer $player): ?string
    {
        $worldName = $player->getWorld()->getFolderName();

        if (self::isHubServer()) {
            $FarmingRegion = new AxisAlignedBB(7.00, (float) World::Y_MIN, 204.00, 159.00, (float) World::Y_MAX, 373.00);
            $forestRegion = new AxisAlignedBB(-481.00, (float) World::Y_MIN, -493.00, -225.00, (float) World::Y_MAX, -113.00);
            $mineRegion = new AxisAlignedBB(244.00, (float) World::Y_MIN, -22.00, 476.00, (float) World::Y_MAX, 276.00);
            $gravyaRegion = new AxisAlignedBB(-441.00, World::Y_MIN, -64.00, -269.00, World::Y_MAX, 82.00);
            $bank = new AxisAlignedBB(-13.00, (float) World::Y_MIN, -17.00, 4.00, (float) World::Y_MAX, -5.00);
            $auction = new AxisAlignedBB(47.00, (float) World::Y_MIN, -8.00, 84.00, (float) World::Y_MAX, 14.00);
            $market = new AxisAlignedBB(-260.00, (float) World::Y_MIN, 38.00, -104.00, (float) World::Y_MAX, 141.00);

            $position = $player->getPosition();
            if ($mineRegion->isVectorInXZ($position)) {
                return ' §7Mine';
            }

            if ($forestRegion->isVectorInXZ($position)) {
                return ' §aForest';
            }

            if ($FarmingRegion->isVectorInXZ($position)) {
                return ' §aFarm';
            }

            if ($gravyaRegion->isVectorInXZ($position)) {
                return ' §cGraveyard';
            }

            if ($bank->isVectorInXZ($position)) {
                return ' §7Bank';
            }

            if ($auction->isVectorInXZ($position)) {
                return ' §7Auction';
            }

            if ($market->isVectorInXZ($position)) {
                return ' §7Market';
            }

            return ' §bVillage';
        }

        if (self::isIslandServer() && $worldName === $player->getSession()->getIslandWorld()) {
            return ' §aYour Island';
        }

        return ' §eGuest Island';
    }

    /**
     * @deprecated
     */
    public static function displayReirty(ItemStack $itemStack): ItemStack
    {
        $item = TypeConverter::getInstance()->netItemStackToCore($itemStack);
        $enchCount = count($item->getEnchantments());

        if ($item->getBlock() instanceof Bookshelf) {
            $item->setLore(["§r§7Place near an §1Enchantment Table §7to\n§r§7provide Bookshelf Power. The higher\n§r§7the Bookshelf Power, the more\n§r§7enchantments are available.\n\n§r§7Bookshelf Power: §11\n\n"]);

            return TypeConverter::getInstance()->coreItemStackToNet($item);
        }

        if (!$item->hasCustomName() && !$item instanceof FrostItem && !$item instanceof FrostArmor && !$item instanceof VanillaBow) {
            if ($enchCount > 0) {
                $item = self::updateDescription($item);
            } else {
                $item = self::tagItem($item);
            }
        }

        return TypeConverter::getInstance()->coreItemStackToNet($item);
    }

    public static function onCoinPickup(FrostPlayer $player, Item $item): void
    {
        $money = (int) $item->getNamedTag()->getString('value');
        EconomyAPI::addMoney($player, $money, 'Coin Pickup');
    }

    public static function getMinionCount(FrostPlayer $player): int
    {
        $count = 0;
        $world = $player->getWorld();
        foreach ($world->getEntities() as $entity) {
            if ($entity instanceof BaseMinion) {
                ++$count;
            }
        }

        return $count;
    }

    public static function giveItemsToPlayer(FrostPlayer $frostPlayer, ?Item $item, bool $drop = true, bool $addCollection = false, bool $sack = true): void
    {
        if ($item === null) {
            return;
        }

        $playerInv = $frostPlayer->getInventory();
        $world = $frostPlayer->getWorld();
        $pos = $frostPlayer->getPosition();

        // Temporary fix for tools being given as Tool class
        if ($item instanceof Tool || $item instanceof Armor) {
            $parsed = StringToItemParser::getInstance()->parse($item->getName());
            if ($parsed !== null) {
                $item = $parsed;
            }
        }

        if ($addCollection) {
            $s = $frostPlayer->getSession();
            $c = CollectionAPI::$collectionByItems[$item->getTypeId()] ?? null;
            if ($c instanceof Collection) {
                $s->increaseCollectionCount($c->getName(), $item->getCount());
                $count = $s->getCollectionCount($c->getName());

                if (($count - $item->getCount()) == 0 && 0 == $s->getCollectionLevel($c->getName())) {
                    $frostPlayer->sendMessage('§a§lCollection Unlocked! §rYou have unlocked the §6'.$c->getName().' §acollection! Start gathering more to level it up!');
                    Utils::playSound($frostPlayer, 'Orb', 3, 1);
                }

                $lvl = $s->getCollectionLevel($c->getName());
                if ($s->getCollectionCount($c->getName()) >= $c::getNeededForLevel($lvl + 1)) {
                    $c->levelUp($frostPlayer, $c);
                }
            }
        }

        if ($sack) {
            foreach ($frostPlayer->getInventory()->getContents() as $slot => $sack) {
                if ($sack instanceof MiningSack) {
                    $tag = $sack->getNamedTag()->getCompoundTag('storage_items');
                    $count = $tag->getInt($item->getVanillaName(), -38);
                    if (-38 === $count) {
                        continue;
                    }

                    if (($sack->getSize() - $count) >= $item->getCount()) {
                        $tag->setInt($item->getVanillaName(), $count + $item->getCount());
                        $frostPlayer->getInventory()->setItem($slot, $sack);

                        return;
                    }
                }
            }
        }

        if ($playerInv->canAddItem($item)) {
            $playerInv->addItem(clone $item);

            return;
        }

        if (!$frostPlayer->isOnCooldownByName('invFull', $frostPlayer)) {
            $frostPlayer->setCooldownByName('invFull', $frostPlayer, 20);
            $frostPlayer->sendToasts('§c§lInventory Full', '§rYour inventory is full, please clear some space!');
        }

        $item->setNamedTag($item->getNamedTag()->setString('dropper', $frostPlayer->getCurrentProfileID()));

        if ($drop) {
            $world->dropItem($pos, $item);
        }
    }

    /**
     * @throws RandomException
     */
    public static function applyFortuneToDrops(array $drops, float $fortune): array
    {
        $enhancedDrops = [];
        $add = (float) floor($fortune / 100);
        $chance = $fortune % 100;

        foreach ($drops as $drop) {
            if ($fortune > 100) {
                $drop->setCount($drop->getCount() + $add);
            }

            if (random_int(1, 100) <= $chance) {
                $drop->setCount($drop->getCount() + 1);
            }

            $enhancedDrops[] = $drop;
        }

        return $enhancedDrops;
    }

    public static function tagItem(Item $item): Item
    {
        $tagged = clone $item;
        $itemTag = Utils::getRarity($tagged).' '.Utils::itemTag($tagged);
        $tagged->setLore([$itemTag]);

        return $tagged;
    }

    public static function updateDescription(Item $item): Item
    {
        $enchantmentNames = [];
        $lore = [];
        foreach ($item->getEnchantments() as $enchantment) {
            if ($enchantment->getType() instanceof FrostEnchantment) {
                $enchantmentNames[] = TextFormat::RESET.TextFormat::BLUE.$enchantment->getType()->getName().' '.$enchantment->getLevel();
            }
        }

        if (!empty($enchantmentNames)) {
            $lore[] = implode(', ', $enchantmentNames);
            $lore[] = ' ';
        }

        $lore = array_merge($lore, [Utils::getRarity($item).' '.Utils::itemTag($item)]);

        $frostItem = clone $item;
        $frostItem->setLore($lore);

        return $frostItem;
    }

    public static function broadcastMessage(string|Translatable $message, ?array $recipients = null, ?FrostPlayer $sender = null): int
    {
        $recipients ??= self::getServer()->getBroadcastChannelSubscribers(self::getServer()::BROADCAST_CHANNEL_USERS);

        foreach ($recipients as $recipient) {
            if ($recipient instanceof FrostPlayer && $recipient->nonChat) {
                $text = is_string($message) ? $message : $message->getText();
                $format = $sender->getSession()->getRank()->getChatFormat();
                $msg = str_replace(['§', '!'], ['', ''], $text);
                $finalMessage = str_replace(['&', '{player}'], ['§', $sender->getName()], $format);
                $recipient->sendMessage($finalMessage.$msg);
            }
        }
        return count($recipients);
    }
}
