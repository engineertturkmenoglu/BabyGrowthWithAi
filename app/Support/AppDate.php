<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * datetime-local ve date input ciktilarini her zaman config('app.timezone') ile yorumlar.
 * Sunucu PHP'si UTC iken bile TR saati dogru kaydedilir / gosterilir.
 */
final class AppDate
{
    public static function fromDateTimeLocal(string $value): Carbon
    {
        $tz = config('app.timezone');
        $v = trim($value);

        try {
            return Carbon::createFromFormat('Y-m-d\TH:i', $v, $tz);
        } catch (\Throwable) {
            return Carbon::parse($v, $tz);
        }
    }

    public static function fromDateInput(string $value): Carbon
    {
        $tz = config('app.timezone');

        return Carbon::createFromFormat('Y-m-d', trim($value), $tz)->startOfDay();
    }
}
