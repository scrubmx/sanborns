<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{ Model, SoftDeletes };

class CancellationReason extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'body',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['created_at'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'reason_id');
    }
}

