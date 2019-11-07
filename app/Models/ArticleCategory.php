<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \Illuminate\Support\Collection $articles
 */
class ArticleCategory extends Model
{
    use Traits\Presentable,
        Traits\Sluggable,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * The relationship counts that should be eager loaded on every query.
     *
     * @var array
     */
    protected $withCount = [
        'articles',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Return the column name to generate the slug from.
     *
     * @return string
     */
    public function buildSlugFrom() : string
    {
        return 'name';
    }

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\ArticleCategoryPresenter::class;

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
    public function articles() : HasMany
    {
        return $this->hasMany(Article::class, 'category_id');
    }
}
