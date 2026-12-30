# Public holidays

![CI](https://github.com/harunbukvic/web-lab13-praznici/actions/workflows/ci.yml/badge.svg)

A small PHP app that shows the public holidays of a country for a chosen year.
Lab 13, IT 2001 Web Programming.

## How it works

The page calls `api/holidays.php`, and that endpoint calls the public API [Nager.Date](https://date.nager.at). The browser never calls Nager.Date directly.

| Endpoint | Answer |
| --- | --- |
| `GET api/holidays.php?country=BA&year=2027` | the holidays and the next upcoming one |
| `GET api/health.php` | the status and the commit that is live |

- `src/NagerClient.php` sends the request to the public API
- `src/Holidays.php` has pure functions that turn the answer into what the page needs
- `tests/HolidaysTest.php` tests those functions with fake answers, without the network

## Run it locally

PHP 8.3 with the curl extension and Composer are needed.

```
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
```
