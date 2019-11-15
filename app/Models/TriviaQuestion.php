<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $trivia_id
 * @property string $text
 * @property int $order
 * @property \App\Models\Trivia $trivia
 * @property \Illuminate\Support\Collection $answers
 */
class TriviaQuestion extends Model
{
    use Traits\Presentable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['trivia_id', 'text', 'order'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'trivia_id' => 'int',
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

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\TriviaQuestionPresenter::class;

    /*
    |--------------------------------------------------------------------------
    | Eloquent Model Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function trivia() : BelongsTo
    {
        return $this->belongsTo(Trivia::class, 'trivia_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function answers() : HasMany
    {
        return $this->hasMany(TriviaAnswer::class, 'question_id');
    }
}
