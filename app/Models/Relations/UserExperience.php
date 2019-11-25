<?php

namespace App\Models\Relations;

use App\Models\Traits\Immutables;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $user_id
 * @property int $experience_id
 * @property \Illuminate\Support\Carbon $redeemed_at
 * @property \Illuminate\Support\Carbon $deleted_at
 */
class UserExperience extends Pivot
{
    use Immutables,
        SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_experience';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'user_id' => 'int',
        'experience_id' => 'int',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['redeemed_at'];

    /**
     * The attributes that should not be mutated once they are set.
     *
     * @var array
     */
    protected $immutables = ['redeemed_at'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The "booting" method of the model.
     *
     * @overrides \Illuminate\Database\Eloquent\Relations\Pivot
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        // Set a default value for the redeemed at column
        static::creating(function (self $model) {
            $model->redeemed_at = $model->redeemed_at ?? $model->freshTimestamp();
        });
    }
}
