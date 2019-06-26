<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{ Model, SoftDeletes };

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
        'published_at',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['valid_to', 'deleted_at', 'published_at'];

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
