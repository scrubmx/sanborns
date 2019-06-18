<?php

namespace App\Models\Traits;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

trait Excludable
{
/**
     * Exclude the provided elements from the query results.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $excluded
     * @param  string  $column
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExclude(Builder $query, $excluded, string $column = 'id') : Builder
    {
        if ($excluded instanceof Collection) {
            $excluded = $excluded->pluck($column)->toArray();
        }

        if ($excluded instanceof Model) {
            $excluded = $excluded->getAttribute($column);
        }

        $excluded = array_wrap($excluded);

        return empty($excluded) ? $query : $query->whereNotIn($column, $excluded);
    }
}
