<?php

namespace App\Models\Presenters;

class ArticlePresenter extends Presenter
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
    public function time_passed()
    {
        return $this->entity->published_at->diffForHumans();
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
    public function author() : string
    {
        return $this->entity->author->name;
    }

    /**
     * @return string
     */
    public function index_image($width = '270', $height = '270')
    {
        $featured = optional($this->entity->getMedia('index_image')->last())->getPath();

        return $this->presentImage($featured, $width, $height);
    }

    /**
     * @return string
     */
    public function single_image($width = '1110', $height = '300')
    {
        $single = optional($this->entity->getMedia('single_image')->last())->getPath();

        return $this->presentImage($single, $width, $height);
    }

    /**
     * @return string
     */
    public function url()
    {
        return route('news.articles.show', [
            'category' => $this->entity->category->slug,
            'slug' => $this->entity->slug,
        ]);
    }
}
