<?php

namespace App\Models\Presenters;

class CoverPresenter extends Presenter
{
    /**
     * @return string
     */
    public function featured_image($width = '30', $height = '30')
    {
        $featured = $this->entity->hasMedia('images')
            ? $this->entity->getMedia('images')->last()->getPath()
            : '';

        return $this->presentImage($featured, $width, $height);
    }
}
