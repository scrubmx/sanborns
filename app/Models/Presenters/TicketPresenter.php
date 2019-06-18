<?php

namespace App\Models\Presenters;

class TicketPresenter extends Presenter
{
    /**
     * @return string
     */
    public function zone()
    {
        return ($this->entity->zone == '') ? static::EN_DASH : $this->entity->zone;
    }

    /**
     * @return string
     */
    public function row()
    {
        return ($this->entity->row == '') ? static::EN_DASH : $this->entity->row;
    }

    /**
     * @return string
     */
    public function seat()
    {
        return ($this->entity->seat == '') ? static::EN_DASH : $this->entity->seat;
    }

    /**
     * @return string
     */
    public function price()
    {
        return ($this->entity->price == '') ? static::EN_DASH : $this->entity->price;
    }

    /**
     * @return string
     */
    public function service_charge()
    {
        return '$'.$this->entity->service_charge.' MXN';
    }
}