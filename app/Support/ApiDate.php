<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * Формат временных меток API по ISO-8601: 2032-01-31T21:59:35.000Z
 */
class ApiDate
{
    public static function format(?DateTimeInterface $date): ?string
    {
        if ($date === null) {
            return null;
        }

        return Carbon::instance($date)->utc()->format('Y-m-d\TH:i:s.v\Z');
    }
}
