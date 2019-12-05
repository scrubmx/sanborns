<?php

namespace App\Models\Presenters;

class ChargePresenter extends Presenter
{
    /**
     * @var \App\Models\Charge
     */
    protected $model;

    /**
     * Return the money formatted plan amount.
     *
     * @return string
     */
    public function amount() : string
    {
        return '$ '.number_format($this->model->amount / 100, $decimals = 2);
    }
}
