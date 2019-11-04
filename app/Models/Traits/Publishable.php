<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    /**
     * Initialize the Publishable trait.
     *
     * @return void
     */
    public function initializePublishable() : void
    {
        $this->addObservableEvents('publishing', 'published');

        $this->dates[] = 'published_at';
    }

    /**
     * Mark a model as published and save.
     *
     * @param  array  $options
     * @return bool
     */
    public function publish(array $options = []) : bool
    {
        if ($this->fireModelEvent('publishing') === false) {
            return false;
        }

        if (! $this->isDirty('published_at')) {
            $this->setPublishedAt($this->freshTimestamp());
        }

        if ($saved = $this->save($options)) {
            $this->fireModelEvent('published');
        }

        return $saved;
    }

    /**
     * Check if model is already published.
     *
     * @return bool
     */
    public function isPublished() : bool
    {
        return (bool) optional($this->published_at)->isPast();
    }

    /**
     * Check if model is not published.
     *
     * @return bool
     */
    public function isNotPublished() : bool
    {
        return ! $this->isPublished();
    }

    /**
     * Set the value of the "published at" attribute.
     *
     * @param  mixed  $value
     * @return $this
     */
    public function setPublishedAt($value)
    {
        $this->published_at = $value;

        return $this;
    }

    /**
     * Scope a query to only include published resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished(Builder $query) : Builder
    {
        return $query->whereDate('published_at', '<=', $this->freshTimestamp());
    }

    /**
     * Scope a query to only include unpublished resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotPublished(Builder $query) : Builder
    {
        return $query->whereDate('published_at', '>', $this->freshTimestamp())
                     ->orWhereNull('published_at');
    }
}
