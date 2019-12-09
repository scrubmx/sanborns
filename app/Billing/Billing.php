<?php

namespace App\Billing;

use App\Models\Charge;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Billing extends Sanborns
{
    /**
     * Get the billing filename for the provided date.
     *
     * @param  \Illuminate\Support\Carbon|string|null  $date
     * @param  int|null  $transaction
     * @return string
     */
    public function filename($date, ?int $transaction = null) : string
    {
        if (is_null($transaction) || $transaction === Charge::TRANSACTION_CODE_SALE) {
            $prefix = 'CGOWS_';
        }

        if ($transaction === Charge::TRANSACTION_CODE_CANCEL) {
            $prefix = 'DEVWS_';
        }

        return sprintf("%s_%d.txt", $prefix, Date::encode($date));
    }

    /**
     * Decode a the entire reconciliation file.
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
            ->transform([$this, 'decodeCharge'])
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
            (?P<defer_days>\d{3})
            (?P<reference>\d{13})/Sx', $line, $matches, PREG_UNMATCHED_AS_NULL);

        return new Charge($matches);
    }

    /**
     * Encode a collection of charges.
     *
     * @param  \Illuminate\Support\Collection|string|null  $charges
     * @param  \DateTime|string|null  $date
     * @return string
     */
    public function encode(Collection $charges, $date = null) : string
    {
        return $charges->filter()
            ->transform([$this, 'encodeCharge'])
            ->prepend($this->encodeHeader($date))
            ->push($this->encodeTrailer($charges, $date))
            ->push(self::CHAR_BLANK)
            ->join(self::CHAR_EOL);
    }

    /**
     * Encode a single charge instance.
     *
     * @param  \App\Models\Charge  $charge
     * @return string
     */
    public function encodeCharge(Charge $charge) : string
    {
        return vsprintf(
            "%+013u" . // sanborns_id
            "%+08u"  . // sale_date
            "%+05u"  . // store
            "%+04u"  . // transaction_code
            "%+02u"  . // payment_plan
            "%+03u"  . // sequence
            "%+08u"  . // sku
            "%+010u" . // amount
            "%+03u"  . // defer_days
            "%+013u"   // reference
        , [
            $charge->sanborns_id,
            $charge->sale_date->format('Ymd'),
            $charge->store,
            $charge->transaction_code,
            $charge->payment_plan,
            $charge->sequence,
            $charge->sku,
            $charge->amount,
            $charge->defer_days,
            $charge->reference
        ]);
    }

    /**
     * Return an encoded string representation of the header.
     *
     * @param  \DateTime|string|null  $date
     * @return string
     */
    protected function encodeHeader($date = null) : string
    {
        return sprintf("HEADER%d%+ 55s", Date::encode($date), self::CHAR_SPACE);
    }

    /**
     * Return an encoded string representation of the trailer.
     *
     * @param  \Illuminate\Support\Collection  $charges
     * @param  \DateTime|string|null  $date
     * @return string
     */
    protected function encodeTrailer(Collection $charges, $date = null) : string
    {
        return vsprintf(
            'TRAILER'.
            '%+08u'  . // date (length: 8)
            '%+06u'  . // records (length: 6)
            '%+010u' . // amount (length: 10)
            '%+ 38s'   // filler (length: 38)
        , [
            Date::encode($date),
            $charges->count(),
            $charges->sum('amount'),
            self::CHAR_SPACE,
        ]);
    }
}
