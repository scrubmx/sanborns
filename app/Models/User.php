<?php

namespace App\Models;

use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Scout\Searchable;

/**
 * @property int $id
 * @property int $sanborns_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $state
 * @property string $password
 * @property string $provisional_password
 * @property string $remember_token
 * @property \Illuminate\Support\Carbon $birthday
 * @property \Illuminate\Support\Carbon $first_login
 * @property \Illuminate\Support\Carbon $last_login
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \App\Models\Subscription $subscription
 * @property \Illuminate\Support\Collection $charges
 * @property \Illuminate\Support\Collection $roles
 * @property \Illuminate\Support\Collection $benefits
 * @property \Illuminate\Support\Collection $experiences
 * @property \Illuminate\Support\Collection $tickets
 */
class User extends Authenticatable implements HasLocalePreference
{
    use Traits\Broadcasts,
        Traits\Immutables,
        Traits\Presentable,
        Notifiable,
        Searchable,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'sanborns_id',
        'name',
        'email',
        'phone',
        'state',
        'birthday',
        'password',
        'provisional_password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'provisional_password', 'remember_token',
    ];

    /**
     * The attributes that should not be mutated once they are set.
     *
     * @var array
     */
    protected $immutables = ['first_login'];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'first_login', 'last_login',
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

    /**
     * Get the preferred locale of the entity.
     *
     * @return string|null
     */
    public function preferredLocale()
    {
        return 'es';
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
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function charges() : HasMany
    {
        return $this->hasMany(Charge::class, 'sanborns_id', 'sanborns_id')
                    ->latest('charges.created_at');
    }

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tickets() : HasMany
    {
        return $this->hasMany(EventTicket::class)
                    ->latest('event_tickets.redeemed_at');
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
                    ->withPivot('redeemed_at', 'deleted_at')
                    ->wherePivot('deleted_at', null)
                    ->latest('redeemed_at');
    }

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function experiences() : BelongsToMany
    {
        return $this->belongsToMany(Experience::class, 'user_experience')
                    ->using(Relations\UserExperience::class)
                    ->withPivot('redeemed_at', 'deleted_at')
                    ->wherePivot('deleted_at', null)
                    ->latest('redeemed_at');
    }

    /**
     * Define a many-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function trivias() : BelongsToMany
    {
        return $this->belongsToMany(Trivia::class, 'user_trivia')
                    ->using(Relations\UserTrivia::class)
                    ->withPivot('answered_at', 'score');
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
}
