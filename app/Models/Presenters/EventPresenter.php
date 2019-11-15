<?php

namespace App\Models\Presenters;

use App\Models\Traits\Imgix;

class EventPresenter extends Presenter
{
    use Imgix;

    /**
     * @var \App\Models\Event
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
        return $this->imgix($this->model->image_index, 600, 250);
    }

    /**
     * @return string
     */
    public function expiresAt() : string
    {
        return $this->date($this->model->expires_at);
    }
}
