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

namespace FrostNetwork\SkyblockCore\api;

use FrostNetwork\SkyblockCore\FrostPlayer;
use pocketmine\utils\Config;

class LanguageAPI extends BaseAPI
{
    private static array $languageCodes = [
        'English' => 'en',
        'Hindi' => 'hi',
    ];

    private static array $cache = [];

    public static function loadCaches(): void
    {
        foreach (self::$languageCodes as $lang) {
            $configPath = self::getSource()->getDataFolder()."lang/{$lang}.yml";
            if (file_exists($configPath)) {
                self::$cache[$lang] = new Config($configPath, Config::YAML, []);
            } else {
                self::$cache[$lang] = null;
            }
        }
    }

    public static function getLanguageCode(string $language): string
    {
        return self::$languageCodes[$language] ?? 'en';
    }

    public static function translate(FrostPlayer $player, string $text, array $extraTags = []): array|string
    {
        $language = $player->getPlayerLanguage();
        $lang = self::getLanguageCode($language);

        $translatedConfig = self::$cache[$lang];
        if (null === $translatedConfig) {
            $result = $text;
        } else {
            $result = $translatedConfig->getNested($text) ?? $text;
        }

        return str_replace(array_keys($extraTags), $extraTags, $result);
    }

    public static function transliterate(string $text): string
    {
        if (preg_match('/\p{Devanagari}/u', $text)) {
            return self::transliterateDevanagariToHinglish($text);
        }

        return $text;
    }

    private static function transliterateDevanagariToHinglish(string $text): string
    {
        $clusters = [
            'क्ष' => 'ksh', 'त्र' => 'tr', 'ज्ञ' => 'gy', 'श्र' => 'shr',
            'द्र' => 'dr', 'द्व' => 'dv', 'त्य' => 'ty', 'स्क्र' => 'skr',
            'स्ट्र' => 'str', 'स्प्र' => 'spr', 'स्न' => 'sn', 'ष्ठ' => 'sth',
        ];

        $consonants = [
            'क' => 'k', 'ख' => 'kh', 'ग' => 'g', 'घ' => 'gh', 'ङ' => 'ng',
            'च' => 'ch', 'छ' => 'chh', 'ज' => 'j', 'झ' => 'jh', 'ञ' => 'ny',
            'ट' => 't', 'ठ' => 'th', 'ड' => 'd', 'ढ' => 'dh', 'ण' => 'n',
            'त' => 't', 'थ' => 'th', 'द' => 'd', 'ध' => 'dh', 'न' => 'n',
            'प' => 'p', 'फ' => 'ph', 'ब' => 'b', 'भ' => 'bh', 'म' => 'm',
            'य' => 'y', 'र' => 'r', 'ल' => 'l', 'व' => 'v', 'ळ' => 'l',
            'श' => 'sh', 'ष' => 'sh', 'स' => 's', 'ह' => 'h', 'क्ष' => 'x',
        ];

        $vowels = [
            'अ' => 'a', 'आ' => 'aa', 'इ' => 'i', 'ई' => 'ee', 'उ' => 'u', 'ऊ' => 'oo',
            'ए' => 'e', 'ऐ' => 'ai', 'ओ' => 'o', 'औ' => 'au', 'ऋ' => 'ri', 'ॠ' => 'rri',
            'ऌ' => 'li', 'ॡ' => 'lli', 'अं' => 'an', 'अः' => 'ah',
        ];

        $matras = [
            'ा' => 'aa', 'ि' => 'i', 'ी' => 'ee', 'ु' => 'u', 'ू' => 'oo',
            'े' => 'e', 'ै' => 'ai', 'ो' => 'o', 'ौ' => 'au', 'ृ' => 'ri', 'ॄ' => 'rri',
            'ॢ' => 'li', 'ॣ' => 'lli',
        ];

        $specials = [
            'ं' => 'n', 'ः' => 'h', 'ँ' => 'n', '्' => '', '़' => '',
            'ऽ' => '', '।' => '.', '॥' => '.',
        ];

        foreach ($clusters as $dev => $lat) {
            $text = str_replace($dev, $lat, $text);
        }

        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $output = '';
        $i = 0;

        while ($i < count($chars)) {
            $char = $chars[$i];

            if (isset($vowels[$char])) {
                $output .= $vowels[$char];
            } elseif (isset($consonants[$char])) {
                $next = $chars[$i + 1] ?? '';
                if (isset($matras[$next])) {
                    $output .= $consonants[$char].$matras[$next];
                    ++$i;
                } elseif ('्' === $next) {
                    $output .= $consonants[$char];
                    ++$i;
                } elseif ('' === $next || ' ' === $next || isset($specials[$next])) {
                    $output .= $consonants[$char];
                } else {
                    $output .= $consonants[$char].'a';
                }
            } elseif (isset($matras[$char])) {
                ++$i;

                continue;
            } elseif (isset($specials[$char])) {
                $output .= $specials[$char];
            } else {
                $output .= $char;
            }

            ++$i;
        }

        return trim($output);
    }
}
