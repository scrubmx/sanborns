<?php

namespace App\Models\Presenters;

use Carbon\CarbonInterface;
use Illuminate\Support\Str;

abstract class Presenter
{
    public const DASH = '-';
    public const EN_DASH = '–';
    public const EM_DASH = '—';
    public const FORMAT_DATE = 'D \d\e MMMM YYYY';
    public const FORMAT_TIME = 'HH:mm';

    /**
     * @var \Illuminate\Database\Eloquent\Model
     */
    protected $model;

    /**
     * @param  \Carbon\CarbonInterface|null  $date
     * @return string
     */
    public function date(?CarbonInterface $date) : string
    {
        return $date ? ucfirst($date->isoFormat(static::FORMAT_DATE)) : static::EN_DASH;
    }

    /**
     * @param  \Carbon\CarbonInterface||null  $time
     * @return string
     */
    public function time(?CarbonInterface $time) : string
    {
        return $time ? $time->isoFormat(static::FORMAT_TIME) : static::EN_DASH;
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function setModel($model) : void
    {
        $this->model = $model;
    }

    /**
     * Get the model instance associated with this presenter.
     *
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * Allow for property-style retrieval.
     *
     * @param  mixed  $property
     * @return mixed
     */
    public function __get($property)
    {
        if (method_exists($this, $property)) {
            return $this->$property();
        }

        $method = Str::camel($property);

        if (method_exists($this, $method)) {
            return $this->$method();
        }

        return $this->model->$property;
    }

    /**
     * Provide compatibility for the 'or' syntax in blade templates.
     *
     * @param  mixed  $property
     * @return bool
     */
    public function __isset($property) : bool
    {
        return method_exists($this, $property);
    }
}
