<?php

namespace App\Models\Presenters;

use App\Models\Traits\Imgix;

class TriviaPresenter extends Presenter
{
    use Imgix;

    /**
     * @var \App\Models\Trivia
     */
    protected $model;

    /**
     * @return string
     */
    public function imageIndex() : string
    {
        return $this->imgix($this->model->image_index, 800, 300);
    }

    /**
     * @return string
     */
    public function imageShow() : string
    {
        return $this->imgix($this->model->image_show, 800, 400);
    }
}
