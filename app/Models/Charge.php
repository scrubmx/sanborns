<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

/**
 * @property int $sanborns_id
 * @property int $store
 * @property int $transaction_code
 * @property string $status
 * @property string $response_code
 * @property string $payment_plan
 * @property string $sequence
 * @property int $sku
 * @property int $amount
 * @property int $defer_days
 * @property string $reference
 * @property string $filename_uploaded
 * @property string $filename_response
 * @property \Illuminate\Support\Carbon $sale_date
 */
class Charge extends Model
{
    use Traits\Immutables,
        Traits\Presentable;

    const SKU = 860;
    const STORE = 860;

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    const TRANSACTION_CODE_SALE = 4120;
    const TRANSACTION_CODE_MISAPPLIED = 4121;
    const TRANSACTION_CODE_CANCEL = 4130;

    /**
     * The model's attributes.
     *
     * @var array
     */
    protected $attributes = [
        'sku' => self::SKU,
        'store' => self::STORE,
        'status' => self::STATUS_PENDING,
    ];

    /**
     * The attributes that should not be mutated once they are set.
     *
     * @var array
     */
    protected $immutables = [
        'sanborns_id',
        'transaction_code',
        'response_code',
        'amount',
        'filename_uploaded',
        'filename_response',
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
        'status',
        'payment_plan',
        'sequence',
        'sku',
        'amount',
        'defer_days',
        'reference',
        'filename_uploaded',
        'filename_response',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'int',
        'sanborns_id' => 'int',
        'store' => 'int',
        'transaction_code' => 'int',
        'sku' => 'int',
        'amount' => 'int',
        'defer_days' => 'int',
        'sale_date' => 'date',
    ];

    /**
     * Response code dictionary.
     *
     * @var array
     */
    public $response_codes = [
        '00' => self::STATUS_APPROVED,
        '01' => self::STATUS_REJECTED,
        '02' => self::STATUS_REJECTED,
        '03' => self::STATUS_REJECTED,
        '04' => self::STATUS_REJECTED,
        '05' => self::STATUS_REJECTED,
        '06' => self::STATUS_REJECTED,
        '07' => self::STATUS_REJECTED,
        '08' => self::STATUS_REJECTED,
        '09' => self::STATUS_REJECTED,
        '10' => self::STATUS_REJECTED,
        '11' => self::STATUS_REJECTED,
        '12' => self::STATUS_REJECTED,
        '13' => self::STATUS_REJECTED,
        '14' => self::STATUS_REJECTED,
        '15' => self::STATUS_REJECTED,
        '16' => self::STATUS_REJECTED,
        '17' => self::STATUS_REJECTED,
        '18' => self::STATUS_REJECTED,
    ];

    /**
     * The model presenter full class path.
     *
     * @var string
     */
    protected $presenter = Presenters\ChargePresenter::class;

    /**
     * Set a given attribute on the model.
     *
     * @override \Illuminate\Database\Eloquent\Concerns\HasAttributes
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return mixed
     */
    public function setAttribute($key, $value)
    {
        // Cast value if it has an integer type cast
        if ($this->hasCast($key, 'int')) {
            $value = $this->castAttribute($key, $value);
        }

        return parent::setAttribute($key, $value);
    }

    /*
    |--------------------------------------------------------------------------
    | Model Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * @param  string|null  $value
     * @return \App\Models\Charge
     */
    public function setReferenceAttribute(?string $value) : self
    {
        if (mb_strlen($value) > 6) {
            $value = mb_substr($value, -6);
        }

        $this->attributes['reference'] = $value;

        return $this;
    }

    /**
     * @param  mixed  $value
     * @return \App\Models\Charge
     */
    public function setSaleDateAttribute($value) : self
    {
        if (is_string($value) && preg_match('/\d{8}/', $value)) {
            $value = Carbon::createFromFormat('Ymd', $value)->startOfDay();
        }

        $this->attributes['sale_date'] = $value;

        return $this;
    }

    /**
     * @param  string|null  $value
     * @return \App\Models\Charge
     */
    public function setResponseCodeAttribute($value) : self
    {
        $this->attributes['status'] = Arr::get($this->response_codes, $value, self::STATUS_PENDING);

        $this->attributes['response_code'] = $value;

        return $this;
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
    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'sanborns_id', 'sanborns_id');
    }
}
