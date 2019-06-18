<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $email
 * @property string $token
 * @property \Illuminate\Support\Carbon $expires_at
 * @property-read string $link
 */
class AutoLogin extends Model
{
    use Traits\Immutables;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'token';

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
    protected $fillable = ['email'];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['expires_at'];

    /**
     * The attributes that should not be mutated once they are set.
     *
     * @var array
     */
    protected $immutables = ['expires_at', 'token'];

    /**
     * The name of the "expires at" column.
     *
     * @var string
     */
    const EXPIRES_AT = 'expires_at';

    /**
     * The "booting" method of the model.
     *
     * @overrides \Illuminate\Database\Eloquent\Model
     *
     * @return void
     */
    public static function boot()
    {
        parent::boot();

        // Use global scope to omit expired models from any query
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where(static::EXPIRES_AT, '>=', now())->orWhereNull(static::EXPIRES_AT);
        });

        // Set a default value for the expires at column
        static::creating(function (self $model) {
            if (! $model->token) {
                $model->setAttribute('token', $model->generateToken());
            }
        });
    }

    /**
     * Generate a 60 character long token.
     *
     * @return $this
     */
    protected function generateToken()
    {
        return bcrypt(str_random(60));
    }

    /**
     * @return string
     */
    public function getLinkAttribute()
    {
        return route('login.auto', $this->only('email', 'token'));
    }

    /**
     * Define an inverse one-to-one or many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }
}
