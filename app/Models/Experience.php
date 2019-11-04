<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{ Model, SoftDeletes };

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property string $legal
 * @property string $excerpt
 * @property string $location
 * @property string $category
 * @property string $reservable
 * @property int $stock
 * @property \Illuminate\Support\Carbon $valid_to
 * @property \Illuminate\Support\Carbon $published_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 */
class Experience extends Model
{
    use Traits\Sluggable,
        Traits\Publishable,
        Traits\Presentable,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'description',
        'location',
        'category',
        'legal',
        'stock',
        'valid_to',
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
    protected $presenter = Presenters\ExperiencePresenter::class;
}
