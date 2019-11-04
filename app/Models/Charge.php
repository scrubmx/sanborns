<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Charge extends Model
{
    public const SKU = 860;
    public const STORE = 860;

    public const TRANSACTION_CODE_SALE = 4120;
    public const TRANSACTION_CODE_MISAPPLIED = 4121;
    public const TRANSACTION_CODE_CANCEL = 4130;

    /**
     * The model's attributes.
     *
     * @var array
     */
    protected $attributes = [
        'sku' => self::SKU,
        'store' => self::STORE,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'sanborns_id',
        'sale_date',
        'store',
        'transaction_code',
        'response_code',
        'payment_plan',
        'sequence',
        'sku',
        'amount',
        'defer_days',
        'reference',
    ];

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
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'sanborns_id', 'sanborns_id');
    }
}
