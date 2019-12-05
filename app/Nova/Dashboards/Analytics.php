<?php

namespace App\Nova\Dashboards;

use App\Nova\Metrics\NewSubscriptions;
use App\Nova\Metrics\NewUsers;
use App\Nova\Metrics\SubscriptionsPerDay;
use App\Nova\Metrics\UsersPerDay;
use Laravel\Nova\Dashboard;

class Analytics extends Dashboard
{
    /**
     * Get the displayable name of the dashboard.
     *
     * @return string
     */
    public static function label()
    {
        return 'Analytics';
    }

    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        return [
            (new NewUsers)->width('2/5'),
            (new UsersPerDay)->width('3/5'),
            (new NewSubscriptions)->width('2/5'),
            (new SubscriptionsPerDay)->width('3/5'),
        ];
    }

    /**
     * Get the URI key for the dashboard.
     *
     * @return string
     */
    public static function uriKey()
    {
        return 'analytics';
    }
}
