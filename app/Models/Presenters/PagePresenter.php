<?php

namespace App\Models\Presenters;

class PagePresenter extends Presenter
{
    /**
     * @return string
     */
    public function published_at()
    {
        return ucfirst($this->entity->published_at->diffForHumans());
    }
    
    /**
     * @return string
     */
    public function updated_at()
    {
        return ucfirst($this->entity->updated_at->diffForHumans());
    }
}