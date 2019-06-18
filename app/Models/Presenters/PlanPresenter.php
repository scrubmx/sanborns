<?php

namespace App\Models\Presenters;

class PlanPresenter extends Presenter
{
    /**
     * @var \App\Models\Plan
     */
    protected $model;

    /**
     * Return the money formatted plan amount.
     *
     * @return string
     */
    public function amount() : string
    {
        return '$ '.number_format($this->model->amount, $decimals = 2).' MXN';
    }
}
