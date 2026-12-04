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

namespace FrostNetwork\SkyblockCore\entitys\objects;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\FrostArmor;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemAttributes;
use FrostNetwork\SkyblockCore\items\vanillaItems\VanillaTools;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\AnimateEntityPacket;
use pocketmine\Server;

class TargetDummy extends Living
{
    private int $playerCooldown = 0;

    public function getName(): string
    {
        return '';
    }

    public function onUpdate(int $currentTick): bool
    {
        return parent::onUpdate($currentTick);
    }

    public function attack(EntityDamageEvent $source): void
    {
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

                if (Server::getInstance()->isOp($damager->getName()) && $damager->getInventory()->getItemInHand()->equals(VanillaItems::STICK())) {
                    $this->flagForDespawn();
                }

                $item = $damager->getInventory()->getItemInHand();

                $damage = 0;

                if ($item instanceof FrostItem || $item instanceof FrostArmor) {
                    $damage += $item->getItemAttributeValue(ItemAttributes::DAMAGE);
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

                $string = number_format($formula, 0);

                if ($crit) {
                    $sending = Utils::critGradient($string);
                    Utils::playSound($damager, 'hurt_2');
                } else {
                    $sending = "§7{$string}";
                    Utils::playSound($damager, 'hurt_1');
                }

                $pk = AnimateEntityPacket::create('animation.dummy.hurt_front', 'default', 'query.any_animation_finished', 1, 'controller.render.target_dummy', 0, [$this->getId()]);
                $damager->getNetworkSession()->sendDataPacket($pk);
                $location = $this->getLocation();
                $offsetX = mt_rand(-1, 1);
                $offsetZ = mt_rand(-1, 1);

                EntityUtils::spawnHealthEntity(new Location($location->getFloorX() + $offsetX, $location->getFloorY() + 1, $location->getFloorZ() + $offsetZ, $this->getWorld(), 0, 0), $sending, 1, [$damager]);

                $this->playerCooldown = 2;
                $this->setLastDamageCause($source);
            }

            return;
        }
    }

    public static function getNetworkTypeId(): string
    {
        return 'targetdummy:target_dummy';
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);
        $this->setNameTagAlwaysVisible(true);
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.8, 0.6, 1.62);
    }

    protected function getInitialGravity(): float
    {
        return 0.0;
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.0;
    }
}
