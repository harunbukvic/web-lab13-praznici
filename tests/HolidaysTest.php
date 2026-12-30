<?php

declare(strict_types=1);

namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

final class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-01-01',
            'localName' => 'Nova Godina',
            'name' => "New Year's Day",
            'countryCode' => 'BA',
            'fixed' => false,
            'global' => true,
            'counties' => null,
            'types' => ['Public'],
        ]];

        $this->assertSame([[
            'date' => '2027-01-01',
            'day' => 'Friday',
            'name' => "New Year's Day",
            'localName' => 'Nova Godina',
            'nationwide' => true,
        ]], Holidays::summarize($raw));
    }

    public function test_summarize_of_an_empty_answer_is_empty(): void
    {
        $this->assertSame([], Holidays::summarize([]));
    }

    public function test_summarize_handles_missing_fields(): void
    {
        $result = Holidays::summarize([
            ['name' => 'No date, so it is skipped'],
            ['date' => '2027-03-01', 'name' => 'Independence day'],
        ]);

        $this->assertCount(1, $result);
        $this->assertSame('Independence day', $result[0]['localName']);
        $this->assertFalse($result[0]['nationwide']);
    }

    public function test_next_returns_the_first_holiday_from_today_on(): void
    {
        $holidays = [['date' => '2027-01-01'], ['date' => '2027-05-01'], ['date' => '2027-11-25']];

        $this->assertSame('2027-05-01', Holidays::next($holidays, '2027-01-02')['date']);
        $this->assertSame('2027-05-01', Holidays::next($holidays, '2027-05-01')['date']);
        $this->assertNull(Holidays::next($holidays, '2027-12-01'));
    }

    public function test_parse_year_rejects_unsupported_values(): void
    {
        $this->assertSame(2027, Holidays::parseYear('2027'));
        $this->assertNull(Holidays::parseYear('1999'));
        $this->assertNull(Holidays::parseYear('abc'));
    }
}
