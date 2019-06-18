<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasStock
{
    /**
     * Check if the resource is in stock.
     *
     * @return bool
     */
    public function isInStock() : bool
    {
        return $this->stock > 0;
    }

    /**
     * Scope a query to only include in stock resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInStock(Builder $query) : Builder
    {
        return $query->where('stock', '>', 0);
    }
}
