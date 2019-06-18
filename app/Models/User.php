<?php

namespace App\Models;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\{ HasOne, HasMany, BelongsToMany };

/**
 * @property string $name
 * @property string $location
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property \Illuminate\Support\Carbon|null $birthday
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Collection $roles
 */
class User extends Authenticatable
{
    use Notifiable,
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
        'location',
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
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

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
        return (int) $this->getKey() === (int) $related->$column;
    }

    /**
     * Check if the user is a site administrator.
     *
     * @return bool
     */
    public function isAdmin() : bool
    {
        return $this->roles->contains('slug', 'administrator');
    }

    /**
     * Check if the user is a site administrator.
     *
     * @return bool
     */
    public function isNotAdmin() : bool
    {
        return ! $this->isAdmin();
    }

    /**
     * Check if the user has an active account.
     *
     * @return bool
     */
    public function isAnalyst() : bool
    {
        return $this->roles->contains('slug', 'analyst');
    }

    /**
     * Check if the user has an active account.
     *
     * @return bool
     */
    public function isActive()
    {
        return is_null($this->deleted_at);
    }

    /**
     * @deprecated
     * @return bool
     */
    public function isAuthorized() : bool
    {
        return $this->isAdmin() || $this->hasActivePlan();
    }

    /**
     * Check if the user has an active account.
     *
     * @return bool
     */
    public function hasBeenCancelled()
    {
        return optional($this->cancelled_at);
    }

    /**
     * @return bool
     * @todo write a test for this function
     */
    public function hasActivePlan() : bool
    {
        return $this->subscription && $this->subscription->isActive();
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
     * Define a many-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles() : BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_role')
                    ->using(Relations\UserRole::class)
                    ->withTimestamps();
    }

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
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function eventsTickets() : BelongsToMany
    {
        return $this->belongsToMany(Ticket::class, 'user_ticket')
                    ->using(Relations\UserTicket::class)
                    ->withPivot('redeemed', 'redeem_token', 'folio', 'created_at')
                    ->orderBy('user_ticket.updated_at', 'desc');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function contestScore() : BelongsToMany
    {
        return $this->belongsToMany(Contest::class, 'user_contest_score')
                    ->using(Relations\UserContestScore::class)
                    ->withPivot('redeem_token');
    }

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cinema() : HasMany
    {
        return $this->hasMany(Cinema::class);
    }

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function emails() : HasMany
    {
        return $this->hasMany(UserEmail::class)->oldest('sent_at');
    }

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\belongsToMany
     */
    public function experiences() : BelongsToMany
    {
        return $this->belongsToMany(Experience::class, 'user_experiences')
                    ->using(Relations\UserExperiences::class)
                    ->withPivot('redeemed_at', 'redeem_token');
    }
}
