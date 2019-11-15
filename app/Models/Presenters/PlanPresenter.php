<?php

namespace App\Models\Presenters;

use Illuminate\Support\Str;

class PlanPresenter extends Presenter
{
    /**
     * @var \App\Models\Plan
     */
    protected $model;

    /**
     * Display the money formatter plan price.
     *
     * @return string
     */
    public function name()
    {
        return Str::title($this->model->name);
    }

    /**
     * Display the money formatter plan price.
     *
     * @return string
     */
    public function amount()
    {
        $total = $this->model->amount / 100;

        return '$ '.number_format($total, 2, '.', ',').' MXN';
    }
}
