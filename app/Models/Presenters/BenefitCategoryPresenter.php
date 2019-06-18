<?php

namespace App\Models\Presenters;

class BenefitCategoryPresenter extends Presenter
{
    /**
     * @return string
     */
    public function name() : string
    {
        return ucwords($this->entity->name);
    }
}
