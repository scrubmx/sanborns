<?php

namespace App\Models\Presenters;

class ArticleCategoryPresenter extends Presenter
{
    /**
     * @return string
     */
    public function name() : string
    {
        return ucwords($this->model->name);
    }
}
