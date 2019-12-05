<?php

namespace App\Nova;

use App\Nova\Lenses\ActiveUsers;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Badge;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Panel;

class User extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\User
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\User::class;

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = self::GROUP_CUSTOMERS;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'sanborns_id', 'name', 'email', 'phone',
    ];

    /**
     * Indicates if the resource should be globally searchable.
     *
     * @var bool
     */
    public static $globallySearchable = true;

    /**
     * Get the search result subtitle for the resource.
     *
     * @return string
     */
    public function subtitle()
    {
        return $this->resource->email;
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            Text::make('Sanborns ID')
                ->help('Sanborns internet number')
                ->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:191'),

            Text::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:191'),


            Text::make('Gender')
                ->onlyOnDetail(),

            Text::make('Phone')
                ->onlyOnDetail(),

            Text::make('State')
                ->onlyOnDetail(),

            Date::make('Birthday')
                ->exceptOnForms(),

            Date::make('Created At')
                ->exceptOnForms(),

            Date::make('Updated At')
                ->onlyOnDetail(),

            new Panel('Subscription', $this->subscriptionFields()),

            HasMany::make('Charges')
                ->onlyOnDetail(),
        ];
    }

    /**
     * Get the subscription fields for the resource.
     *
     * @return array
     */
    protected function subscriptionFields()
    {
        /** @var \App\Models\Subscription $subscription */
        if (! $subscription = $this->resource->subscription) {
            return [];
        }

        return [
            Text::make('ID',  function () use ($subscription) {
                return $subscription->id;
            })->onlyOnDetail(),

            Badge::make('Status', function () use ($subscription) {
                switch (true) {
                    case $subscription->isTrialing():
                        return 'trial';
                    case $subscription->isCanceled() && $subscription->isPaid():
                        return 'grace period';
                    case $subscription->isPaid():
                        return 'active';
                    case $subscription->isCanceled():
                        return 'canceled';
                    case $subscription->isNotStarted():
                    default:
                        return 'none';
                }
            })->map([
                'trial' => 'success',
                'active' => 'success',
                'grace period' => 'warning',
                'canceled' => 'danger',
                'none' => 'info',
            ])->onlyOnDetail(),

            Text::make('Started At',  function () use ($subscription) {
                return optional($subscription->started_at)->format('Y-m-d') ?? '—';
            })->onlyOnDetail(),

            Text::make('Trial End',  function () use ($subscription) {
                return optional($subscription->trial_end)->format('Y-m-d') ?? '—';
            })->onlyOnDetail(),

            Text::make('Paid At',  function () use ($subscription) {
                return optional($subscription->paid_at)->format('Y-m-d') ?? '—';
            })->onlyOnDetail(),

            Text::make('Paid Until',  function () use ($subscription) {
                return optional($subscription->paid_until)->format('Y-m-d') ?? '—';
            })->onlyOnDetail(),

            Text::make('Next Payment Date',  function () use ($subscription) {
                return optional($subscription->next_payment_date)->format('Y-m-d') ?? '—';
            })->onlyOnDetail(),

            Text::make('Canceled At',  function () use ($subscription) {
                return optional($subscription->canceled_at)->format('Y-m-d') ?? '—';
            })->onlyOnDetail(),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [
            new ActiveUsers,
        ];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}
