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

use FrostNetwork\SkyblockCore\entitys\minion\farmerMinion\FarmerHandler;
use FrostNetwork\SkyblockCore\entitys\minion\fishingMinion\FishingHandler;
use FrostNetwork\SkyblockCore\entitys\minion\foragingMinion\ForagingHandler;
use FrostNetwork\SkyblockCore\entitys\minion\minerMinion\MinerHandler;
use FrostNetwork\SkyblockCore\entitys\minion\slayer\SlayerHandler;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\inventory\SimpleInventory;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\AnimatePacket;

trait MinionTrait
{
    private const CONVERSATIONS = [
        ['Hey!', 'Hi!', "What's up?", 'Fine'],
        ['Bored?', 'Yeah.', 'Me too.', 'Same here'],
        ['Nice day!', 'Totally!', "Sun's shining.", 'Agreed'],
        ['Tired?', 'Exhausted.', 'Same.', 'Rest soon'],
        ['New upgrade?', 'Maybe.', 'Cool!', 'Exciting'],
        ['Boss coming?', 'Hope not.', 'Run!', 'Hide!'],
        ['Coffee?', 'Yes!', 'Me too.', 'Energized'],
        ['Done yet?', 'Almost.', 'Hurry up.', 'Patience'],
        ['Sing a song?', 'No.', 'Please?', 'Maybe later'],
        ['Dance?', 'No way.', 'Come on!', 'Not now'],
        ['Story time?', 'Okay.', 'Once upon a time...', 'Continue'],
        ['Joke?', 'Why?', 'Because!', 'Funny'],
        ['Movie night?', 'Yes!', 'What movie?', 'Action one'],
        ['Frost Network?', 'So cool!', 'Love it!', 'Best server'],
        ['Working hard?', 'Always.', 'For Frost!', 'Dedicated'],
        ['SkyBlock fun?', 'Yes!', 'Best game!', 'Addictive'],
        ['Upgrade time?', 'Soon.', 'Excited!', "Can't wait"],
        ['High five!', 'Slap!', 'Nice!', 'Cheers'],
        ['Teamwork?', 'Yes!', 'Together!', 'Stronger'],
        ['Motivated?', 'Always!', "Let's go!", 'Push on'],
        ['Break time?', 'Soon.', 'Relax!', 'Deserved'],
    ];
    protected bool $perfectLocation = true;
    protected bool $inventoryFull = false;
    protected string $fuel = 'Null';
    protected string $customskin = 'Null';

    private CompoundTag $Info;
    private int $Level = 1;
    private int $lastTime = 0;
    private ?SimpleInventory $Inv = null;
    private array $Upgrades = ['Null', 'Null', 'Null'];
    private int $currentTick = 0;
    private string $skinID = '';
    private ?SimpleInventory $ChestInv = null;
    private bool $isTalking = false;

    public function lookDealy(): void
    {
        Utils::executeLater(function (): void {
            if ($this->isClosed()) {
                return;
            }

            $pos = $this->getPosition();
            $world = $pos?->getWorld();

            if (null !== $pos && null !== $world && $world->isLoaded()) {
                $this->lookAt(new Vector3($pos->x, $pos->y, $pos->z - 1));
                $this->swingArm();
                $this->getInventory()?->setItemInHand(VanillaItems::AIR());
            }
        }, 60);
    }

    public function getLastSave(): int
    {
        return $this->lastTime;
    }

    public function lookAt(Vector3 $target): void
    {
        $horizontal = sqrt(($target->x - $this->location->x) ** 2 + ($target->z - $this->location->z) ** 2);
        $vertical = $target->y - ($this->location->y + $this->getEyeHeight() - 0.8);
        $pitch = -atan2($vertical, $horizontal) / M_PI * 180.0;

        $xDist = $target->x - $this->location->x;
        $zDist = $target->z - $this->location->z;

        $yaw = atan2($zDist, $xDist) / M_PI * 180.0 - 90.0;
        if ($yaw < 0.0) {
            $yaw += 360.0;
        }

        $this->setRotation($yaw, $pitch);
    }

    public function swingArm(): void
    {
        $pk = AnimatePacket::create($this->getId(), AnimatePacket::ACTION_SWING_ARM);
        $this->getWorld()->broadcastPacketToViewers($this->getPosition(), $pk);
    }

    public function getMinionInventory(): ?SimpleInventory
    {
        return $this->Inv;
    }

    public function getType(): string
    {
        return $this->Info->getString('Type');
    }

    public function setLevel(int $level): void
    {
        $this->Level = $level;
    }

    public function setUpgrade(string $upgrade, int $num): void
    {
        $upgrades = $this->getUpgrades();

        switch ($num) {
            case 1:
                $this->Upgrades = [$upgrade, $upgrades[1] ?? 'Null', $upgrades[2] ?? 'Null'];

                break;

            case 2:
                $this->Upgrades = [$upgrades[0] ?? 'Null', $upgrade, $upgrades[2] ?? 'Null'];

                break;

            default:
                // fallback: no change
                break;
        }
    }

    public function hasUpgrade(Item $upgrade): bool
    {
        $upgrades = $this->getUpgrades();

        foreach ([0, 1] as $slot) {
            $itemDecode = Utils::safeDecode($upgrades[$slot] ?? null);

            if ('null' === $itemDecode || null === $itemDecode) {
                continue;
            }

            if ($upgrade->getStateId() === $itemDecode->getStateId()) {
                return true;
            }
        }

        return false;
    }

    public function getFuel(): string
    {
        return $this->fuel;
    }

    public function hasFuel(): bool
    {
        return 'Null' !== $this->fuel;
    }

    public function hasCustomskin(): bool
    {
        return 'Null' !== $this->customskin;
    }

    public function getCustomskin(): string
    {
        return $this->customskin;
    }

    public function reduceFuel(int $seconds): bool
    {
        if ($this->hasFuel()) {
            $item = Utils::safeDecode($this->fuel);
            $match = preg_replace('/§[a-f0-9klmnor]/i', '', $item->getName());

            $defaultDuration = match ($match) {
                'Coal' => 1800,
                'Coal Block' => 18000,
                'Enchanted Coal' => 24 * 3600,
                'Enchanted CharCoal' => 36 * 3600,
                'Enchanted Lava Bucket' => -0,
                default => 0,
            };

            if (-0 === $defaultDuration) {
                return true;
            }

            $newDuration = $item->getNamedTag()->getInt('duration', $defaultDuration) - $seconds;
            $item->getNamedTag()->setInt('duration', $newDuration);
            $this->fuel = Utils::encodeSingleItemToB64($item);

            if ($newDuration <= 0) {
                if (0 !== $item->setCount($item->getCount() - 1)) {
                    $this->fuel = Utils::encodeSingleItemToB64($item->setCount($item->getCount() - 1));
                } else {
                    $this->fuel = 'Null';
                }
                if ($newDuration < 0) {
                    $this->reduceFuel(abs($newDuration));
                }
            }
        }

        return true;
    }

    public function getTargetId(): string
    {
        return $this->Info->getString('TargetId');
    }

    public function getUpgrades(): array
    {
        return $this->Upgrades;
    }

    public function getLevel(): int
    {
        return $this->Level;
    }

    public function getSkinID(): string
    {
        return $this->skinID;
    }

    public function getName(): string
    {
        return 'Minion';
    }

    public function isLocationPerfect(): bool
    {
        return $this->perfectLocation;
    }

    public function setLocationPerfect(bool $value): void
    {
        $this->perfectLocation = $value;

        if (false === $value) {
            $this->setNameTag("§cThis location isn't perfect! ");
            $this->setNameTagAlwaysVisible(true);

            return;
        }

        $this->setNameTag('');
        $this->setNameTagAlwaysVisible(false);
    }

    public function isInventoryFull(): bool
    {
        return $this->inventoryFull;
    }

    public function setInventoryFull(bool $inventoryFull): void
    {
        $this->inventoryFull = $inventoryFull;

        if (true === $inventoryFull) {
            $this->setNameTag('§cMinion inventory is full! ');
            $this->setNameTagAlwaysVisible(true);

            return;
        }

        $this->setNameTag('');
        $this->setNameTagAlwaysVisible(false);
    }

    public function getSpeedInSeconds(?int $needLevel = null): int
    {
        $level = $needLevel ?? $this->getLevel();
        $speed = (int) $this->getHandler()::getSpeed($this->getTargetId(), $level);

        if ($this->hasFuel()) {
            $item = Utils::safeDecode($this->fuel);
            $match = preg_replace('/§[a-f0-9klmnor]/i', '', $item->getName());

            $modified = match ($match) {
                'Coal' => $speed * 0.95,
                'Coal Block' => $speed * 0.95,
                'Enchanted Coal' => $speed * 0.90,
                'Enchanted CharCoal' => $speed * 0.80,
                'Enchanted Lava Bucket' => $speed * 0.75,
                default => $speed,
            };

            return (int) $modified;
        }

        return $speed;
    }

    public function getSpeedInTicks(): int
    {
        return $this->getSpeedInSeconds() * 20;
    }

    public function addFuel(Item $item): void
    {
        if (!$this->hasFuel()) {
            $this->fuel = Utils::encodeSingleItemToB64($item);
        }
    }

    public function addCustomSkin(Item $item): void
    {
        $this->customskin = Utils::encodeSingleItemToB64($item);
    }

    public function removeCustomSkin(): void
    {
        $this->customskin = 'Null';
    }

    public static function getStorageSizeByLevel(int $level): int
    {
        return [
            1 => 2,
            2 => 3,
            3 => 4,
            4 => 6,
            5 => 8,
            6 => 9,
            7 => 10,
            8 => 12,
            9 => 13,
            10 => 14,
            11 => 15,
        ][$level] ?? 0;
    }

    public function canBeMovedByCurrents(): bool
    {
        return false;
    }

    public function getHandler(): ?string
    {
        return match ($this->getType()) {
            'Miner' => MinerHandler::class,
            'Farmer' => FarmerHandler::class,
            'Foraging' => ForagingHandler::class,
            'Fishing' => FishingHandler::class,
            'Slayer' => SlayerHandler::class,
            default => null,
        };
    }

    protected function move(float $dx, float $dy, float $dz): void
    {
        // movement disabled for minions
    }
}
