<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Featurable
{
    /**
     * Check if model is marked as featured.
     *
     * @return bool
     */
    public function isFeatured() : bool
    {
        return (bool) $this->featured;
    }

    /**
     * Check if model is not marked as featured.
     *
     * @return bool
     */
    public function isNotFeatured() : bool
    {
        return ! $this->isFeatured();
    }

    /**
     * Scope a query to only include models marked as featured.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFeatured(Builder $query) : Builder
    {
        return $query->whereFeatured(true);
    }

    /**
     * Scope a query to only include not featured models.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotFeatured(Builder $query) : Builder
    {
        return $query->whereFeatured(false);
    }
}
