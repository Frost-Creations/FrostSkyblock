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

namespace FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\golem;

use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\LookAtEntityGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\MeleeAttackGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\MoveTowardsTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\OfferFlowerGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomLookAroundGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\RandomStrollGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\HurtByTargetGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\target\NearestAttackableGoal;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Creeper;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Enemy;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\NeutralMob;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\NeutralMobTrait;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\pattern\BlockPattern;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\pattern\BlockPatternBuilder;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\IronGolemCrackSound;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\IronGolemRepairSound;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\ThrowSound;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living as PMLiving;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\VanillaItems;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\EntityEventBroadcaster;
use pocketmine\network\mcpe\NetworkBroadcastUtils;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\player\Player;

class IronGolem extends Golem implements NeutralMob
{
    use NeutralMobTrait;

    public const MIN_ANGER_TIME = 20;
    public const MAX_ANGER_TIME = 40;

    private const COMPONENT_GROUP_PLAYER_CREATED = 'minecraft:player_created';
    private const COMPONENT_GROUP_VILLAGE_CREATED = 'minecraft:village_created';

    protected float $stepHeight = 1;

    protected bool $createdByPlayer = false;

    private static BlockPattern $spawnPattern;

    private int $remainingAngerTime = 0;

    public static function getSpawnPattern(): BlockPattern
    {
        if (!isset(self::$spawnPattern)) {
            self::$spawnPattern = BlockPatternBuilder::start()
                ->aisle([
                    '*O*',
                    '###',
                    '*#*',
                ])
                ->where(
                    'O',
                    fn (Block $block) => ($id = $block->getTypeId()) === BlockTypeIds::CARVED_PUMPKIN
                    || BlockTypeIds::LIT_PUMPKIN === $id
                    || BlockTypeIds::PUMPKIN === $id
                )
                ->where('*', fn (Block $block) => BlockTypeIds::AIR === $block->getTypeId())
                ->where('#', fn (Block $block) => BlockTypeIds::IRON === $block->getTypeId())
                ->build()
            ;
        }

        return self::$spawnPattern;
    }

    public static function getNetworkTypeId(): string
    {
        return EntityIds::IRON_GOLEM;
    }

    public function getName(): string
    {
        return 'IronGolem';
    }

    public function saveNBT(): CompoundTag
    {
        $this->componentGroups->add(
            $this->createdByPlayer
            ? self::COMPONENT_GROUP_PLAYER_CREATED : self::COMPONENT_GROUP_VILLAGE_CREATED
        );

        return parent::saveNBT();
    }

    public function getDefaultMovementSpeed(): float
    {
        return 0.25;
    }

    public function canBreathe(): bool
    {
        return true;
    }

    public function getXpDropAmount(): int
    {
        if ($this->hasBeenDamagedByPlayer()) {
            return 5;
        }

        return 0;
    }

    public function getDrops(): array
    {
        $drops = parent::getDrops();

        $drops[] = VanillaBlocks::POPPY()->asItem()->setCount(\mt_rand(0, 2));
        $drops[] = VanillaItems::IRON_INGOT()->setCount(\mt_rand(3, 5));

        return $drops;
    }

    public function isCreatedByPlayer(): bool
    {
        return $this->createdByPlayer;
    }

    public function setCreatedByPlayer(bool $value): void
    {
        $this->createdByPlayer = $value;
    }

    public function startAngerTimer(): void
    {
        $this->setRemainingAngerTime(\mt_rand(self::MIN_ANGER_TIME, self::MAX_ANGER_TIME));
    }

    public function getRemainingAngerTime(): int
    {
        return $this->remainingAngerTime;
    }

    public function setRemainingAngerTime(int $ticks): void
    {
        $this->remainingAngerTime = $ticks;
    }

    public function getCrackiness(): IronGolemCrackiness
    {
        return IronGolemCrackiness::fromHealthPercentage($this->getHealth() / $this->getMaxHealth());
    }

    public function doAttackAnimation(): void
    {
        parent::doAttackAnimation();

        $this->broadcastSound(new ThrowSound($this));
    }

    public function attack(EntityDamageEvent $source): void
    {
        $crackiness = $this->getCrackiness();

        parent::attack($source);

        if (!$source->isCancelled() && $crackiness !== $this->getCrackiness()) {
            $this->broadcastSound(new IronGolemCrackSound($this));
        }
    }

    public function setHealth(float $amount): void
    {
        parent::setHealth($amount);

        // We need to sync health for crackiness display
        NetworkBroadcastUtils::broadcastEntityEvent(
            $this->getViewers(),
            function (EntityEventBroadcaster $broadcaster, array $recipients): void {
                $broadcaster->syncAttributes($recipients, $this, [$this->healthAttr]);
            }
        );
    }

    public function onInteract(Player $player, Vector3 $clickPos): bool
    {
        $item = $player->getInventory()->getItemInHand();
        if (ItemTypeIds::IRON_INGOT === $item->getTypeId()
            && ($health = $this->getHealth()) < ($maxHealth = $this->getMaxHealth())
        ) {
            $this->setHealth(\min($health + 25, $maxHealth));
            EntityUtils::popItemInHand($player);

            $this->broadcastSound(new IronGolemRepairSound($this));
        }

        return parent::onInteract($player, $clickPos);
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(2.9, 1.4, 2.61);
    }

    protected function registerGoals(): void
    {
        $this->goalSelector->addGoal(1, new MeleeAttackGoal($this, 1, false));
        $this->goalSelector->addGoal(2, new MoveTowardsTargetGoal($this, 0.9, 32));
        $this->goalSelector->addGoal(4, new RandomStrollGoal($this, 0.6, 240));
        $this->goalSelector->addGoal(5, new OfferFlowerGoal($this));
        $this->goalSelector->addGoal(7, new LookAtEntityGoal($this, Player::class, 6));
        $this->goalSelector->addGoal(8, new RandomLookAroundGoal($this));
        // TODO: village related goals

        $this->targetSelector->addGoal(2, new HurtByTargetGoal($this));
        $this->targetSelector->addGoal(3, new NearestAttackableGoal(
            entity: $this,
            targetType: PMLiving::class,
            targetValidator: fn (PMLiving $e): bool => $this->isAngryAt($e) || ($e instanceof Enemy && !$e instanceof Creeper)
        ));
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $this->createdByPlayer = !$this->componentGroups->has(self::COMPONENT_GROUP_VILLAGE_CREATED);
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        // TODO!

        $properties->setGenericFlag(EntityMetadataFlags::ANGRY, $this->isAngry());
    }

    protected function initProperties(): void
    {
        parent::initProperties();

        $this->setMaxHealth(100);
        $this->setAttackDamage(15);
        $this->setKnockbackResistance(1);

        // TODO!
    }

    protected function calculateFallDamage(float $fallDistance): float
    {
        return 0;
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        $hasUpdate = parent::entityBaseTick($tickDiff);

        $this->updateAnger(true);

        return $hasUpdate;
    }

    // TODO: spawn rules code
}
