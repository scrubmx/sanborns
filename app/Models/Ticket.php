<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use Traits\Presentable;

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
        'event_id',
        'user_id',
        'folio',
        'price',
        'access',
        'zone',
        'row',
        'seat',
        'valid_to',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['valid_to', 'redeemed_at'];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\TicketPresenter::class;

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function event() : BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
