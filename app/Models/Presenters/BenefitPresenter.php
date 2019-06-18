<?php

namespace App\Models\Presenters;

class BenefitPresenter extends Presenter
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

    /**
     * @return string
     */
    public function pdf_image()
    {
        $pdf_image = $this->entity->hasMedia('pdf-images')
            ? $this->entity->getMedia('pdf-images')->last()->getPath()
            : '';

        return $this->presentImage($pdf_image, 270, 270);
    }

    /**
     * @return string
     */
    public function category() : string
    {
        return $this->entity->category->name;
    }

    /**
     * @return string
     */
    public function print() : string
    {
        return route('benefit.print', $this->entity->id);
    }
}
