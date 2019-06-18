<?php

namespace App\Models\Presenters;

class ExperiencePresenter extends Presenter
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
    public function valid_from()
    {
        return ucfirst($this->entity->valid_from->format('m Y'));
    }

    /**
     * @return string
     */
    public function valid_to()
    {
        return $this->date($this->entity->valid_to);
    }

    /**
     * @return string
     */
    public function valid_to_date()
    {
        return ucfirst($this->entity->valid_to->format('d/m/Y'));
    }

    /**
     * @return string
     */
    public function web()
    {
        $text = strtok($this->entity->web, '?'); // remove the query string from the url.

        return "<a href='{$this->entity->web}' target='_blank'>{$text}</a>";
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
}
