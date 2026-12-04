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

namespace FrostNetwork\SkyblockCore\utils;

use FrostNetwork\SkyblockCore\api\communication\CommunicationAPI;
use FrostNetwork\SkyblockCore\api\communication\pmQuery\PMQuery;
use FrostNetwork\SkyblockCore\FrostPlayer;
use FrostNetwork\SkyblockCore\Main;
use FrostNetwork\SkyblockCore\tasks\ImportantTask;
use pocketmine\inventory\Inventory;
use pocketmine\item\Item;
use pocketmine\item\ItemTypeIds;
use pocketmine\nbt\BigEndianNbtSerializer;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\TransferPacket;
use pocketmine\network\mcpe\protocol\types\DeviceOS;
use pocketmine\player\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\scheduler\TaskHandler;
use pocketmine\world\Position;
use pocketmine\world\World;

final class Utils
{
    /** @var TaskHandler[] */
    public static array $importantTasks = [];

    public static function parseDuration(?string $duration): ?int
    {
        $duration = strtolower($duration);
        $value = (int) substr($duration, 0, -1);
        $unit = substr($duration, -1);

        return match ($unit) {
            'd' => $value * 86400,
            'h' => $value * 3600,
            'm' => $value * 60,
            's' => $value,
            default => null,
        };
    }

    public static function transferToHub(FrostPlayer $player): void
    {
        $hub = CommunicationAPI::$hubServers;

        foreach ($hub as $server) {
        try {
            $srv = CommunicationAPI::getServers($server);
            $info = PMQuery::query($srv['ip'], $srv['port']);
            if ($info['Players'] < $info['MaxPlayers']) {
                self::transfer($player, $server);
                return;
            }
        } catch (\Exception $e) {
            $player->sendMessage($e->getMessage());
        }
      }
    }

    public static function transferToIsland(FrostPlayer $player): void
    {
        $island = ['island'];

        try {
            $server = $island[array_rand($island)];
            $srv = CommunicationAPI::getServers($server);
            $info = PMQuery::query($srv['ip'], $srv['port']);
            if ($info['Players'] < $info['MaxPlayers']) {
                $world = $player->getServer()->getWorldManager()->getDefaultWorld();
                if ($world !== null) {
                    $player->teleport($world->getSpawnLocation());
                }
                self::transfer($player, $server);
                return;
            }
        } catch (\Exception $e) {
            $player->sendMessage($e->getMessage());
        }
    }

    public static function transfer(FrostPlayer $player, string $server, int $port = 0): void
    {
        $transferpk = new TransferPacket();
        $transferpk->address = $server;
        $transferpk->port = 0;
        $transferpk->reloadWorld = false;

        $player->getNetworkSession()->sendDataPacket($transferpk, true);
    }

    public static function decodeContentsToB64(string $array): array
    {
        $b64 = base64_decode($array);
        $tag = (new BigEndianNbtSerializer())->read($b64)->mustGetCompoundTag()->getListTag('contents') ?? throw new \InvalidArgumentException('Invalid serializes string specified');
        $contents = [];

        /** @var CompoundTag $value */
        foreach ($tag as $value) {
            $contents[$value->getByte('Slot')] = Item::nbtDeserialize($value);
        }

        return $contents;
    }

    public static function encodeContentsToB64(array $inventory): string
    {
        $contents_tag = [];
        foreach ($inventory as $slot => $item) {
            if (!$item->isNull()) {
                $contents_tag[] = $item->nbtSerialize($slot);
            }
        }

        return base64_encode(
            (
        new BigEndianNbtSerializer())->write(
            new TreeRoot(
                CompoundTag::create()->setTag('contents', new ListTag($contents_tag, NBT::TAG_Compound))
            )
        )
        );
    }

    public static function safeDecode(string $decodeItem): Item|string
    {
        if ('null' === $decodeItem || 'Null' === $decodeItem) {
            return 'null';
        }

        return self::decodeSingleItemFromB64($decodeItem);
    }

    public static function encodeSingleItemToB64(Item $item): string
    {
        $nbt = $item->nbtSerialize();
        $root = new TreeRoot($nbt instanceof CompoundTag ? $nbt : CompoundTag::create());

        return base64_encode((new BigEndianNbtSerializer())->write($root));
    }

    public static function decodeSingleItemFromB64(string $b64): Item
    {
        $binary = base64_decode($b64);
        $tag = (new BigEndianNbtSerializer())->read($binary)->mustGetCompoundTag();

        return Item::nbtDeserialize($tag);
    }

    public static function executeLater(\Closure $closure, int $delay = 1, bool $important = false): TaskHandler
    {
        if (!$important) {
            $handler = Main::getInstance()->getScheduler()->scheduleDelayedTask(new ClosureTask(function () use ($closure): void {
                ($closure)();
            }), $delay);
        } else {
            $task = new ImportantTask($closure, $id = uniqid('id', true));
            $handler = Main::getInstance()->getScheduler()->scheduleDelayedTask($task, $delay);
            self::$importantTasks[$id] = $handler;
        }

        return $handler;
    }

    public static function getTotalItemCount(Item $item, Inventory $inventory): int
    {
        $c = 0;
        foreach ($inventory->getContents() as $content) {
            if ($content->getStateId() === $item->getStateId()) {
                $c += $content->getCount();
            }
        }

        return $c;
    }

    public static function playSound(FrostPlayer $player, string $sound, float $pitch = 1.0, float $volume = 1.0): void
    {
        if (!$player->getSession()->getSettings('sounds')) {
            return;
        }

        $pk = new PlaySoundPacket();
        $pk->x = $player->getPosition()->getX();
        $pk->y = $player->getPosition()->getY();
        $pk->z = $player->getPosition()->getZ();
        $pk->volume = $volume;
        $pk->pitch = $pitch;
        $pk->soundName = $sound;
        $player->getNetworkSession()->sendDataPacket($pk);
    }

    public static function playSoundNearby(Position $pos, World $world, string $sound, float $pitch = 1.0, float $volume = 1.0, float $radius = 16.0): void
    {
        $pk = new PlaySoundPacket();
        $pk->soundName = $sound;
        $pk->x = $pos->getX();
        $pk->y = $pos->getY();
        $pk->z = $pos->getZ();
        $pk->volume = $volume;
        $pk->pitch = $pitch;
        foreach ($world->getPlayers() as $p) {
            if ($p->getPosition()->distance($pos) <= $radius) {
                $p->getNetworkSession()->sendDataPacket($pk);
            }
        }
    }

    public static function getRarity(Item $item): string
    {
        if ('Coal' === $item->getName()) {
            return "§r§7Increases the speed of\n§7your minion by §a5 §7for 30\n§7minutes!\n\n§7";
        }

        if ('Coal Block' === $item->getName()) {
            return "§r§7Increases the speed of\n§7your minion by §a5 §7for 5\n§7hours!\n\n§7";
        }

        if ('Glowstone Dust' === $item->getName()) {
            return "§r§7Brewing Ingredient\n§r§7Collection Item\n\n§r";
        }

        return '';
    }

    public static function prefixToInt(string $input): int
    {
        $input = strtoupper(trim($input));
        $suffixes = [
            '' => 1,
            'K' => 1_000,
            'M' => 1_000_000,
            'B' => 1_000_000_000,
            'T' => 1_000_000_000_000,
            'QD' => 1_000_000_000_000_000,
            'QT' => 1_000_000_000_000_000_000,
        ];

        if (preg_match('/^([\d\.]+)\s*([A-Z]*)$/', $input, $matches)) {
            $number = (float) $matches[1];
            $suffix = $matches[2];

            if (isset($suffixes[$suffix])) {
                return (int) round($number * $suffixes[$suffix]);
            }
        }

        return 0;
    }

    public static function intToPrefix(float|int $input, int $decimals = 2): string
    {
        if (!is_numeric($input)) {
            return '0';
        }

        $suffixes = ['', 'K', 'M', 'B', 'T', 'QD', 'QT'];
        $suffixIndex = 0;
        $negative = $input < 0;

        $value = abs($input);

        while ($value >= 1000 && $suffixIndex < count($suffixes) - 1) {
            $value /= 1000;
            ++$suffixIndex;
        }

        $formatted = number_format($value, $decimals, '.', '');

        $formatted = rtrim(rtrim($formatted, '0'), '.');

        return ($negative ? '-' : '').$formatted.$suffixes[$suffixIndex];
    }

    public static function getPlayerPlatform(Player $player): string
    {
        $extraData = $player->getPlayerInfo()->getExtraData();

        if (DeviceOS::ANDROID === $extraData['DeviceOS'] && '' === $extraData['DeviceModel']) {
            return 'Linux';
        }

        return match ($extraData['DeviceOS']) {
            DeviceOS::ANDROID => 'Android',
            DeviceOS::IOS => 'iOS',
            DeviceOS::OSX => 'macOS',
            DeviceOS::AMAZON => 'FireOS',
            DeviceOS::GEAR_VR => 'Gear VR',
            DeviceOS::HOLOLENS => 'Hololens',
            DeviceOS::WINDOWS_10, DeviceOS::WIN32 => 'Windows',
            DeviceOS::DEDICATED => 'Dedicated',
            DeviceOS::TVOS => 'TV OS',
            DeviceOS::PLAYSTATION => 'PlayStation',
            DeviceOS::NINTENDO => 'Nintendo Switch',
            DeviceOS::XBOX => 'Xbox',
            DeviceOS::WINDOWS_PHONE => 'Windows Phone',
            default => 'Unknown'
        };
    }

    public static function hasItem(Item $a_item, Inventory $inv, bool $nameCheck = false): bool
    {
        $count = 0;
        $hasItem = false;
        foreach (array_reverse($inv->getContents(), true) as $slot => $b_item) {
            if ($b_item->getVanillaName() === $a_item->getVanillaName()) {
                if (!$nameCheck || $a_item->getLore() === $b_item->getLore()) {
                    if (!$hasItem) {
                        $hasItem = true;
                    }
                    $count += $b_item->getCount();
                }
            }
        }

        if ($count >= $a_item->getCount()) {
            return $hasItem;
        }

        return false;
    }

    public static function roman(int $num): ?string
    {
        $n = $num;
        $res = '';

        $romanNumber_Array = [
            'M' => 1000,
            'CM' => 900,
            'D' => 500,
            'CD' => 400,
            'C' => 100,
            'XC' => 90,
            'L' => 50,
            'XL' => 40,
            'X' => 10,
            'IX' => 9,
            'V' => 5,
            'IV' => 4,
            'I' => 1];

        foreach ($romanNumber_Array as $roman => $number) {
            $matches = (int) ($n / $number);

            $res .= str_repeat($roman, $matches);

            $n %= $number;
        }

        return $res;
    }

    public static function removeKeyFromArray(array $a_array, string $a_key): array
    {
        $b_array = [];
        foreach ($a_array as $b_key) {
            if ($a_key !== $b_key) {
                $b_array[] = $b_key;
            }
        }

        return $b_array;
    }

    public static function map_value(int $x): int
    {
        $a = -0.0625;
        $b = 1.25;
        $c = -7.5;
        $d = 37.5;
        $e = 16;
        $y = $a * ($x ** 4) + $b * ($x ** 3) + $c * ($x ** 2) + $d * $x + $e;

        return (int) round($y);
    }

    public static function itemTag(Item $item): string
    {
        $tags = [
            ItemTypeIds::ARROW => '',
            ItemTypeIds::SHEARS => '',
        ];

        $id = $item->getTypeId();
        $type = $tags[$id] ?? '';

        return (string) $type;
    }

    public static function critGradient(string $damage): string
    {
        $full = '✦ '.$damage.' ✦';

        return self::gradient($full, ['§c', '§6', '§e']);
    }

    public static function gradient(string $text, array $colors): string
    {
        $output = '';
        $length = mb_strlen($text);
        $sections = count($colors) - 1;

        for ($i = 0; $i < $length; ++$i) {
            $char = mb_substr($text, $i, 1);

            $t = $i / max(1, $length - 1);
            $segment = min($sections - 1, (int) floor($t * $sections));

            $output .= $colors[$segment].$char;
        }

        return $output;
    }

    public static function calculateSkinBytes(string $imagePath): string
    {
        $image = @imagecreatefrompng($imagePath);
        $bytes = '';
        $imageSize = (int) @getimagesize($imagePath)[1];
        for ($y = 0; $y < $imageSize; ++$y) {
            for ($x = 0; $x < $imageSize; ++$x) {
                $colorAt = @imagecolorat($image, $x, $y);
                $a = ((~((int) ($colorAt >> 24))) << 1) & 0xFF;
                $r = ($colorAt >> 16) & 0xFF;
                $g = ($colorAt >> 8) & 0xFF;
                $b = $colorAt & 0xFF;
                $bytes .= chr($r).chr($g).chr($b).chr($a);
            }
        }
        @imagedestroy($image);

        return $bytes;
    }

    public static function formatTime(int $seconds): string
    {
        $minutes = (int) floor($seconds / 60);
        $secs = $seconds % 60;
        return sprintf('%02d:%02d', $minutes, $secs);
    }
}
