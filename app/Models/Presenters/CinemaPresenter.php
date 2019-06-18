<?php

namespace App\Models\Presenters;

use App\Models\User;

class CinemaPresenter extends Presenter
{
    /**
     * @return string
     */
    public function valid_to()
    {
        return $this->date($this->entity->valid_to);
    }

    public function redeemed_by()
    {
        return optional(User::find($this->entity->user_id))->email;
    }

    /**
     * @return string
     */
    public function created_at()
    {
        return $this->entity->created_at->format('d-m-Y');
    }

    /**
     * @return string
     */
    public function stock() : string
    {
        if (is_null($this->entity->user)) {
            return 'Disponible';
        }
        return 'Agotado';
    }
}
