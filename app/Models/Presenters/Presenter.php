<?php

namespace App\Models\Presenters;

use Carbon\CarbonInterface;
use Illuminate\Support\Str;

abstract class Presenter
{
    public const DASH = '-';
    public const EN_DASH = '–';
    public const EM_DASH = '—';
    public const FORMAT_DATE = 'MMMM DD, YYYY';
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
     * @param  string|null  $image
     * @param  int|null  $width
     * @param  int|null  $height
     * @return string
     */
    public function image(?string $image, ?int $width, ?int $height = null) : string
    {
        if (! $image) {
            return $this->placeholder($width, $height);
        }

        return $this->imgix($image, $width, $height);
    }

    /**
     * @param  int  $width
     * @param  int  $height
     * @return string
     */
    protected function placeholder(int $width, int $height = null) : string
    {
        return "https://via.placeholder.com/{$width}x{$height}?text=Sanborns";
    }

    /**
     * @link http://imgix.com/docs
     *
     * @param  string  $path
     * @param  int  $width
     * @param  int  $height
     * @return string
     */
    protected function imgix(string $path, int $width, int $height = null) : string
    {
        $domain = config('services.imgix.domain');

        if (is_null($height)) {
            return "$domain/{$path}?w={$width}&fit=crop&crop=faces";
        }

        return "$domain/{$path}?w={$width}&h={$height}&fit=crop&crop=faces&auto=compress";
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

        $property = Str::snake($property);

        if (method_exists($this, $property)) {
            return $this->$property();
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
