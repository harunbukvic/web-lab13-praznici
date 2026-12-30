<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

/** Pure functions: no network and no database, so they are easy to test. */
final class Holidays
{
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'ME' => 'Montenegro',
        'SI' => 'Slovenia',
        'AT' => 'Austria',
        'DE' => 'Germany',
        'TR' => 'Turkey',
    ];

    public const MIN_YEAR = 2000;
    public const MAX_YEAR = 2050;

    public static function isValidCountry(string $code): bool
    {
        return isset(self::COUNTRIES[$code]);
    }

    /** Returns the year as a number, or null when it is not a year we support. */
    public static function parseYear(string $value): ?int
    {
        $year = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => self::MIN_YEAR, 'max_range' => self::MAX_YEAR],
        ]);

        return $year === false ? null : $year;
    }

    /**
     * Keeps only what the page needs from the raw answer of the API.
     *
     * @param array<int, array<string, mixed>> $raw
     * @return array<int, array{date: string, day: string, name: string, localName: string, nationwide: bool}>
     */
    public static function summarize(array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (empty($item['date'])) {
                continue;
            }
            $name = $item['name'] ?? 'Unknown holiday';
            $holidays[] = [
                'date' => $item['date'],
                'day' => (new DateTimeImmutable($item['date']))->format('l'),
                'name' => $name,
                'localName' => $item['localName'] ?? $name,
                'nationwide' => $item['global'] ?? false,
            ];
        }

        return $holidays;
    }

    /**
     * The first holiday on or after the given day (YYYY-MM-DD), or null.
     *
     * @param array<int, array<string, mixed>> $holidays the result of summarize(), sorted by date
     * @return array<string, mixed>|null
     */
    public static function next(array $holidays, string $today): ?array
    {
        foreach ($holidays as $holiday) {
            if ($holiday['date'] >= $today) {
                return $holiday;
            }
        }

        return null;
    }
}
