<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

trait Excludable
{
    /**
     * Exclude the provided elements from the query results.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $excluded
     * @param  string|null  $column
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExclude(Builder $query, $excluded, ?string $column = null) : Builder
    {
        $column = $column ?: $this->getKeyName();

        if ($excluded instanceof Collection) {
            $excluded = $excluded->pluck($column)->toArray();
        }

        if ($excluded instanceof Model) {
            $excluded = $excluded->getAttribute($column);
        }

        $excluded = Arr::wrap($excluded);

        return empty($excluded) ? $query : $query->whereNotIn($column, $excluded);
    }
}
