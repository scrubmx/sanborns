<?php

namespace App\Models\Presenters;

use App\Models\Traits\Imgix;
use Illuminate\Support\Str;

class BenefitPresenter extends Presenter
{
    use Imgix;

    /**
     * @var \App\Models\Benefit
     */
    protected $model;

    /**
     * @return string
     */
    public function excerpt() : string
    {
        return $this->model->excerpt ?: Str::limit($this->model->content);
    }

    /**
     * @return string
     */
    public function imageIndex() : string
    {
        return $this->imgix($this->model->image_index, 300, 200);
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
