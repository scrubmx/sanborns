<?php

namespace App\Models\Presenters;

use App\Models\Traits\Imgix;

class ArticlePresenter extends Presenter
{
    use Imgix;

    /**
     * @var \App\Models\Article
     */
    protected $model;

    /**
     * @return string
     */
    public function imageIndex() : string
    {
        return $this->imgix($this->model->image_index, 500, 300);
    }

    /**
     * @return string
     */
    public function imageShow() : string
    {
        return $this->imgix($this->model->image_show, 1200, 550);
    }

    /**
     * @return string
     */
    public function publishedAt() : string
    {
        return $this->date($this->model->published_at);
    }
}
