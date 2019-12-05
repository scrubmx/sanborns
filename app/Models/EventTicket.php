<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property string $event_id
 * @property string $folio
 * @property string $price
 * @property string $service_charge
 * @property string $access
 * @property string $zone
 * @property string $row
 * @property string $seat
 * @property \Illuminate\Support\Carbon $redeemed_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \App\Models\Event $event
 * @property \App\Models\User $user
 */
class EventTicket extends Model
{
    use Traits\Immutables,
        Traits\Presentable,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'user_id',
        'event_id',
        'folio',
        'price',
        'service_charge',
        'access',
        'zone',
        'row',
        'seat',
        'redeemed_at',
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
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\EventTicketPresenter::class;

    /**
     * Mark the ticket as redeemed.
     *
     * @param  array  $options
     * @return bool
     */
    public function redeem(array $options = []) : bool
    {
        $this->setAttribute('user_id', $options['user_id'] ?? $this->user_id);

        if (! $this->user_id || $this->fireModelEvent('redeeming') === false) {
            return false;
        }

        if ($saved = $this->forceFill(['redeemed_at' => $this->freshTimestamp()])->save($options)) {
            $this->fireModelEvent('redeemed');
        }

        return $saved;
    }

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
        return $this->belongsTo(Event::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
