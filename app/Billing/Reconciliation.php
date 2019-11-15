<?php

namespace App\Support\Billing;

use App\Models\Charge;

class Reconciliation
{
    /**
     * @param  \App\Models\Charge  $charge
     * @return string
     */
    public static function encode(Charge $charge) : string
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
        , $charge->only(
            'sanborns_id',
            'sale_date',
            'store',
            'transaction_code',
            'payment_plan',
            'sequence',
            'sku',
            'amount',
            'defer_days',
            'reference'
        ));
    }
}
