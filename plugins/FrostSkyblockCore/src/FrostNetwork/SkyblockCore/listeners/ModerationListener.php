<?php

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\listeners;

use FrostNetwork\SkyblockCore\api\LanguageAPI;
use FrostNetwork\SkyblockCore\api\MessageAPI;
use FrostNetwork\SkyblockCore\api\moderation\ModerationAPI;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\utils\Utils;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\Server;

class ModerationListener implements Listener
{

    /**
     * Prevent muted players from chatting.
     */
    public function onPlayerChat(PlayerChatEvent $event): void
    {
        $player = $event->getPlayer();
        $msg = $event->getMessage();
        $escaped = array_map(fn ($w) => preg_quote($w, '/'), Main::$profanities);
        $pattern = '/\b('.implode('|', $escaped).')\b/i';

        if (!$player instanceof FrostPlayer) {
            return;
        }

            $uuid = $player->getUniqueId()->toString();

            if (strlen($event->getMessage()) >= 100) {
                $player->sendMessage("§cYou Can't Type More Than 100 Letters At Once!");
                $event->cancel();
                Utils::playSound($player, 'note.bass', 1.5, 3);
                return;
            }

            if ($player->isOnCooldown($player)) {
                $player->sendMessage(LanguageAPI::translate($player, 'chat-cooldown'));
                $event->cancel();
                Utils::playSound($player, 'note.bass', 1.5, 3);

                return;
            }

            if (preg_match($pattern, $msg)) {
                $player->sendMessage(LanguageAPI::translate($player, 'bad-word'));
                $event->cancel();
                Utils::playSound($player, 'note.bass', 1.5, 3);

                return;
            }

            $player->setCooldown($player, 2);

        if (ModerationAPI::isMuted($uuid)) {
            $muteInfo = ModerationAPI::getMuteInfo($uuid);

            if (null === $muteInfo) {
                return;
            }

            $event->cancel();

            if ('temporary' === $muteInfo['type']) {
                $remainingTime = $muteInfo['expires_at'] - time();
                $formattedTime = ModerationAPI::formatDuration($remainingTime);
                MessageAPI::sendError($player, 'moderation.muted-remaining', ['duration' => $formattedTime]);
            } else {
                MessageAPI::sendError($player, 'moderation.muted-permanently');
            }
        }
    }
}
