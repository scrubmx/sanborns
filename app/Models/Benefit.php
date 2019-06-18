<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\{ Model, Builder, SoftDeletes };

class Benefit extends Model
{
    use Traits\Publishable,
        Traits\Sluggable,
        Traits\Presentable,
        Traits\Expiration,
        SoftDeletes;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
   protected $dates = ['valid_from', 'valid_to', 'published_at', 'deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'cities',
        'discount',
        'content',
        'web',
        'legal',
        'status',
        'valid_from',
        'valid_to',
        'excerpt',
        'deleted_at',
        'published_at'
    ];

    /**
     * Return the column name to generate the slug from.
     *
     * @return string
     */
    public function buildSlugFrom() : string
    {
        return 'title';
    }

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\BenefitPresenter::class;

    /**
     * Generate a new redeem token for the given user.
     *
     * @return string
     */
    public function newRedeemToken() : string
    {
        return strtoupper(uniqid(date('Ymd')));
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Define an inverse one-to-one or many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category() : BelongsTo
    {
        return $this->belongsTo(BenefitCategory::class, 'category_id');
    }

    /**
     * Define an inverse one-to-one or many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function alliance() : BelongsTo
    {
        return $this->belongsTo(Alliance::class, 'ally_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeValid($query) : Builder
    {
        return $query->latest()->where('valid_to', '>', $this->freshTimestamp());
    }

    /**
     * Scope past benefits.
     *
     * @param  \Illuminate\Database\Eloquent\Builder
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInvalid(Builder $query) : Builder
    {
        return $query->where('valid_to', '<', $this->freshTimestamp());
    }
}
