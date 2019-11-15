<?php

namespace App\Support\Billing;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Response
{
    /**
     * Decode regex pattern for each line of the response file.
     *
     * @var string
     */
    protected static $pattern = '/^
        (?P<sanborns_id>\d{13})
        (?P<sale_date>\d{8})
        (?P<store>\d{5})
        (?P<transaction_code>\d{4})
        (?P<payment_plan>\d{2})
        (?P<sequence>\d{3})
        (?P<sku>\d{8})
        (?P<amount>\d{10})
        (?P<response_code>\d{2})
        (?P<reference>\d{14})$/Sx';

    /**
     * @param  string  $filePath
     * @param  string|null  $disk
     */
    public static function import($filePath, string $disk = null)
    {
        //
    }

    /**
     * @param  string  $encoded
     * @return \Illuminate\Support\Collection
     */
    public static function decode(string $encoded)
    {
        $lines = explode("\n", $encoded);

        return collect($lines)
            ->reject(function ($line) {
                return Str::startsWith($line, ['HEADER', 'TRAILER']);
            })
            ->reject(function ($line) {
                return trim($line) === '';
            })
            ->map(function ($line) {
                preg_match(static::$pattern, $line, $matches, PREG_UNMATCHED_AS_NULL);

                return $matches;
            })
            ->transform(function ($match) {
                return [
                    'sanborns_id' => (int) $match['sanborns_id'],
                    'sale_date' => Carbon::createFromFormat('Ymd', $match['sale_date'], 'America/Mexico_City')->startOfDay(),
                    'store' => (int) $match['store'],
                    'transaction_code' => (int) $match['transaction_code'],
                    'payment_plan' => $match['payment_plan'],
                    'sequence' => $match['sequence'],
                    'sku' => (int) $match['sku'],
                    'amount' => (int) $match['amount'],
                    'response_code' => $match['response_code'],
                    'reference' => (int) $match['reference'],
                ];
            })
            ->values();
    }
}
