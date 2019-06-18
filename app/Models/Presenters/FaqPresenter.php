<?php

namespace App\Models\Presenters;

class FaqPresenter extends Presenter
{
    /**
     * @var string
     */
    protected $format = 'j \d\\e F \d\\e\\l Y';

    /**
     * @return string
     */
    public function published_at()
    {
        return $this->entity->published_at->format($this->format);
    }
}
