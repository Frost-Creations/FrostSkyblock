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

namespace FrostNetwork\SkyblockCore\commands\staff;

use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\launchpads\Launchpad;
use FrostNetwork\SkyblockCore\api\launchpads\LaunchpadAPI;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\EventPriority;
use pocketmine\player\Player;
use SOFe\AwaitGenerator\Await;

class LaunchpadCreateCommand extends Command
{
    public function __construct()
    {
        parent::__construct('addlaunchpad', 'Set LaunchPad', '/launchpad', ['al']);
        $this->setPermission('launchpad.cmd');
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        if (!$sender instanceof Player) {
            return;
        }

        if (empty($args)) {
            $sender->sendMessage('Name ??');

            return;
        }

        Await::f2c(function () use ($sender, $args) {
            $sender->sendMessage('Select the from position by breaking a block.');
            $pos1 = yield from $this->getPosition($sender);
            if (!$sender->isConnected()) {
                return;
            }
            $sender->sendMessage('Select the to position by breaking a block.');
            $pos2 = yield from $this->getPosition($sender);
            if (!$sender->isConnected()) {
                return;
            }
            $sender->sendMessage('Select the target position by breaking a block.');
            $target = yield from $this->getPosition($sender);
            if (!$sender->isConnected()) {
                return;
            }

            $pad = new Launchpad($args[0], $pos1, $pos2, $target);
            LaunchpadAPI::addLaunchpad($pad);
            $sender->sendMessage('Launchpad §c'.$args[0].'§7 created');
        });
    }

    public function getPosition(Player $sender): \Generator
    {
        $name = $sender->getName();
        $event = yield from BaseAPI::getStd()->awaitEvent(
            BlockBreakEvent::class,
            fn (BlockBreakEvent $e) => $e->getPlayer()->getName() === $name,
            true,
            EventPriority::NORMAL,
            true
        );

        yield from BaseAPI::getStd()->sleep(5);

        return $event->getBlock()->getPosition();
    }
}
