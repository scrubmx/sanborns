<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\{ Model, SoftDeletes, Builder };

class Contest extends Model
{
    use Traits\Sluggable,
        Traits\Publishable,
        Traits\Presentable,
        Traits\Expiration,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'subtitle',
        'content',
        'excerpt',
        'web',
        'legal',
        'status',
        'closing_at',
        'deleted_at',
        'published_at'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at', 'published_at', 'closing_at'];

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
    protected $presenter = Presenters\ContestPresenter::class;

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function questions() : HasMany
    {
        return $this->hasMany(Question::class, 'contest_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Active contests scope
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query) : Builder
    {
        return $query->where('closing_at', '>=', $this->freshtimestamp());
    }

    /**
     * Scope closed contests.
     *
     * @param  \Illuminate\Database\Eloquent\Builder
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeClosed(Builder $query) : Builder
    {
        return $query->where('closing_at', '<', $this->freshtimestamp());
    }
}
