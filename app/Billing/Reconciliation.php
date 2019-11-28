<?php

namespace App\Billing;

use App\Models\Charge;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Reconciliation
{
    const CHAR_BLANK = '';
    const CHAR_SPACE = ' ';
    const CHAR_EOL = PHP_EOL;

    /**
     * @var \App\Billing\Importer
     */
    private $importer;

    /**
     * Reconciliation constructor.
     *
     * @param \App\Billing\Importer $importer
     */
    public function __construct(Importer $importer)
    {
        $this->importer = $importer;
    }

    /**
     * Import and decode the provided file or uploaded file instance.
     *
     * @param  \Illuminate\Http\UploadedFile|string  $file
     * @param  string|null  $disk
     * @return \Illuminate\Support\Collection
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function import($file, ?string $disk = null) : Collection
    {
        $fileContents = $this->importer->import($file, $disk);

        return $this->decode($fileContents);
    }

    /**
     * Decode a the entire reconciliation file.
     *
     * @param  string  $encoded
     * @return \Illuminate\Support\Collection[\App\Models\Charge]
     */
    public function decode(string $encoded) : Collection
    {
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
            (?P<reference>\d{13})$/Sx', $line, $matches, PREG_UNMATCHED_AS_NULL);

        return new Charge($matches);
    }

    /**
     * Encode a collection of charges.
     *
     * @param  \Illuminate\Support\Collection  $charges
     * @return string
     */
    public function encode(Collection $charges) : string
    {
        return $charges->filter()
            ->transform([$this, 'encodeCharge'])
            ->prepend($this->encodeHeader())
            ->push($this->encodeTrailer($charges))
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
     * @return string
     */
    protected function encodeHeader() : string
    {
        return sprintf('HEADER'.date('Ymd').'%+ 55s', self::CHAR_SPACE);
    }

    /**
     * Return an encoded string representation of the trailer.
     *
     * @param  \Illuminate\Support\Collection  $charges
     * @return string
     */
    protected function encodeTrailer(Collection $charges) : string
    {
        return vsprintf(
            'TRAILER'.date('Ymd').
            '%+06u'  . // records (length: 6)
            '%+010u' . // amount (length: 10)
            '%+ 38s'   // filler (length: 38)
        , [
            $charges->count(),
            $charges->sum('amount'),
            self::CHAR_SPACE,
        ]);
    }
}
