<?php

namespace App\Nova\Dashboards;

use NovaComponents\Billing\Billing as BillingCard;
use Laravel\Nova\Dashboard;

class Billing extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        return [
            (new BillingCard)->width('full'),
        ];
    }

    /**
     * Get the URI key for the dashboard.
     *
     * @return string
     */
    public static function uriKey()
    {
        return 'billing';
    }
}
