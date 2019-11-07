<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $folio
 * @property string $brand
 * @property \Illuminate\Support\Carbon $expires_at
 * @property \Illuminate\Support\Carbon $redeemed_at
 * @property \App\Models\User $user
 */
class Cinema extends Model
{
    use Traits\Presentable;

    public const BRAND_CINEMEX = 'cinemex';
    public const BRAND_CINEPOLIS = 'cinepolis';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cinema';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'folio',
        'brand',
        'expires_at',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'redeemed_at',
    ];


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'expires_at' => 'date',
        'user_id' => 'int',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\CinemaPresenter::class;

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
