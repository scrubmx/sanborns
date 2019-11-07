<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $web
 * @property string $content
 * @property string $excerpt
 * @property string $legal
 * @property string $cities
 * @property string $discount
 * @property string $tag
 * @property bool $featured
 * @property int $alliance_id
 * @property string $index_image
 * @property string $single_image
 * @property \Illuminate\Support\Carbon $expires_at
 * @property \Illuminate\Support\Carbon $published_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $deleted_at
 * @property \App\Models\Alliance $alliance
 */
class Benefit extends Model
{
    use Traits\Excludable,
        Traits\Expiration,
        Traits\Presentable,
        Traits\Publishable,
        Traits\Sluggable,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'web',
        'content',
        'excerpt',
        'legal',
        'cities',
        'discount',
        'tag',
        'featured',
        'expires_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'expires_at' => 'date',
        'featured' => 'bool',
    ];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\BenefitPresenter::class;

    /**
     * {@inheritdoc}
     */
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope(new Scopes\PublishedScope);
        static::addGlobalScope(new Scopes\UnexpiredScope);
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
    public function alliance() : BelongsTo
    {
        return $this->belongsTo(Alliance::class, 'alliance_id');
    }
}
