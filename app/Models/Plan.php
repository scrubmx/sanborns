<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $sanborns_id
 * @property string $name
 * @property string $description
 * @property int $amount
 * @property string $interval
 * @property int $frequency
 * @property int $trial_days
 */
class Plan extends Model
{
    use Traits\Presentable;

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
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'sanborns_id',
        'name',
        'description',
        'amount',
        'interval',
        'frequency',
        'trial_days',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'amount' => 'int',
        'frequency' => 'int',
        'trial_days' => 'int',
    ];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\PlanPresenter::class;
}
