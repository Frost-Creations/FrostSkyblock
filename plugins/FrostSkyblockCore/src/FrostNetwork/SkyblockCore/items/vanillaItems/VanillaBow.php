<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\items\vanillaItems;

use customiesdevs\customies\item\component\EnchantableComponent;
use customiesdevs\customies\item\component\FrameCountComponent;
use customiesdevs\customies\item\component\HandEquippedComponent;
use customiesdevs\customies\item\component\ShooterComponent;
use customiesdevs\customies\item\component\UseAnimationComponent;
use customiesdevs\customies\item\component\UseModifiersComponent;
use customiesdevs\customies\item\ItemComponents;
use customiesdevs\customies\item\ItemComponentsTrait;
use FrostNetwork\SkyblockCore\api\enchantment\FrostEnchantment;
use FrostNetwork\SkyblockCore\entitys\projectile\FrostArrow;
use FrostNetwork\SkyblockCore\items\FrostItem;
use FrostNetwork\SkyblockCore\items\ItemRarity;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Arrow as ArrowEntity;
use pocketmine\entity\projectile\Projectile;
use pocketmine\event\entity\EntityShootBowEvent;
use pocketmine\event\entity\ProjectileLaunchEvent;
use pocketmine\item\enchantment\ItemEnchantmentTags;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\item\Releasable;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use pocketmine\world\sound\BowShootSound;

class VanillaBow extends FrostItem implements Releasable, ItemComponents
{
    use ItemComponentsTrait;

    private int $damage = 30;

    public function __construct(ItemIdentifier $identifier, string $name = 'Unknown Bow')
    {
        parent::__construct($identifier, $name, [ItemEnchantmentTags::BOW]);
        $this->initComponent('bow');
        $this->addComponent(new HandEquippedComponent(true));
        $this->addComponent(new UseModifiersComponent(0.35, 30));
        $this->addComponent(new UseAnimationComponent(UseAnimationComponent::ANIMATION_BOW));
        $this->addComponent(new FrameCountComponent(3));
        $this->addComponent(new EnchantableComponent(EnchantableComponent::SLOT_BOW, 1));
        $this->addComponent(new ShooterComponent('frost:arrow', true, true, true, false, 1, true));
        $this->setLore($this->getDescription());
    }

    public function getDescription(): array
    {
        return [
            '§r§7Damage: §c+'.$this->damage,
            '',
            '  ',
        ];
    }

    public function getRarity(): string
    {
        return ItemRarity::COMMON;
    }

    public function updateDescription(): void
    {
        $lore = [];

        $attributes = $this->getAllItemAttributes();

        foreach ($attributes as $key => $value) {
            if (0 === (int) $value) {
                continue;
            }

            $sine = '+';

            if ($value < 0) {
                $sine = '';
            }

            $formatted = match (strtolower($key)) {
                'damage' => "§r§7Damage: §c{$sine}{$value}",
                'strength' => "§r§7Strength: §c{$sine}{$value}",
                'defense' => "§r§7Defense: §a{$sine}{$value}",
                'health' => "§r§7Health: §a{$sine}{$value} HP",
                'fishingspeed' => "§r§7Fishing Speed: §a{$sine}{$value}",
                'crit_chance' => "§r§7Crit Chance: §1{$sine}{$value}%",
                'crit_damage' => "§r§7Crit Damage: §1{$sine}{$value}%",
                'intelligence' => "§r§7Intelligence: §b{$sine}{$value}",
                default => "§r§7{$key}: §e{$sine}{$value}",
            };

            if ('damage' === $key) {
                $this->damage += $value;
            }

            $lore[] = $formatted;
        }

        foreach ($this->getDescription() as $line) {
            $lore[] = $line;
        }

        $enchantmentNames = [];
        foreach ($this->getEnchantments() as $enchantment) {
            $type = $enchantment->getType();
            if ($type instanceof FrostEnchantment) {
                $enchantmentNames[] = TextFormat::RESET.TextFormat::BLUE.$type->getName().' '.Utils::roman($enchantment->getLevel())."\n".implode("\n", $type->getDescription($enchantment->getLevel()));
            }
        }

        if (!empty($enchantmentNames)) {
            $lore[] = implode(', ', $enchantmentNames);
            $lore[] = ' ';
        }

        $this->setLore($lore);
    }

    public function getItemName(): string
    {
        return $this->getVanillaName();
    }

    public function getMaxStackSize(): int
    {
        return 1;
    }

    public function getFuelTime(): int
    {
        return 200;
    }

    public function isReforgeable(): bool
    {
        return true;
    }

    public function isAuctionble(): bool
    {
        return true;
    }

    public function onReleaseUsing(Player $player, array &$returnedItems): ItemUseResult
    {
        $arrow = VanillaItems::ARROW();
        // TODO: Quiver bag support: https://wiki.hypixel.net/Quiver
        $inventory = match (true) {
            $player->getOffHandInventory()->contains($arrow) => $player->getOffHandInventory(),
            $player->getInventory()->contains($arrow) => $player->getInventory(),
            default => null
        };

        if ($player->hasFiniteResources() && null === $inventory) {
            return ItemUseResult::FAIL;
        }

        $location = $player->getLocation();

        $diff = $player->getItemUseDuration();
        $p = $diff / 20;
        $baseForce = \min((($p ** 2) + $p * 2) / 3, 1);

        $entity = new FrostArrow(Location::fromObject(
            $player->getEyePos(),
            $player->getWorld(),
            ($location->yaw > 180 ? 360 : 0) - $location->yaw,
            -$location->pitch
        ), $player, null, 30);

        $entity->setMotion($player->getDirectionVector());

        $infinity = $this->hasEnchantment(VanillaEnchantments::INFINITY());
        if ($infinity) {
            $entity->setPickupMode(ArrowEntity::PICKUP_CREATIVE);
        }
        if (($punchLevel = $this->getEnchantmentLevel(VanillaEnchantments::PUNCH())) > 0) {
            $entity->setPunchKnockback($punchLevel);
        }
        if (($powerLevel = $this->getEnchantmentLevel(VanillaEnchantments::POWER())) > 0) {
            $entity->setBaseDamage($entity->getBaseDamage() + (($powerLevel + 1) / 2));
        }
        if ($this->hasEnchantment(VanillaEnchantments::FLAME())) {
            $entity->setOnFire(\intdiv($entity->getFireTicks(), 20) + 100);
        }
        $ev = new EntityShootBowEvent($player, $this, $entity, $baseForce * 3);

        if ($baseForce < 0.1 || $diff < 5 || $player->isSpectator()) {
            $ev->cancel();
        }

        $ev->call();

        $entity = $ev->getProjectile(); // This might have been changed by plugins

        if ($ev->isCancelled()) {
            $entity->flagForDespawn();

            return ItemUseResult::FAIL;
        }

        $entity->setMotion($entity->getMotion()->multiply($ev->getForce()));

        if ($entity instanceof Projectile) {
            $projectileEv = new ProjectileLaunchEvent($entity);
            $projectileEv->call();
            if ($projectileEv->isCancelled()) {
                $ev->getProjectile()->flagForDespawn();

                return ItemUseResult::FAIL;
            }

            $ev->getProjectile()->spawnToAll();
            $location->getWorld()->addSound($location, new BowShootSound());
        } else {
            $entity->spawnToAll();
        }

        if ($player->hasFiniteResources()) {
            if (!$infinity) { // TODO: tipped arrows are still consumed when Infinity is applied
                $inventory?->removeItem($arrow);
            }
        }

        return ItemUseResult::SUCCESS;
    }

    public function canStartUsingItem(Player $player): bool
    {
        return !$player->hasFiniteResources() || $player->getOffHandInventory()->contains($arrow = VanillaItems::ARROW()) || $player->getInventory()->contains($arrow);
    }
}
