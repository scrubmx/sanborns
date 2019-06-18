<?php

namespace App\Models\Presenters;

use Illuminate\Support\Carbon;

abstract class Presenter
{
    /**
     * @var \Illuminate\Database\Eloquent\Model
     */
    protected $model;

    /**
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function setModel($model) : void
    {
        $this->model = $model;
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
        return "https://via.placeholder.com/{$width}x{$height}?text=Global+Toons";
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
     * @param  \Illuminate\Support\Carbon|null  $date
     * @return string
     */
    public function simpleDate(?Carbon $date) : string
    {
        return is_null($date) ? '-' : ucfirst($date->format('d/m/Y'));
    }

    /**
     * @param  \Illuminate\Support\Carbon|null  $date
     * @return string
     */
    public function simpleTime(?Carbon $date) : string
    {
        return is_null($date) ? '-' : ucfirst($date->format('h:i a'));
    }

    /**
     * @param  \Illuminate\Support\Carbon|null  $date
     * @return string
     */
    public function humanDate(?Carbon $date) : string
    {
        return is_null($date) ? '-' : ucfirst($this->translate($date->format('d \d\e F \d\e\l Y')));
    }

    /**
     * @param  string  $date
     * @return string
     */
    protected function translate(string $date) : string
    {
        $month_ES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $month_EN = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        return str_replace($month_EN, $month_ES, $date);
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
