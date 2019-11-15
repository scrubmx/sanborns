<?php
namespace App\Models\Presenters;

class SubscriptionPresenter extends Presenter
{
    /**
     * @var \App\Models\Subscription
     */
    protected $model;

    /**
     * @return string
     */
    public function nextPaymentDate() : string
    {
        return $this->date($this->model->next_payment_date);
    }
}
