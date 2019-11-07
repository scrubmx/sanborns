<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property int $user_id
 * @property string $plan_id
 * @property \Illuminate\Support\Carbon $started_at
 * @property \Illuminate\Support\Carbon $trial_end
 * @property \Illuminate\Support\Carbon $billing_cycle_start
 * @property \Illuminate\Support\Carbon $billing_cycle_end
 * @property \Illuminate\Support\Carbon $canceled_at
 * @property \Illuminate\Support\Carbon $grace_period_until
 * @property \Illuminate\Support\Carbon $next_billing_date
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \App\Models\Plan $plan
 * @property \App\Models\User $user
 * @property-write \Illuminate\Support\Carbon $next_payment_date
 */
class Subscription extends Model
{
    use Traits\Immutables,
        Traits\Presentable;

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
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['next_payment_date'];

    /**
     * The attributes that should not be mutated once they are set.
     *
     * @var array
     */
    protected $immutables = ['id', 'started_at'];

    /**
     * These are extra user-defined events observers may subscribe to.
     *
     * @var array
     */
    protected $observables = [
        'canceling',
        'canceled',
        'reactivating',
        'reactivated',
        'renewing',
        'renewed',
        'starting',
        'started',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'started_at',
        'trial_end',
        'billing_cycle_start',
        'billing_cycle_end',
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
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\SubscriptionPresenter::class;

    /**
     * Mark a subscription as cancelled.
     *
     * @param  array  $options
     * @return bool
     */
    public function cancel(array $options = []) : bool
    {
        if ($this->isCanceled() || $this->fireModelEvent('canceling') === false) {
            return false;
        }

        $this->forceFill([
            'canceled_at' => now(),
            'grace_period_until' => $this->isTrialing() ? $this->trial_end : $this->billing_cycle_end,
        ]);

        if ($saved = $this->save($options)) {
            $this->fireModelEvent('canceled');
        }

        return $saved;
    }

    /**
     * Update a subscription billing timestamps (according to the related plan).
     *
     * @param  array  $options
     * @return bool
     */
    public function renew(array $options = []) : bool
    {
        if ($this->isNotStarted()) {
            return $this->start($options);
        }

        if ($this->fireModelEvent('renewing') === false) {
            return false;
        }

        if ($wasCancelled = $this->isCanceled()) {
            if ($this->fireModelEvent('reactivating') === false) {
                return false;
            }
        }

        $saved = $this->forceFill([
            'billing_cycle_start' => now(),
            'billing_cycle_end' => now()->addMonthsWithOverflow($this->plan->frequency),
            'canceled_at' => null,
            'grace_period_until' => null,
        ])->save($options);

        if ($saved) {
            if ($wasCancelled) {
                $this->fireModelEvent('reactivated');
            }

            $this->fireModelEvent('renewed');
        }

        return $saved;
    }

    /**
     * Mark a subscription as started.
     *
     * @param  array  $options
     * @return bool
     */
    public function start(array $options = []) : bool
    {
        if ($this->isStarted()) {
            return false;
        }

        if ($this->fireModelEvent('starting') === false) {
            return false;
        }

        $trialDays = (int) $this->plan->trial_days;

        $this->forceFill([
            'started_at' => now(),
            'trial_end' => $trialDays ? now()->addDays($trialDays) : null   ,
            'billing_cycle_start' => $trialDays ? now()->addDays($trialDays) : now(),
            'billing_cycle_end' => $trialDays ? now()->addDays($trialDays)->addMonthsWithOverflow($this->plan->frequency) : now()->addMonthsWithOverflow($this->plan->frequency),
        ]);

        if ($saved = $this->save($options)) {
            $this->fireModelEvent('started');
        }

        return $saved;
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
    public function isTrialing() : bool
    {
        return (bool) optional($this->trial_end)->isFuture();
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
    | Eloquent Accessors and Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * @used-by \App\Models\Subscription::$appends
     * @return string|null
     */
    protected function getNextPaymentDateAttribute() : ?string
    {
        return $this->isTrialing() ? $this->trial_end : $this->billing_cycle_end;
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
