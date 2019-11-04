<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{ BelongsTo, HasMany };

/**
 * @property int $id
 * @property int $contest_id
 * @property string $text
 * @property int $order
 * @property \App\Models\Contest $contest
 * @property \Illuminate\Support\Collection $answers
 */
class Question extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['contest_id', 'text', 'order'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'contest_id' => 'int',
        'order' => 'int',
    ];

    /**
     * The relations to eager load on every query.
     *
     * @var array
     */
    protected $with = ['answers'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function contest() : BelongsTo
    {
        return $this->belongsTo(Contest::class, 'contest_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function answers() : HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
    }
}
