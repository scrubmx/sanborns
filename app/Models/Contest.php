<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\{ Model, SoftDeletes, Builder };

/**
 * @property string $id
 * @property string $title
 * @property string $slug
 * @property string $subtitle
 * @property string $content
 * @property string $excerpt
 * @property string $web
 * @property string $legal
 * @property string $index_image
 * @property string $single_image
 * @property string $status
 * @property string $category
 * @property \Illuminate\Support\Carbon $valid_to
 * @property \Illuminate\Support\Carbon $published_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Collection $questions
 */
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
        'valid_to',
        'deleted_at',
        'published_at'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['valid_to'];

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
        return $query->where('valid_to', '>=', $this->freshtimestamp());
    }

    /**
     * Scope closed contests.
     *
     * @param  \Illuminate\Database\Eloquent\Builder
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeClosed(Builder $query) : Builder
    {
        return $query->where('valid_to', '<', $this->freshtimestamp());
    }
}
