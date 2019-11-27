<?php

namespace App\Billing;

use Illuminate\Support\Facades\Facade;

class ReconciliationFacade extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     *
     * @throws \RuntimeException
     */
    protected static function getFacadeAccessor()
    {
        return Reconciliation::class;
    }
}
