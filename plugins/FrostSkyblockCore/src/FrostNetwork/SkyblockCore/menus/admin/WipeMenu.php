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

namespace FrostNetwork\SkyblockCore\menus\admin;

use FrostNetwork\SkyblockCore\api\BankAPI;
use FrostNetwork\SkyblockCore\api\BaseAPI;
use FrostNetwork\SkyblockCore\api\WorldAPI;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostCustomForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostModalForm;
use FrostNetwork\SkyblockCore\forms\FrostForm\FrostSimpleForm;
use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\player\Player;
use pocketmine\Server;

class WipeMenu
{
    public static function sendMainMenu(FrostPlayer $player): void
    {
        if (!Server::getInstance()->isOp($player->getName())) {
            $player->sendMessage('§cYou do not have permission to use this command.');
            return;
        }

        $form = new FrostSimpleForm(function (Player $player, ?int $data) {
            if ($data === null) {
                return;
            }

            if ($data === 0) {
                self::sendUsernameInputForm($player);
            } elseif ($data === 1) {
                self::sendOnlinePlayersForm($player);
            }
        });

        $form->setTitle('§l§cDATA WIPE MANAGER');
        $form->setContent('§7Select how you would like to choose the target player to wipe:');
        $form->addButton("§l§cTYPE USERNAME\n§r§8Manual Search");
        $form->addButton("§l§eSELECT ONLINE PLAYER\n§r§8Choose from list");

        $player->sendForm($form);
    }

    public static function sendUsernameInputForm(Player $player): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) {
            if ($data === null || empty($data[0])) {
                $player->sendMessage('§cInvalid username specified.');
                return;
            }

            $targetName = trim((string) $data[0]);
            self::sendOptionsForm($player, $targetName);
        });

        $form->setTitle('§l§cWIPE PLAYER DATA');
        $form->addInput('Enter the exact username of the player to wipe:', 'e.g. Steve');

        $player->sendForm($form);
    }

    public static function sendOnlinePlayersForm(Player $player): void
    {
        $onlinePlayers = array_values(Server::getInstance()->getOnlinePlayers());
        if (empty($onlinePlayers)) {
            $player->sendMessage('§cNo online players found.');
            return;
        }

        $form = new FrostSimpleForm(function (Player $player, ?int $data) use ($onlinePlayers) {
            if ($data === null || !isset($onlinePlayers[$data])) {
                return;
            }

            $targetName = $onlinePlayers[$data]->getName();
            self::sendOptionsForm($player, $targetName);
        });

        $form->setTitle('§l§cSELECT ONLINE PLAYER');
        $form->setContent('§7Choose an online player to wipe:');

        foreach ($onlinePlayers as $p) {
            $form->addButton('§l§e' . $p->getName() . "\n§r§8Online");
        }

        $player->sendForm($form);
    }

    public static function sendOptionsForm(Player $player, string $targetName): void
    {
        $form = new FrostCustomForm(function (FrostPlayer $player, ?array $data) use ($targetName) {
            if ($data === null) {
                return;
            }

            $options = [
                'profiles' => (bool) ($data[1] ?? true),
                'collections' => (bool) ($data[2] ?? true),
                'bank' => (bool) ($data[3] ?? true),
                'islands' => (bool) ($data[4] ?? true),
                'identity' => (bool) ($data[5] ?? true),
                'market' => (bool) ($data[6] ?? true),
                'moderation' => (bool) ($data[7] ?? false),
                'vanilla' => (bool) ($data[8] ?? true),
                'kick' => (bool) ($data[9] ?? true),
            ];

            self::sendConfirmationForm($player, $targetName, $options);
        });

        $form->setTitle('§l§cWIPE OPTIONS: ' . strtoupper($targetName));
        $form->addLabel('§7Select which comprehensive data categories to clear for §e' . $targetName . '§7:');
        $form->addToggle('§e1. Skyblock Profiles & Progress (Inventories, Skills, Stats, Vaults)', true);
        $form->addToggle('§e2. Collections, Trades & Minion Crafts', true);
        $form->addToggle('§e3. Bank Accounts & Transaction Logs', true);
        $form->addToggle('§e4. Island Worlds & Guest Ban Rules', true);
        $form->addToggle('§e5. Identity, Ranks & Settings', true);
        $form->addToggle('§e6. Auction Listings & Bazaar Orders', true);
        $form->addToggle('§e7. Moderation History (Bans / Mutes)', false);
        $form->addToggle('§e8. Vanilla Player .dat File', true);
        $form->addToggle('§e9. Kick Player if Online', true);

        $player->sendForm($form);
    }

    public static function sendConfirmationForm(Player $player, string $targetName, array $options): void
    {
        $summary = [];
        if ($options['profiles']) $summary[] = '§r§8• §eProfiles, Stats, Skills & Inventories';
        if ($options['collections']) $summary[] = '§r§8• §eCollections & Minion Crafts';
        if ($options['bank']) $summary[] = '§r§8• §eBank Accounts & Transactions';
        if ($options['islands']) $summary[] = '§r§8• §eIsland Worlds & Guest Rules';
        if ($options['identity']) $summary[] = '§r§8• §eIdentity, Ranks & Settings';
        if ($options['market']) $summary[] = '§r§8• §eAuctions & Bazaar Orders';
        if ($options['moderation']) $summary[] = '§r§8• §eModeration Logs';
        if ($options['vanilla']) $summary[] = '§r§8• §eVersatile .dat File';
        if ($options['kick']) $summary[] = '§r§8• §eKick Player if Online';

        $content = "§cWARNING: This action is permanent and cannot be undone!\n\n"
            . "§fTarget Player: §e{$targetName}\n\n"
            . "§fSelected Categories to Wipe:\n" . implode("\n", $summary) . "\n\n"
            . "§7Are you sure you want to proceed?";

        $form = new FrostModalForm(function (Player $player, ?bool $data) use ($targetName, $options) {
            if ($data === true) {
                self::executeWipe($player, $targetName, $options);
            } else {
                $player->sendMessage('§aData wipe cancelled.');
            }
        });

        $form->setTitle('§l§cCONFIRM COMPREHENSIVE WIPE');
        $form->setContent($content);
        $form->setButton1('§l§cYES, WIPE DATA');
        $form->setButton2('§lCANCEL');

        $player->sendForm($form);
    }

    public static function executeWipe(Player $operator, string $targetName, array $options): void
    {
        $db = BaseAPI::getDatabase();
        $redis = $db->getRedis();

        // 1. Kick online player
        if ($options['kick']) {
            $onlinePlayer = Server::getInstance()->getPlayerExact($targetName);
            if ($onlinePlayer instanceof Player) {
                $onlinePlayer->kick('§cYour data has been completely wiped by an administrator.');
            }
        }

        // 2. Fetch UUID & Profiles
        $uuid = $db->get("{$targetName}.uuid") ?? $db->get(strtolower($targetName) . ".uuid");
        $profileIds = [];

        if ($uuid !== null) {
            $rawProfiles = $db->get("profile.{$uuid}.profiles");
            if ($rawProfiles !== null) {
                $profileIds = json_decode($rawProfiles, true) ?? [];
            }
        }

        // 3. Category 1: Skyblock Profiles & Progress
        if ($options['profiles']) {
            if ($uuid !== null) {
                $db->delete("profile.{$uuid}.id");
                $db->delete("profile.{$uuid}.profiles");

                foreach ($profileIds as $profileId) {
                    $db->delete("{$profileId}.inv");
                    $db->delete("{$profileId}.uuid");
                    $db->delete("{$profileId}.data");
                    $db->delete("{$profileId}.{$uuid}.economy");
                    $db->delete("{$profileId}.{$uuid}.states");
                    $db->delete("skills.{$profileId}.{$targetName}");
                    $db->delete("skills.{$profileId}.{$uuid}");
                    $db->delete("{$profileId}.{$targetName}.vault");
                    $db->delete("{$targetName}.{$profileId}.accessories");
                    $db->delete("{$targetName}.{$profileId}.effects");
                    $db->delete("{$profileId}.{$targetName}.potion");
                    $db->delete("{$profileId}.permissions.{$uuid}");
                }
            }
            $db->delete("{$targetName}.wand");
        }

        // 4. Category 2: Collections, Trades & Minion Crafts
        if ($options['collections']) {
            foreach ($profileIds as $profileId) {
                $db->delete("player.{$profileId}.total.minion.craft");
                $db->delete("player.{$profileId}.minions.craft");

                $keys = $redis->keys("player.{$profileId}.*");
                foreach ($keys as $k) {
                    $redis->del($k);
                }
            }
        }

        // 5. Category 3: Bank Accounts & Transactions
        if ($options['bank']) {
            $bankData = json_decode($db->get('profile-bank') ?? '[]', true);
            $txData = json_decode($db->get('transaction') ?? '[]', true);
            $modified = false;

            foreach ($profileIds as $profileId) {
                if (isset($bankData[$profileId])) {
                    unset($bankData[$profileId]);
                    $modified = true;
                }
                if (isset($txData[$profileId])) {
                    unset($txData[$profileId]);
                    $modified = true;
                }
            }

            if ($modified) {
                $db->set('profile-bank', json_encode($bankData));
                $db->set('transaction', json_encode($txData));
            }

            if ($uuid !== null) {
                $db->delete("log.economy.{$uuid}");
            }
        }

        // 6. Category 4: Island Worlds & Guest Rules
        if ($options['islands']) {
            $dataPath = Server::getInstance()->getDataPath() . 'worlds/';
            foreach ($profileIds as $profileId) {
                $folder = $dataPath . 'island_' . $profileId;
                if (is_dir($folder)) {
                    WorldAPI::deleteDirectory($folder);
                }
                $redis->del("Island.{$profileId}.banGuest");
            }

            if ($uuid !== null) {
                $db->delete("warp:island.{$uuid}");
                $db->delete("warp:hub.{$uuid}");
            }
        }

        // 7. Category 5: Identity, Ranks & Settings
        if ($options['identity']) {
            if ($uuid !== null) {
                $db->delete("settings.{$uuid}");
                $db->delete("rank.{$uuid}");
                $db->delete("join:{$uuid}.joinTime");
                $db->delete("{$uuid}.online");
                $db->delete("{$uuid}.name");
                $db->delete("talk:weaponsmith:{$uuid}");
                $talkKeys = $redis->keys("talk:*:{$uuid}");
                foreach ($talkKeys as $tk) {
                    $redis->del($tk);
                }
            }
            $db->delete("{$targetName}.uuid");
            $db->delete(strtolower($targetName) . ".uuid");
            $redis->sRem("coop:invites:{$targetName}", $targetName);
        }

        // 8. Category 6: Auction Listings & Bazaar Orders
        if ($options['market']) {
            // Clean auction listings
            $auctions = json_decode($db->get('auction-listings') ?? '[]', true);
            if (is_array($auctions)) {
                $filteredAuctions = array_filter($auctions, function ($item) use ($targetName, $uuid) {
                    $seller = $item['seller'] ?? '';
                    $sellerUuid = $item['sellerUuid'] ?? '';
                    return strcasecmp($seller, $targetName) !== 0 && $sellerUuid !== $uuid;
                });
                $db->set('auction-listings', json_encode(array_values($filteredAuctions)));
            }

            // Clean bazaar orders/offers
            $bazaarOrders = $redis->smembers('bazaar:orders') ?: [];
            foreach ($bazaarOrders as $orderId) {
                $owner = $redis->hget("bazaar:order:{$orderId}", 'player') ?? '';
                if (strcasecmp($owner, $targetName) === 0 || $owner === $uuid) {
                    $redis->srem('bazaar:orders', $orderId);
                    $redis->del("bazaar:order:{$orderId}");
                }
            }

            $bazaarOffers = $redis->smembers('bazaar:offers') ?: [];
            foreach ($bazaarOffers as $offerId) {
                $owner = $redis->hget("bazaar:offer:{$offerId}", 'player') ?? '';
                if (strcasecmp($owner, $targetName) === 0 || $owner === $uuid) {
                    $redis->srem('bazaar:offers', $offerId);
                    $redis->del("bazaar:offer:{$offerId}");
                }
            }
        }

        // 9. Category 7: Moderation History (Bans / Mutes)
        if ($options['moderation'] && $uuid !== null) {
            $db->delete("ban:uuid:{$uuid}");
            $db->delete("tempban:uuid:{$uuid}");
            $db->delete("mute:uuid:{$uuid}");
            $db->delete("tempmute:uuid:{$uuid}");
            $redis->sRem("coop:kick", $uuid);
        }

        // 10. Category 8: Vanilla Player .dat File
        if ($options['vanilla']) {
            $playersPath = Server::getInstance()->getDataPath() . 'players/';
            $file1 = $playersPath . $targetName . '.dat';
            $file2 = $playersPath . strtolower($targetName) . '.dat';

            if (file_exists($file1)) {
                @unlink($file1);
            }
            if (file_exists($file2)) {
                @unlink($file2);
            }
        }

        $operator->sendMessage("§aSuccessfully performed comprehensive wipe for §e{$targetName}§a!");
    }
}
