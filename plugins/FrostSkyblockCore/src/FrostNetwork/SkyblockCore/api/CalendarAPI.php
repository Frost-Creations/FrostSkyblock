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

use FrostNetwork\SkyblockCore\Main;

class CalendarAPI extends BaseAPI
{
    public const DAYS_IN_MONTH = 30;
    public const MONTHS_IN_YEAR = 12;

    public const DAYS_IN_YEAR = self::DAYS_IN_MONTH * self::MONTHS_IN_YEAR;

    private const SECONDS_IN_DAY = 1200;
    private const HOURS_IN_DAY = 24;
    private const MINUTES_IN_HOUR = 60;
    private const SECONDS_IN_MINUTE = (self::SECONDS_IN_DAY / self::HOURS_IN_DAY) / self::MINUTES_IN_HOUR;
    private const SECONDS_IN_HOUR = (self::SECONDS_IN_DAY / self::HOURS_IN_DAY);
    private const SECONDS_IN_MONTH = self::SECONDS_IN_DAY * self::DAYS_IN_MONTH;
    private const SECONDS_IN_YEAR = self::SECONDS_IN_DAY * self::DAYS_IN_YEAR;

    private const MONTHS = [
        'Month of Awakening', 'Month of Growth', 'Month of Blooms',
        'Month of Sun', 'Month of Heat', 'Month of Harvest',
        'Month of Colors', 'Month of Chills', 'Month of Frost',
        'Month of Stillness', 'Month of Slumber', 'Month of Stars',
    ];

    private const EVENTS = [
        'Meteor Shower',
        'Grand Market Day',
        'Festival of the Sun',
        'Night of the Whispering Winds',
    ];

    private const SEASONS = [
        'Spring',
        'Summer',
        'Autumn',
        'Winter',
    ];

    private static int $START_OF_TIME = 0;
    private static int $CURRENT_TIME = 0;

    private static int $CURRENT_MINUTE = 0;
    private static int $CURRENT_HOUR = 0;
    private static int $CURRENT_DAY = 0;
    private static int $CURRENT_MONTH = 0;
    private static int $CURRENT_YEAR = 0;
    private static int $CURRENT_SEASON = 0;

    public static function registerCalendar(): void
    {
        $time = (int) Main::getInstance()->getDatabase()->get('start-time') ?? 0;

        self::$START_OF_TIME = 0 == $time ? time() : $time;
        if (0 == $time) {
            Main::getInstance()->getDatabase()->set('start-time', self::$START_OF_TIME);
        }

        self::updateCalendar();
    }

    public static function getCurrentTime(): string
    {
        self::updateCalendar();

        $hour = self::$CURRENT_HOUR + 1 > 12 ? self::$CURRENT_HOUR - 11 : self::$CURRENT_HOUR + 1;
        $sign = self::$CURRENT_HOUR + 1 > 12 ? 'pm' : 'am';

        return (string) sprintf('%02d', $hour).':'.(string) sprintf('%02d', self::$CURRENT_MINUTE + 1).' '.$sign;
    }

    public static function getCurrentDay(): int
    {
        self::updateCalendar();

        return self::$CURRENT_DAY + 1;
    }

    public static function getCurrentMonth(): int
    {
        self::updateCalendar();

        return self::$CURRENT_MONTH + 1;
    }

    public static function getCurrentMonthName(): string
    {
        self::updateCalendar();

        return self::MONTHS[self::$CURRENT_MONTH];
    }

    public static function getCurrentYear(): int
    {
        self::updateCalendar();

        return self::$CURRENT_YEAR + 1;
    }

    public static function getCurrentSeason(): string
    {
        self::updateCalendar();

        return self::SEASONS[self::$CURRENT_SEASON];
    }

    public static function getCurrentEvent(): string
    {
        return self::getEventByDay(self::getCurrentDay());
    }

    public static function getEventByDay(int $day): string
    {
        return self::EVENTS[((self::getCurrentYear() * self::DAYS_IN_YEAR) + (self::getCurrentMonth() * self::DAYS_IN_MONTH) + $day) % 4];
    }

    private static function updateCalendar(): void
    {
        self::$CURRENT_TIME = time() - self::$START_OF_TIME;
        self::$CURRENT_YEAR = (int) floor(self::$CURRENT_TIME / self::SECONDS_IN_YEAR);
        self::$CURRENT_MONTH = (int) floor(self::$CURRENT_TIME / self::SECONDS_IN_MONTH - (self::$CURRENT_YEAR * self::MONTHS_IN_YEAR));
        self::$CURRENT_DAY = (int) floor(self::$CURRENT_TIME / self::SECONDS_IN_DAY - (self::$CURRENT_YEAR * self::DAYS_IN_YEAR) - (self::$CURRENT_MONTH * self::DAYS_IN_MONTH));
        self::$CURRENT_HOUR = (int) floor((self::$CURRENT_TIME - (self::SECONDS_IN_YEAR * self::$CURRENT_YEAR) - (self::SECONDS_IN_MONTH * self::$CURRENT_MONTH) - (self::SECONDS_IN_DAY * self::$CURRENT_DAY)) / self::SECONDS_IN_HOUR);
        self::$CURRENT_MINUTE = (int) floor((self::$CURRENT_TIME - (self::SECONDS_IN_YEAR * self::$CURRENT_YEAR) - (self::SECONDS_IN_MONTH * self::$CURRENT_MONTH) - (self::SECONDS_IN_DAY * self::$CURRENT_DAY) - (self::SECONDS_IN_HOUR * self::$CURRENT_HOUR)) / self::SECONDS_IN_MINUTE);

        self::$CURRENT_SEASON = (int) floor(self::$CURRENT_MONTH / 3);
    }
}
