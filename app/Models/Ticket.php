<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $ticket_id
 * @property bool $redeemed
 * @property string $redeem_token
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \App\Models\Event $event
 * @property \App\Models\User $user
 */
class Ticket extends Model
{
    use Traits\Presentable;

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
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['redeemed_at'];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\TicketPresenter::class;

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
