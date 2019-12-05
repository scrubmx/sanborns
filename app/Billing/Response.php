<?php

namespace App\Billing;

use App\Models\Charge;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Response extends Sanborns
{
    /**
     * Decode a the entire response file.
     *
     * @param  string  $encoded
     * @return \Illuminate\Support\Collection[\App\Models\Charge]
     */
    public function decode(string $encoded) : Collection
    {
        $encoded = preg_replace('/\\r/', '', $encoded);

        $lines = explode(self::CHAR_EOL, $encoded);

        return collect($lines)
            ->filter()
            ->reject(function ($line) {
                return Str::startsWith($line, ['HEADER', 'TRAILER']);
            })
            ->map([$this, 'decodeCharge'])
            ->values();
    }

    /**
     * Decode a single charge row.
     *
     * @param  string  $line
     * @return \App\Models\Charge
     */
    public function decodeCharge(string $line) : Charge
    {
        preg_match('/^
            (?P<sanborns_id>\d{13})
            (?P<sale_date>\d{8})
            (?P<store>\d{5})
            (?P<transaction_code>\d{4})
            (?P<payment_plan>\d{2})
            (?P<sequence>\d{3})
            (?P<sku>\d{8})
            (?P<amount>\d{10})
            (?P<response_code>\d{2})
            (?P<reference>\d{14})/Sx', $line, $matches, PREG_UNMATCHED_AS_NULL);

        return new Charge($matches);
    }
}
