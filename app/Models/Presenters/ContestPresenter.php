<?php

namespace App\Models\Presenters;

use Illuminate\Support\Str;

class ContestPresenter extends Presenter
{
    /**
     * @return string
     */
    public function published_at()
    {
        return ucfirst($this->entity->published_at->format('d/m/Y'));
    }

    /**
     * @return string
     */
    public function closing_at()
    {
        return $this->date($this->entity->closing_at);
    }

    /**
     * @return string
     */
    public function excerpt()
    {
        if (! isset($this->entity->excerpt) or ! $this->entity->excerpt) {
            return Str::limit(strip_tags($this->entity->content), 150, '...');
        }

        return $this->entity->excerpt;
    }

    /**
     * @return string
     */
    public function category() : string
    {
        return static::EN_DASH;
    }

    /**
     * @return string
     */
    public function featured_image($width = '270', $height = '270')
    {
        $featured = $this->entity->hasMedia('images')
            ? $this->entity->getMedia('images')->last()->getPath()
            : '';

        return $this->presentImage($featured, $width, $height);
    }

    /**
     * @return string
     */
    public function single_image($width = '825', $height = '300')
    {
        $featured = $this->entity->hasMedia('single-images')
            ? $this->entity->getMedia('single-images')->last()->getPath()
            : '';

        return $this->presentImage($featured, $width, $height);
    }
}
