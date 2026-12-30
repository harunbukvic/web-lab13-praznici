<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/** The only class that talks to the public API (https://date.nager.at). */
final class NagerClient
{
    private const BASE_URL = 'https://date.nager.at/api/v3';

    /** @return array<int, array<string, mixed>> the raw answer of the API */
    public function publicHolidays(int $year, string $country): array
    {
        $curl = curl_init(sprintf('%s/PublicHolidays/%d/%s', self::BASE_URL, $year, rawurlencode($country)));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

        if ($body === false || $status !== 200) {
            throw new RuntimeException("Nager.Date request failed (HTTP $status) " . curl_error($curl));
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new RuntimeException('Nager.Date returned invalid JSON');
        }

        return $data;
    }
}
