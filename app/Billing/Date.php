<?php

namespace App\Billing;

use Illuminate\Support\Carbon;

class Date
{
    /**
     * Return the encoded date in format "Ymd".
     *
     * @param  \Illuminate\Support\Carbon|string|null  $date
     * @return string
     */
    public static function encode($date = null) : string
    {
        switch (true) {
            case is_string($date):
                if (preg_match('/\d{8}$/', $date)) {
                    return $date;
                }
                if (preg_match('/(\d{2})\/(\d{2})\/(\d{4})/', $date)) {
                    return Carbon::createFromFormat('d/m/Y', $date)->format('Ymd');
                }
                if (preg_match('/(\d{2})-(\d{2})-(\d{4})/', $date)) {
                    return Carbon::createFromFormat('d-m-Y', $date)->format('Ymd');
                }

                return Carbon::parse($date)->format('Ymd');
            case $date instanceof \DateTime:
                return $date->format('Ymd');
            case is_null($date):
            default:
                return Carbon::now()->format('Ymd');
        }
    }
}
