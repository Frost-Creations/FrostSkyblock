<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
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

namespace FrostNetwork\SkyblockCore\entitys\slayer\zombie;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\FloatGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\MeleeAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Monster;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

abstract class SlayerZombieEntity extends Monster
{
    private const TAG_OWNER_UUID = 'SlayerOwnerUUID';
    private const TAG_SLAYER_TIER = 'SlayerTier';

    protected ?string $ownerUuid = null;
    protected int $slayerTier = 1;
    protected int $spawnTime = 0;

    public static function getNetworkTypeId(): string
    {
        return EntityIds::ZOMBIE;
    }

    public function getOwnerUuid(): ?string
    {
        return $this->ownerUuid;
    }

    public function setOwnerUuid(?string $uuid): void
    {
        $this->ownerUuid = $uuid;
    }

    public function getSlayerTier(): int
    {
        return $this->slayerTier;
    }

    public function setSlayerTier(int $tier): void
    {
        $this->slayerTier = $tier;
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.28;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.9, 0.6, 1.71);
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();
        if (null !== $this->ownerUuid) {
            $nbt->setString(self::TAG_OWNER_UUID, $this->ownerUuid);
        }
        $nbt->setInt(self::TAG_SLAYER_TIER, $this->slayerTier);

        return $nbt;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->ownerUuid = $nbt->getString(self::TAG_OWNER_UUID, '');
        if ('' === $this->ownerUuid) {
            $this->ownerUuid = null;
        }

        $this->slayerTier = $nbt->getInt(self::TAG_SLAYER_TIER, 1);
        $this->spawnTime = time();

        $this->setNameTagAlwaysVisible(true);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(0, new FloatGoal($this));
        $this->goalSelector->addGoal(2, new MeleeAttackGoal($this, 1.2, true));
        $this->goalSelector->addGoal(8, new RandomLookAroundGoal($this));

        $this->targetSelector->addGoal(1, new NearestAttackableGoal(
            $this,
            FrostPlayer::class,
            10,
            true
        ));
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        if ($this->spawnTime > 0 && (time() - $this->spawnTime >= 180) && !$this->isClosed()) {
            if (null !== $this->ownerUuid) {
                foreach (\pocketmine\Server::getInstance()->getOnlinePlayers() as $p) {
                    if ($p instanceof FrostPlayer && $p->getUniqueId()->toString() === $this->ownerUuid) {
                        $p->sendMessage('§c§lSLAYER QUEST FAILED! §r§c3 minutes passed without defeating the boss.');
                        $p->getSession()->cancelActiveSlayerQuest();
                        $p->getSession()->saveSlayer();

                        break;
                    }
                }
            }
            $this->flagForDespawn();

            return $hasUpdate;
        }

        if (0 === $this->ticksLived % 10) {
            $this->updateSlayerNameTag();
        }

        return $hasUpdate;
    }

    protected function updateSlayerNameTag(): void
    {
        $healthFormatted = number_format((int) $this->getHealth());
        $maxHealthFormatted = number_format((int) $this->getMaxHealth());

        $tag = "§c☠ §l{$this->getName()}§r §a{$healthFormatted}§f/§a{$maxHealthFormatted}§c❤";
        $this->setNameTag($tag);
    }
}
