<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Expiration
{
    /**
     * Check if it is expired.
     *
     * @return bool
     */
    public function isExpired() : bool
    {
        return ! $this->isNotExpired();
    }

    /**
     * Check if it is expired.
     *
     * @return bool
     */
    public function isNotExpired() : bool
    {
        return (bool) optional($this->expires_at)->isFuture();
    }

    /**
     * Scope a query to only include expired resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired(Builder $query) : Builder
    {
        return $query->whereDate('expires_at', '<=', $this->freshTimestamp())
                     ->orWhereNull('expires_at');
    }

    /**
     * Scope a query to only include not expired resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotExpired(Builder $query) : Builder
    {
        return $query->whereDate('expires_at', '>', $this->freshTimestamp());
    }
}
