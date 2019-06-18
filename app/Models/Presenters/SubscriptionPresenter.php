<?php
namespace App\Models\Presenters;

class SubscriptionPresenter extends Presenter
{
    /**
     * Display date when the subscription account was created.
     *
     * @return string
     */
    public function subscription_start()
    {
        return ucfirst($this->entity->subscription_start->format('d/m/Y'));
    }

    /**
     * Display date when the subscription was last paid.
     *
     * @return string
     */
    public function billing_cycle_start()
    {
        return ucfirst($this->entity->billing_cycle_start->format('d/m/Y'));
    }
    
    /**
     * Display date when the subscription billing period is over.
     *
     * @return string
     */
    public function billing_cycle_end()
    {
         return ucfirst($this->entity->billing_cycle_end->format('d/m/Y'));
    }

}