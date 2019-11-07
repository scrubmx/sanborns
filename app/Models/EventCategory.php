<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon $deleted_at
 */
class EventCategory extends Model
{
    use Traits\Sluggable,
        Traits\Presentable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\EventCategoryPresenter::class;

    /**
     * Return the column name to generate the slug from.
     *
     * @return string
     */
    public function buildSlugFrom() : string
    {
        return 'name';
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Define a one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function events() : HasMany
    {
        return $this->hasMany(Event::class, 'category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Query Scopes
    |--------------------------------------------------------------------------
    */
    /**
     * Check if the category not empty.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOnlyWithTickets($query)
    {
        return $query->whereHas('tickets', function ($query) {
            $query->latest()->future();
        });
    }
}
