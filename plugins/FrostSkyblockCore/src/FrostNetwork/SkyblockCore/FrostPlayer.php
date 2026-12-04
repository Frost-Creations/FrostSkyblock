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

namespace FrostNetwork\SkyblockCore;

use FrostNetwork\SkyblockCore\api\API;
use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\CustomSurvivalBlockBreakAPI;
use FrostNetwork\SkyblockCore\api\EconomyAPI;
use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\ProfileAPI;
use FrostNetwork\SkyblockCore\entitys\vanillaEntitys\entity\monster\Monster;
use FrostNetwork\SkyblockCore\sessions\PlayerSessions\cooldownSession;
use FrostNetwork\SkyblockCore\sessions\ProfileSessions\ProfileSession;
use FrostNetwork\SkyblockCore\sessions\Session;
use FrostNetwork\SkyblockCore\sessions\SessionLanguageData;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\entity\animation\ArmSwingAnimation;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\lang\Translatable;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\ToastRequestPacket;
use pocketmine\player\chat\StandardChatFormatter;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\timings\Timings;
use pocketmine\utils\TextFormat;
use pocketmine\world\sound\FireExtinguishSound;
use Random\RandomException;

class FrostPlayer extends Player
{
    use ProfileSession;
    use SessionLanguageData;
    use cooldownSession;

    /** Max length of a chat message (UTF-8 codepoints, not bytes) */
    private const MAX_CHAT_CHAR_LENGTH = 512;
    private const MAX_CHAT_BYTE_LENGTH = self::MAX_CHAT_CHAR_LENGTH * 4;

    public mixed $lastMove = null;
    public bool $nonChat = true;

    // @var Session|null
    private ?Session $session;

    private int $joinTime = 0;
    private int $recentPlayTime = 0;

    private ?CustomSurvivalBlockBreakAPI $customBlockBreakHandler = null;

    public function updateLoginTime(): void
    {
        $this->joinTime = time();
    }

    public function updateLogoutTime(): void
    {
        $this->updatePlayTime();

        $this->recentPlayTime = 0;
    }

    public function updatePlayTime(): void
    {
        $playTime = $this->getPlayTime($this->getCurrentProfileID());
        $playTime += time() - $this->joinTime - $this->recentPlayTime;
        $this->recentPlayTime += time() - $this->joinTime - $this->recentPlayTime;
        $this->setPlayTime($playTime);
    }

    /**
     * @throws \JsonException
     */
    public function setSession(string $id): void
    {
        $this->session = new Session($id, $this);
    }

    public function getSession(): Session
    {
        return $this->session;
    }

    /**
     * damagePlayer function.
     */
    public function damagePlayer(float $damage): void
    {
        if ($this->getSession()->isGodMode()) {
            return;
        }

        $this->doHitAnimation();
        $this->getSession()->setHealth($this->getSession()->getHealth() - $damage);

        if ($this->getSession()->getHealth() <= 0) {
            $world = $this->getWorld();
            $this->teleport($world->getSpawnLocation());
            $this->getSession()->setHealth($this->getSession()->getMaxHealth());

            if ($this->getSession()->hasBoosterCookie()) {
                $this->sendMessage('§a§lBOOSTER COOKIE! §r§7You kept all your coins on death due to your active Cookie Buff!');
            } else {
                $amount = ((float) 50 / 100) * EconomyAPI::getMoney($this);
                $this->sendMessage(str_replace('{amount}', (string) $amount, LanguageAPI::translate($this, 'player_die', ['{amount}' => $amount])));
                EconomyAPI::removeMoney($this, $amount, 'Player Die');
            }

            $this->despawnIslandEntities();

            Utils::executeLater(function (): void {
                Utils::playSound($this, 'random.anvil_land');
            }, 1);

            return;
        }
    }

    public function attackBlock(Vector3 $pos, int $face): bool
    {
        if ($pos->distanceSquared($this->location) > 10000) {
            return false; // TODO: maybe this should throw an exception instead?
        }

        $target = $this->getWorld()->getBlock($pos);

        $ev = new PlayerInteractEvent($this, $this->inventory->getItemInHand(), $target, null, $face, PlayerInteractEvent::LEFT_CLICK_BLOCK);
        if ($this->isSpectator()) {
            $ev->cancel();
        }
        $ev->call();
        if ($ev->isCancelled()) {
            return false;
        }
        $this->broadcastAnimation(new ArmSwingAnimation($this), $this->getViewers());
        if ($target->onAttack($this->inventory->getItemInHand(), $face, $this)) {
            return true;
        }

        $block = $target->getSide($face);
        if (BlockTypeIds::FIRE === $block->getTypeId()) {
            $this->getWorld()->setBlock($block->getPosition(), VanillaBlocks::AIR());
            $this->getWorld()->addSound($block->getPosition()->add(0.5, 0.5, 0.5), new FireExtinguishSound());

            return true;
        }

        if (!$this->isCreative() && !$block->getBreakInfo()->breaksInstantly()) {
            $this->customBlockBreakHandler = new CustomSurvivalBlockBreakAPI($this, $pos, $target, $face, 16);
        }

        return true;
    }

    public function onPostDisconnect(string|Translatable $reason, string|Translatable|null $quitMessage): void
    {
        parent::onPostDisconnect($reason, $quitMessage);
        $this->customBlockBreakHandler = null;
    }

    public function stopBreakBlock(Vector3 $pos): void
    {
        if (null !== $this->customBlockBreakHandler && $this->customBlockBreakHandler->getBlockPos()->distanceSquared($pos) < 0.0001) {
            $this->customBlockBreakHandler = null;
        }
    }

    public function continueBreakBlock(Vector3 $pos, int $face): void
    {
        if (null !== $this->customBlockBreakHandler && $this->customBlockBreakHandler->getBlockPos()->distanceSquared($pos) < 0.0001) {
            $this->customBlockBreakHandler->setTargetedFace($face);
        }
    }

    public function teleport(Vector3 $pos, ?float $yaw = null, ?float $pitch = null): bool
    {
        $this->customBlockBreakHandler = null;

        return parent::teleport($pos, $yaw, $pitch);
    }

    public function onUpdate(int $currentTick): bool
    {
        $tickDiff = $currentTick - $this->lastUpdate;

        if ($tickDiff <= 0) {
            return true;
        }

        $this->messageCounter = 2;

        $this->lastUpdate = $currentTick;

        if ($this->justCreated) {
            $this->onFirstUpdate($currentTick);
        }

        if (!$this->isAlive() && $this->spawned) {
            $this->onDeathUpdate($tickDiff);

            return true;
        }

        $this->timings->startTiming();

        if ($this->spawned) {
            Timings::$playerMove->startTiming();
            $this->processMostRecentMovements();
            $this->motion = Vector3::zero(); // TODO: HACK! (Fixes player knockback being messed up)
            if ($this->onGround) {
                $this->inAirTicks = 0;
            } else {
                $this->inAirTicks += $tickDiff;
            }
            Timings::$playerMove->stopTiming();

            Timings::$entityBaseTick->startTiming();
            $this->entityBaseTick($tickDiff);
            Timings::$entityBaseTick->stopTiming();

            if ($this->isCreative() && $this->fireTicks > 1) {
                $this->fireTicks = 1;
            }

            if (!$this->isSpectator() && $this->isAlive()) {
                Timings::$playerCheckNearEntities->startTiming();
                $this->checkNearEntities();
                Timings::$playerCheckNearEntities->stopTiming();
            }

            if (null !== $this->customBlockBreakHandler && !$this->customBlockBreakHandler->update()) {
                $this->customBlockBreakHandler = null;
            }
        }

        $this->timings->stopTiming();

        return true;
    }

    /**
     * sendToasts function.
     */
    public function sendToasts(string $title = '', string $body = ''): void
    {
        $packet = ToastRequestPacket::create($title, $body);
        $this->getNetworkSession()->sendDataPacket($packet);
        Utils::playSound($this, 'Toast');
    }

    public function hasPermission($name): bool
    {
        if ($this->getServer()->isOp($this->getName())) {
            return true;
        }

        return parent::hasPermission($name);
    }

    public function chat(string $message): bool
    {
        $this->removeCurrentWindow();

        if ($this->messageCounter <= 0) {
            return false;
        }

        $maxTotalLength = $this->messageCounter * (self::MAX_CHAT_BYTE_LENGTH + 1);
        if (strlen($message) > $maxTotalLength) {
            return false;
        }

        $message = TextFormat::clean($message, false);
        foreach (explode("\n", $message, $this->messageCounter + 1) as $messagePart) {
            if ('' !== trim($messagePart) && strlen($messagePart) <= self::MAX_CHAT_BYTE_LENGTH && mb_strlen($messagePart, 'UTF-8') <= self::MAX_CHAT_CHAR_LENGTH && $this->messageCounter-- > 0) {
                if (str_starts_with($messagePart, './')) {
                    $messagePart = substr($messagePart, 1);
                }

                if (str_starts_with($messagePart, '/')) {
                    Timings::$playerCommand->startTiming();
                    $this->server->dispatchCommand($this, substr($messagePart, 1));
                    Timings::$playerCommand->stopTiming();
                } else {
                    $ev = new PlayerChatEvent($this, $messagePart, $this->server->getBroadcastChannelSubscribers(Server::BROADCAST_CHANNEL_USERS), new StandardChatFormatter());
                    $ev->call();
                    if (!$ev->isCancelled()) {
                        $msg = $ev->getFormatter()->format($ev->getPlayer()->getDisplayName(), $ev->getMessage());
                        API::broadcastMessage($msg, $ev->getRecipients(), $this);

                        if (str_starts_with($msg, '!')) {
                            $msg = str_replace('!', '', $msg);
                            CommunicationAPI::sendMessageToServer($msg, $this);
                        }
                    }
                }
            }
        }

        return true;
    }

    public function despawnIslandEntities(): void
    {
        $world = $this->getWorld();
        if ($world->getFolderName() === $this->getCurrentProfileID()) {
            $entities = $world->getEntities();
            foreach ($entities as $entity) {
                if ($entity->isClosed()) {
                    continue;
                }

                if ($entity instanceof Monster) {
                    $entity->flagForDespawn();
                }
            }
        }
    }

    /**
     * @throws RandomException
     * @throws \JsonException
     */
    protected function initEntity(CompoundTag $nbt): void
    {
        parent::initEntity($nbt);

        $id = $this->getCurrentProfileID();

        if (null !== $id) {
            $this->setSession($id);
            $this->updateLoginTime();
        } else {
            ProfileAPI::createProfile($this);
        }
    }

    protected function destroyCycles(): void
    {
        parent::destroyCycles();
        $this->customBlockBreakHandler = null;
    }
}
