<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @param int $user_id
 * @param string $state
 * @param string $subject
 * @param string $location
 * @param \Illuminate\Support\Carbon $sent_at
 * @param \Illuminate\Support\Carbon $opened_at
 * @param \App\Models\User $user
 */
class UserEmail extends Model
{
    use Traits\Presentable;

    /**
     * The attributes that are false.
     *
     * @var array
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'state',
        'subject',
        'sent_at',
        'opened_at',
        'location'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'sent_at',
        'opened_at',
    ];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\UserEmailPresenter::class;

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
