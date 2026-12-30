<?php

declare(strict_types=1);

// GET api/holidays.php?country=BA&year=2027 -> JSON

require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerClient;

function respond(int $status, array $data): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$country = $_GET['country'] ?? 'BA';
$country = is_string($country) ? strtoupper($country) : '';
$year = $_GET['year'] ?? date('Y');
$year = is_string($year) ? Holidays::parseYear($year) : null;

if (!Holidays::isValidCountry($country)) {
    respond(400, ['error' => 'Unknown country. Use one of: ' . implode(', ', array_keys(Holidays::COUNTRIES))]);
}
if ($year === null) {
    respond(400, ['error' => sprintf('The year must be between %d and %d.', Holidays::MIN_YEAR, Holidays::MAX_YEAR)]);
}

try {
    $holidays = Holidays::summarize((new NagerClient())->publicHolidays($year, $country));
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(502, ['error' => 'The holiday service is not available right now. Please try again.']);
}

respond(200, [
    'country' => Holidays::COUNTRIES[$country],
    'year' => $year,
    'count' => count($holidays),
    'next' => Holidays::next($holidays, date('Y-m-d')),
    'holidays' => $holidays,
]);
