<?php

namespace App\Support\Billing;

use App\Models\Charge;
use Illuminate\Database\Eloquent\Collection;

class ChargeCollection extends Collection
{
    /**
     * @return string
     */
    public function encode( ) : string
    {
        return parent::transform(function (Charge $charge) : string {
            return Reconciliation::encode($charge);
        })->join(PHP_EOL);
    }
}
