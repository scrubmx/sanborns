<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\{ HasOne, BelongsToMany };

/**
 * @property int $id
 * @property int $sanborns_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $location
 * @property string $password
 * @property string $provisional_password
 * @property string $remember_token
 * @property \Illuminate\Support\Carbon $birthday
 * @property \Illuminate\Support\Carbon $first_login
 * @property \Illuminate\Support\Carbon $last_login
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Collection $roles
 */
class User extends Authenticatable
{
    use Notifiable,
        Searchable,
        SoftDeletes,
        Traits\Presentable,
        Traits\Broadcasts;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'location',
        'password',
        'birthday',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = ['birthday' => 'date'];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\UserPresenter::class;

    /**
     * Check if the user is the owner of the provided model.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $related
     * @param  string  $column
     * @return bool
     */
    public function owns(Model $related, $column = 'user_id') : bool
    {
        return ($key = $this->getKey()) && (int) $key === (int) $related->$column;
    }

    /*
    |--------------------------------------------------------------------------
    | Model Accessors / Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * @param  string|null  $value
     * @return self
     */
    public function setProvisionalPasswordAttribute($value) : self
    {
        $this->attributes['provisional_password'] = $value and $this->password = Hash::make($value);

        return $this;
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Define a one-to-one relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function subscription() : HasOne
    {
        return $this->hasOne(Subscription::class);
    }

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function experiences() : BelongsToMany
    {
        return $this->belongsToMany(Experience::class, 'user_experiences')
                    ->withPivot('redeemed_at', 'redeem_token');
    }

    /**
     * Define a many-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function benefits() : BelongsToMany
    {
        return $this->belongsToMany(Benefit::class, 'user_benefit')
                    ->using(Relations\UserBenefit::class)
                    ->withPivot('redeemed_at');
    }

    /**
     * Define a many-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles() : BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function tickets() : BelongsToMany
    {
        return $this->belongsToMany(Ticket::class, 'user_ticket')
                    ->using(Relations\UserTicket::class)
                    ->withPivot('redeemed', 'redeem_token', 'folio', 'created_at')
                    ->orderBy('user_ticket.updated_at', 'desc');
    }
}
