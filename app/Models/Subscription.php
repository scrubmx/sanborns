<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $customer_id
 * @property int $user_id
 * @property string $plan_id
 * @property string $provider
 * @property \Illuminate\Support\Carbon $started_at
 * @property \Illuminate\Support\Carbon $trial_start
 * @property \Illuminate\Support\Carbon $trial_end
 * @property \Illuminate\Support\Carbon $billing_cycle_start
 * @property \Illuminate\Support\Carbon $billing_cycle_end
 * @property \Illuminate\Support\Carbon $canceled_at
 * @property \Illuminate\Support\Carbon $grace_period_until
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \App\Models\Plan $plan
 * @property \App\Models\User $user
 */
class Subscription extends Model
{
    use Traits\Immutables,
        Traits\Presentable;

    /**
     * These are extra user-defined events observers may subscribe to.
     *
     * @var array
     */
    protected $observables = [
        'canceling',
        'canceled',
        'renewing',
        'renewed',
        'starting',
        'started',
    ];

    /**
     * The attributes that should not be mutated once they are set.
     *
     * @var array
     */
    protected $immutables = ['id', 'started_at'];

    /**
     * The "type" of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'started_at',
        'billing_cycle_start',
        'billing_cycle_end',
        'trial_start',
        'trial_end',
        'canceled_at',
        'grace_period_until',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = ['user_id' => 'int'];

    /**
     * The event map for the model.
     *
     * @var array
     */
    protected $dispatchesEvents = [
        'updated' => \App\Events\SubscriptionUpdated::class,
    ];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\SubscriptionPresenter::class;

    /**
     * Mark a subscription as cancelled.
     *
     * @param  \DateTime|string|null  $canceled_at
     * @return bool
     */
    public function cancel($canceled_at = null) : bool
    {
        if ($this->isCanceled() || $this->fireModelEvent('canceling') === false) {
            return false;
        }

        $this->forceFill([
            'canceled_at' => $canceled_at ?? now(),
            'grace_period_until' => $this->isTrialing() ? $this->trial_end : $this->billing_cycle_end,
        ]);

        if ($saved = $this->save()) {
            $this->fireModelEvent('canceled');
        }

        return $saved;
    }

    /**
     * Update a subscription billing timestamps (according to the related plan).
     *
     * @param  array  $attributes
     * @return bool
     */
    public function renew(array $attributes = [])
    {
        if ($this->fireModelEvent('renewing') === false) {
            return false;
        }

        $this->forceFill([
            'canceled_at' => null,
            'grace_period_until' => null,
            'billing_cycle_start' => $attributes['billing_cycle_start'] ?? now(),
            'billing_cycle_end' => $attributes['billing_cycle_end'] ?? now()->addMonthsWithOverflow($this->plan->frequency),
        ]);

        if ($saved = $this->save()) {
            $this->fireModelEvent('renewed');
        }

        return $saved;
    }

    /**
     * Update a subscription billing timestamps (according to the related plan).
     *
     * @param  array  $attrs
     * @return bool
     */
    public function start(array $attrs = [])
    {
        if ($this->isStarted() || $this->fireModelEvent('starting') === false) {
            return false;
        }

        $this->forceFill([
            'started_at' => $attrs['started_at'] ?? now(),
            'billing_cycle_start' => $attrs['billing_cycle_start'] ?? now(),
            'billing_cycle_end' => $attrs['billing_cycle_end'] ?? now()->addMonthsWithOverflow($this->plan->frequency),
        ]);

        if ($saved = $this->save()) {
            $this->fireModelEvent('started');
        }

        return $saved;
    }

    /**
     * @return bool
     */
    public function isActive() : bool
    {
        return optional($this->billing_cycle_end)->isFuture() || $this->isTrialing() || $this->isOnGracePeriod();
    }

    /**
     * @return bool
     */
    public function isNotActive() : bool
    {
        return ! $this->isActive();
    }

    /**
     * @return bool
     */
    public function isStarted() : bool
    {
        return (bool) optional($this->started_at)->isPast();
    }

    /**
     * @return bool
     */
    public function isNotStarted() : bool
    {
        return ! $this->isStarted();
    }

    /**
     * @return bool
     */
    public function isTrialing() : bool
    {
        return optional($this->trial_start)->isPast() && optional($this->trial_end)->isFuture();
    }

    /**
     * @return bool
     */
    public function isNotTrialing() : bool
    {
        return ! $this->isTrialing();
    }

    /**
     * @return bool
     */
    public function isCanceled() : bool
    {
        return (bool) optional($this->canceled_at)->isPast();
    }

    /**
     * @return bool
     */
    public function isNotCanceled() : bool
    {
        return ! $this->isCanceled();
    }

    /**
     * @return bool
     */
    public function isOnGracePeriod() : bool
    {
        return $this->isCanceled() && optional($this->grace_period_until)->isFuture();
    }

    /**
     * @return bool
     */
    public function isNotOnGracePeriod() : bool
    {
        return ! $this->isOnGracePeriod();
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Define an inverse one-to-one or many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function plan() : BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Define an inverse one-to-one or many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
