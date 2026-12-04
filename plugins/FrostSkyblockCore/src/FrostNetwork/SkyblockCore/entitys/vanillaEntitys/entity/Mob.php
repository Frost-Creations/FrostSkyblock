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
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\skills\CombatSkill;
use FrostNetwork\SkyblockCore\api\TimingsAPI;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\control\JumpControl;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\control\LookControl;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\control\MoveControl;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\goal\GoalSelector;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\navigation\GroundPathNavigation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\navigation\PathNavigation;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\ai\sensing\Sensing;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Monster;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\Settings;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\sound\MobWarningSound;
use FrostNetwork\SkyblockCore\events\entity\EntityAttackPlayer;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\items\CustomItemIds;
use FrostNetwork\SkyblockCore\utils\EntityUtils;
use IvanCraft623\Pathfinder\BlockPathType;
use IvanCraft623\Pathfinder\BlockPathTypeCostMap;
use pocketmine\color\Color;
use pocketmine\entity\animation\ArmSwingAnimation;
use pocketmine\entity\Attribute;
use pocketmine\entity\AttributeFactory;
use pocketmine\entity\Entity;
use pocketmine\event\entity\EntityDeathEvent;
use pocketmine\item\Releasable;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataCollection;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\utils\AssumptionFailedError;
use pocketmine\world\particle\DustParticle;

abstract class Mob extends Living
{
    // TODO!

    private const TAG_PERSISTENT = 'Persistent'; // TAG_Byte
    private const TAG_LEVEL = 'Level'; // TAG_Int

    protected int $level = 1;
    protected float $baseHealth = 100.0;
    protected float $baseAttackDamage = 15.0;

    protected PathNavigation $navigation;

    protected LookControl $lookControl;

    protected MoveControl $moveControl;

    protected JumpControl $jumpControl;

    protected GoalSelector $goalSelector;

    protected GoalSelector $targetSelector;

    protected Sensing $sensing;

    protected BlockPathTypeCostMap $pathTypeCostMap;

    protected float $forwardSpeed = 0;

    protected float $upwardSpeed = 0;

    protected float $sidewaysSpeed = 0;

    protected Vector3 $restrictCenter;

    protected float $restrictRadius = -1;

    protected bool $aggressive = false;

    protected bool $isPersistent = false;

    protected Attribute $attackDamageAttr;

    protected Attribute $attackKnockbackAttr;

    protected Attribute $followRangeAttr;

    public function getSettings(): Settings
    {
        return Settings::getSettings($this->getWorld()->getFolderName());
    }

    public function saveNBT(): CompoundTag
    {
        $nbt = parent::saveNBT();

        $nbt->setByte(self::TAG_PERSISTENT, $this->isPersistent ? 1 : 0);
        $nbt->setInt(self::TAG_LEVEL, $this->level);

        return $nbt;
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function setLevel(int $level): void
    {
        $this->level = \max(1, $level);
        $this->updateStatsForLevel();
    }

    public function createNavigation(): PathNavigation
    {
        return new GroundPathNavigation($this);
    }

    public function getLookControl(): LookControl
    {
        return $this->lookControl;
    }

    public function getMoveControl(): MoveControl
    {
        return $this->moveControl;
    }

    public function getJumpControl(): JumpControl
    {
        return $this->jumpControl;
    }

    public function getNavigation(): PathNavigation
    {
        return $this->navigation;
    }

    public function getSensing(): Sensing
    {
        return $this->sensing;
    }

    public function getMobType(): MobType
    {
        return MobType::UNDEFINED();
    }

    public function getMobCategory(): MobCategory
    {
        return MobCategory::CREATURE();
    }

    public function setForwardSpeed(float $forwardSpeed): void
    {
        $this->forwardSpeed = $forwardSpeed;
    }

    public function setUpwardSpeed(float $upwardSpeed): void
    {
        $this->upwardSpeed = $upwardSpeed;
    }

    public function setSidewaysSpeed(float $sidewaysSpeed): void
    {
        $this->sidewaysSpeed = $sidewaysSpeed;
    }

    public function getMaxPitchRot(): int
    {
        return 40;
    }

    public function getMaxYawRot(): int
    {
        return 75;
    }

    public function getRotSpeed(): int
    {
        return 10;
    }

    public function getAmbientSoundInterval(): float
    {
        return 8;
    }

    public function getAmbientSoundIntervalRange(): float
    {
        return 16;
    }

    public function getLifeTime(): int
    {
        return $this->ticksLived;
    }

    /**
     * Returns maximun time in ticks that this entity can live or -1 if undefined.
     */
    public function getMaxLifeTime(): int
    {
        return -1;
    }

    public function getAttackDamage(): float
    {
        return $this->attackDamageAttr->getValue();
    }

    public function setAttackDamage(float $damage): void
    {
        $this->attackDamageAttr->setValue($damage);
    }

    public function getAttackKnockback(): float
    {
        return $this->attackKnockbackAttr->getValue();
    }

    public function setAttackKnockback(float $kb): void
    {
        $this->attackKnockbackAttr->setValue($kb);
    }

    public function getFollowRange(): float
    {
        return $this->followRangeAttr->getValue();
    }

    public function setFollowRange(float $range): void
    {
        $this->followRangeAttr->setValue($range);
    }

    public function getMaxFallDistance(): int
    {
        $defaultMax = parent::getMaxFallDistance();
        if (null === $this->targetId) {
            return $defaultMax;
        }

        $maxFallDistance = (int) ($this->getHealth() - $this->getMaxHealth() / 3);
        $maxFallDistance -= (3 - $this->getWorld()->getDifficulty()) * 4;

        return \max(0, $maxFallDistance + $defaultMax);
    }

    /**
     * Sets whether this entity is forced to not despawn naturally.
     *
     * @return $this
     */
    public function setPersistent(bool $value = true): self
    {
        $this->isPersistent = $value;

        return $this;
    }

    /**
     * Returns whether this entity is forced to not despawn naturally.
     */
    public function isPersistent(): bool
    {
        return $this->isPersistent;
    }

    /**
     * Returns whether this entity cannot despawn naturally.
     */
    public function isPersistenceRequired(): bool
    {
        // TODO: check if is passenger
        return $this->isPersistent() || '' !== $this->getNameTag();
    }

    public function shouldDespawnInPeaceful(): bool
    {
        return false;
    }

    public function shouldDespawnWhenFarAway(float $distanceSquared): bool
    {
        return true;
    }

    public function tickAi(): void
    {
        ++$this->noActionTime;

        $this->sensing->tick();

        TimingsAPI::$goalSelector->startTiming();

        $n = $this->ticksLived + $this->getId();
        if (0 !== $n % 2 && !$this->justCreated) {
            $this->targetSelector->tickRunningGoals(false);
            $this->goalSelector->tickRunningGoals(false);
        } else {
            $this->targetSelector->tick();
            $this->goalSelector->tick();
        }

        TimingsAPI::$goalSelector->stopTiming();

        TimingsAPI::$navigation->startTiming();

        if ($this->isClosed()) {
            return;
        }

        $this->navigation->tick();
        TimingsAPI::$navigation->stopTiming();

        $this->moveControl->tick();
        $this->lookControl->tick();
        $this->jumpControl->tick();

        // Movement update
        $this->sidewaysSpeed *= 0.98;
        $this->forwardSpeed *= 0.98;
        $this->travel(new Vector3($this->sidewaysSpeed, $this->upwardSpeed, $this->forwardSpeed));
    }

    public function travel(Vector3 $movementInput): void
    {
        // TODO: More complex movement suff :P
        $motion = EntityUtils::movementInputToMotion($movementInput, $this->location->yaw, $this->getMovementSpeed());

        // Climb stuff
        if ($this->isCollidedHorizontally && $this->onClimbable()) {
            $motion->y = 0.2 - $this->motion->y;
        }

        $this->addMotion($motion->x, $motion->y, $motion->z);
    }

    public function getPathTypeCostMap(): BlockPathTypeCostMap
    {
        if (!isset($this->pathTypeCostMap)) {
            $this->pathTypeCostMap = new BlockPathTypeCostMap();
        }

        return $this->pathTypeCostMap;
    }

    public function getPathfindingMalus(BlockPathType $pathType): float
    {
        return $this->getPathTypeCostMap()->getPathfindingMalus($pathType);
    }

    public function setPathfindingMalus(BlockPathType $pathType, float $malus): void
    {
        $this->getPathTypeCostMap()->setPathfindingMalus($pathType, $malus);
    }

    public function canUseReleasable(Releasable $item): bool
    {
        return false;
    }

    public function isWithinRestriction(?Vector3 $pos = null): bool
    {
        $pos ??= $this->location;
        if (-1.0 === $this->restrictRadius) {
            return true;
        }

        return $this->restrictCenter->distanceSquared($pos) < ($this->restrictRadius ** 2);
    }

    public function restrictTo(Vector3 $center, float $radius): void
    {
        $this->restrictCenter = $center;
        $this->restrictRadius = $radius;
    }

    public function getRestrictCenter(): Vector3
    {
        if (!isset($this->restrictCenter)) {
            $this->restrictCenter = Vector3::zero();
        }

        return $this->restrictCenter;
    }

    public function getRestrictRadius(): float
    {
        return $this->restrictRadius;
    }

    public function clearRestriction(): void
    {
        $this->restrictRadius = -1;
    }

    public function hasRestriction(): bool
    {
        return -1.0 !== $this->restrictRadius;
    }

    public function isAggressive(): bool
    {
        return $this->aggressive;
    }

    public function setAggressive(bool $aggressive = true): void
    {
        $this->aggressive = $aggressive;
    }

    public function getPerceivedDistanceSqrForMeleeAttack(Entity $target): float
    {
        return $this->location->distanceSquared($target->getPosition());
    }

    public function doAttackAnimation(): void
    {
        $this->broadcastAnimation(new ArmSwingAnimation($this));
    }

    /**
     * Attacks the given entity with the currently-held item.
     * TODO: make a PR that implements this un PM core.
     *
     * @return bool if the entity was dealt damage
     */
    public function attackEntity(Entity $entity): bool
    {
        if (!$entity->isAlive()) {
            return false;
        }

        if (!$entity instanceof FrostPlayer) {
            return false;
        }

        if ($entity->isCreative()) {
            return false;
        }

        $heldItem = $this->inventory->getItemInHand();
        $itemAttackPoints = $heldItem->getAttackPoints();
        $attackPoints = $this->getAttackDamage();
        $baseDamage = $itemAttackPoints <= 1 ? $attackPoints : $attackPoints + $itemAttackPoints;

        $event = new EntityAttackPlayer($this, $entity, $baseDamage);
        $event->call();

        $this->doAttackAnimation();

        if ($this->isOnFire()) {
            $entity->setOnFire(8);
        }

        return true;
    }

    public function onDeath(): void
    {
        $ev = new EntityDeathEvent($this, $this->getDrops(), $this->getXpDropAmount());
        $ev->call();

        $player = $this->lastDamager;
        $this->startDeathAnimation();

        if (null === $player) {
            return;
        }

        if ($player instanceof FrostPlayer && $player->getSession()->hasAccessory(API::getItem(CustomItemIds::SCAVENGER_TALISMAN))) {
            $level = $this->getLevel();
            $coinsToAdd = 0.5 * $level;
            EconomyAPI::addMoney($player, $coinsToAdd, 'Scavenger Talisman Reward');
        }

        foreach ($ev->getDrops() as $item) {
            if ($item instanceof Coins || !is_null($item->getNamedTag()->getTag('value'))) {
                $namedTag = $item->getNamedTag();
                $namedTag->setString('dropper', $player->getCurrentProfileID());
                $item->setNamedTag($namedTag);

                $this->getWorld()->dropItem($this->location, $item);
            } elseif ($player->getSession()->getAutoInv()) {
                API::giveItemsToPlayer($player, $item);
                $player->getXpManager()->addXp($ev->getXpDropAmount());
            } else {
                $namedTag = $item->getNamedTag();
                $namedTag->setString('dropper', $player->getCurrentProfileID());
                $item->setNamedTag($namedTag);

                $this->getWorld()->dropItem($this->location, $item);
                $this->getWorld()->dropExperience($this->location, $ev->getXpDropAmount());
            }
        }

        $player->getSession()->increaseSkillXp(CombatSkill::id(), $ev->getXpDropAmount());
    }

    public function performRangedAttack(Entity $target, float $force): void {}

    public function canStandAt(Vector3 $pos): bool
    {
        $world = $this->getWorld();

        $below = $world->getBlock($pos->down());
        if (!$below->isSolid()) {
            return false;
        }

        $diff = $this->location->subtractVector($pos);

        return 0 === \count($world->getCollisionBlocks($this->boundingBox->addCoord($diff->x, $diff->y, $diff->z), true));
    }

    public function onRandomTeleport(Vector3 $from, Vector3 $to): void {}

    public function setTargetEntity(?Entity $target): void
    {
        if (null !== $target && $target->getId() !== $this->targetId) {
            $this->broadcastSound(new MobWarningSound($this));
        }

        parent::setTargetEntity($target);
    }

    public function teleport(Vector3 $pos, ?float $yaw = null, ?float $pitch = null): bool
    {
        if (parent::teleport($pos, $yaw, $pitch)) {
            $this->navigation->stop();

            return true;
        }

        return false;
    }

    public function onEat(): void {}

    public function onLightningBoltHit(): bool
    {
        return false;
    }

    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        if ($this->getSettings()->isDebugModeEnabled()) {
            $this->setNameTagVisible(true);
            $this->setNameTagAlwaysVisible(true);
        }

        $this->isPersistent = 0 !== $nbt->getByte(self::TAG_PERSISTENT, 0);
        $this->level = $nbt->getInt(self::TAG_LEVEL, $this->generateRandomLevel());
        $this->updateStatsForLevel();
        $this->initProperties();

        $this->goalSelector = new GoalSelector();
        $this->targetSelector = new GoalSelector();
        $this->lookControl = new LookControl($this);
        $this->moveControl = new MoveControl($this);
        $this->jumpControl = new JumpControl($this);
        $this->navigation = $this->createNavigation();
        $this->sensing = new Sensing($this);

        $this->registerGoals();
    }

    protected function initProperties(): void
    {
        $this->setMovementSpeed($this->getDefaultMovementSpeed());
        $this->setNameTagAlwaysVisible(true);
    }

    protected function registerGoals(): void {}

    protected function addAttributes(): void
    {
        parent::addAttributes();

        $this->attributeMap->add($this->attackDamageAttr = AttributeFactory::getInstance()->mustGet(Attribute::ATTACK_DAMAGE));
        $this->attributeMap->add($this->attackKnockbackAttr = AttributeFactory::getInstance()->mustGet(CustomAttributes::ATTACK_KNOCKBACK));

        $this->followRangeAttr = $this->attributeMap->get(Attribute::FOLLOW_RANGE) ?? throw new AssumptionFailedError('Follow range attribute is null');
    }

    protected function entityBaseTick(int $tickDiff = 1): bool
    {
        TimingsAPI::$entityAiTick->startTiming();
        $this->tickAi();
        TimingsAPI::$entityAiTick->stopTiming();

        $hasUpdate = parent::entityBaseTick($tickDiff);

        if (0 === $this->ticksLived % 10) {
            $health = number_format($this->getHealth());
            $maxHealth = number_format($this->getMaxHealth());

            if ($this instanceof Monster) {
                $nameTag = '§8[§7Lv '.$this->level.'§8] §c '.$this->getName()." §a{$health}§f/§a{$maxHealth}";
                $this->setNameTag($nameTag);
            }

            if ($this->getSettings()->isDebugModeEnabled()) {
                $path = $this->navigation->getPath();
                if (null !== $path) {
                    $world = $this->getWorld();
                    foreach ($path->getNodes() as $node) {
                        $world->addParticle($node->add(0.5, 0.5, 0.5), new DustParticle(new Color(255, 0, 0))); // red particle
                    }
                }
            }
        }

        // TODO: leash check

        /*if ($this->ticksLived % 5 === 0) {
            $this->updateControlFlags();
            $hasUpdate = true;
        }*/

        return $hasUpdate;
    }

    /**
     * @return string[]
     */
    protected function getCurrentDebugInfo(): array
    {
        $data = [];
        foreach ($this->goalSelector->getRunningGoals() as $wrappedGoal) {
            $goalInfo = $wrappedGoal->getCurrentDebugInfo();
            $data[] = \basename(\str_replace('\\', '/', $wrappedGoal->getGoal()::class)).(
                null === $goalInfo
                ? '' : ' ('.$goalInfo.')'
            );
        }

        return $data;
    }

    protected function onClimbable(): bool
    {
        return false;
    }

    protected function updateControlFlags(): void
    {
        // TODO!
    }

    protected function syncNetworkData(EntityMetadataCollection $properties): void
    {
        parent::syncNetworkData($properties);

        $properties->setFloat(EntityMetadataProperties::AMBIENT_SOUND_INTERVAL_MIN, $this->getAmbientSoundInterval());
        $properties->setFloat(EntityMetadataProperties::AMBIENT_SOUND_INTERVAL_RANGE, $this->getAmbientSoundIntervalRange());
        $properties->setString(EntityMetadataProperties::AMBIENT_SOUND_EVENT, 'ambient');
    }

    protected function destroyCycles(): void
    {
        unset(
            $this->goalSelector,
            $this->targetSelector,
            $this->lookControl,
            $this->moveControl,
            $this->jumpControl,
            $this->navigation,
            $this->sensing,
        );

        parent::destroyCycles();
    }

    private function generateRandomLevel(): int
    {
        $random = $this->getRandom();
        $rand = $random->nextFloat();

        if ($rand < 0.95) {
            return 1;
        }
        if ($rand < 0.99) {
            return $random->nextBoundedInt(4) + 2;
        }
        if ($rand < 0.995) {
            return $random->nextBoundedInt(5) + 6;
        }

        return $random->nextBoundedInt(5) + 11;
    }

    private function updateStatsForLevel(): void
    {
        $healthMultiplier = 1 + ($this->level - 1) * 0.05;
        $damageMultiplier = 1 + ($this->level - 1) * 0.05;

        $newMaxHealth = (int) ($this->baseHealth * $healthMultiplier);
        $this->setMaxHealth($newMaxHealth);
        $this->setHealth($newMaxHealth);
        $this->setAttackDamage($this->baseAttackDamage * $damageMultiplier);

        $this->networkPropertiesDirty = true;
    }
}
